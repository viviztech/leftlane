<?php

namespace Tests\Feature;

use App\Models\Story;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Mail\Transport\ArrayTransport;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class NewsletterTest extends TestCase
{
    use RefreshDatabase;

    public function test_preview_delivery_retry_and_signed_opt_out(): void
    {
        config(['mail.default' => 'array']);
        $transport = Mail::mailer()->getSymfonyTransport();
        $this->assertInstanceOf(ArrayTransport::class, $transport);
        $this->post('/subscribe', ['email'=>'reader@example.test', 'consent'=>'1']);
        $id = DB::table('subscribers')->value('id');
        $story = Story::create(['slug'=>'report','working'=>['title'=>'Working title'],
            'approved'=>['title'=>'Published report'],'published_at'=>now()]);
        $this->artisan('newsletter:digest')->assertSuccessful();
        $this->assertCount(0, $transport->messages());
        $this->artisan('newsletter:digest --send')->assertSuccessful();
        $this->artisan('newsletter:digest --send')->assertSuccessful();
        $this->assertCount(1, $transport->messages());
        $body = $transport->messages()->first()->getOriginalMessage()->getHtmlBody();
        $url = URL::signedRoute('newsletter.unsubscribe', ['subscriber'=>$id]);
        $this->assertStringContainsString('Published report', $body);
        $this->assertStringNotContainsString('Working title', $body);
        $this->assertStringContainsString(e($url), $body);
        $this->post('/newsletter/unsubscribe/'.$id)->assertForbidden();
        $this->get($url)->assertOk();
        $this->assertDatabaseCount('subscribers', 1);
        $this->post($url)->assertOk();
        $this->assertDatabaseCount('subscribers', 0);
        $this->artisan('newsletter:digest --send')->assertSuccessful();
        $this->assertCount(1, $transport->messages());
    }
}
