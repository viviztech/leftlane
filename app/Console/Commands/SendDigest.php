<?php

namespace App\Console\Commands;

use App\Models\Story;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Throwable;

class SendDigest extends Command
{
    protected $signature = 'newsletter:digest {--send : Deliver instead of previewing}';
    protected $description = 'Preview or send the latest five published stories to opted-in readers';

    public function handle(): int
    {
        $stories = Story::visible()->latest('published_at')->orderByDesc('id')->limit(5)->get();
        if ($stories->isEmpty()) {
            $this->info('No published stories.');
            return self::SUCCESS;
        }
        foreach ($stories as $story) {
            $this->line($story->approved['title'].' — '.route('story', $story->slug));
        }
        if (!$this->option('send')) {
            $this->info('Preview only. No email sent.');
            return self::SUCCESS;
        }

        $edition = hash('sha256', $stories->pluck('id')->implode(','));
        $sent = 0;
        $unconfirmed = 0;
        foreach (DB::table('subscribers')->lazyById() as $subscriber) {
            // Reserve before handing off to mail so a retry cannot duplicate an uncertain delivery.
            $delivery = ['subscriber_id' => $subscriber->id, 'edition' => $edition];
            $claimed = DB::transaction(function () use ($subscriber, $delivery) {
                if (!DB::table('subscribers')->where('id', $subscriber->id)->lockForUpdate()->first()) {
                    return false;
                }
                return DB::table('digest_deliveries')->insertOrIgnore($delivery + ['claimed_at' => now()]);
            });
            if (!$claimed) {
                if (DB::table('digest_deliveries')->where($delivery)->whereNull('sent_at')->exists()) {
                    $unconfirmed++;
                }
                continue;
            }
            try {
                $unsubscribe = URL::signedRoute('newsletter.unsubscribe', ['subscriber' => $subscriber->id]);
                Mail::send('newsletter.email', compact('stories', 'unsubscribe'), function ($message) use ($subscriber) {
                    $message->to($subscriber->email)->subject('Left Lane தமிழ் | செய்தி மடல்');
                });
                DB::table('digest_deliveries')->where($delivery)->update(['sent_at' => now()]);
                $sent++;
            } catch (Throwable $exception) {
                report($exception);
                $unconfirmed++;
            }
        }
        $this->info("Handed to configured mail transport: {$sent}.");
        if ($unconfirmed) {
            $this->error("Unconfirmed deliveries: {$unconfirmed}. Check the mail transport before retrying those reservations.");
            return self::FAILURE;
        }
        return self::SUCCESS;
    }
}
