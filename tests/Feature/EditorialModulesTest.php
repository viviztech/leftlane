<?php

namespace Tests\Feature;

use App\Models\Story;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EditorialModulesTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_can_reschedule_compare_restore_and_withdraw(): void
    {
        $this->actingAs(User::factory()->create(['role'=>'editor']));
        $data=['title'=>'First edition','section'=>'Politics','author'=>'Desk','action'=>'publish','publish_at'=>now()->addHours(2)->toDateTimeString()];
        $this->post('/desk/save',$data)->assertRedirect();
        $story=Story::firstOrFail();
        $revision=DB::table('revisions')->value('id');
        $data['title']='Second edition';
        $data['publish_at']=now()->addHour()->toDateTimeString();
        $this->post('/desk/save/'.$story->id,$data)->assertRedirect();
        $this->travel(61)->minutes();
        $this->get('/story/'.$story->slug)->assertOk()->assertSee('Second edition');
        $this->get('/desk/history/'.$story->id)->assertOk()->assertSee('Current draft:');
        $this->post("/desk/history/{$story->id}/{$revision}")->assertRedirect();
        $this->assertSame('First edition',$story->fresh()->working['title']);
        $this->get('/story/'.$story->slug)->assertSee('Second edition');
        $this->post('/desk/withdraw/'.$story->id)->assertRedirect();
        $this->get('/story/'.$story->slug)->assertNotFound();
        $this->get('/news-sitemap.xml')->assertDontSee($story->slug);
        $this->actingAs(User::factory()->create())->get('/desk/history/'.$story->id)->assertForbidden();
    }

    public function test_library_markdown_profile_and_news_metadata(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['role'=>'editor']));
        $this->post('/desk/library/terms',['kind'=>'author','name'=>'Jane','description'=>'State correspondent'])->assertRedirect();
        $this->post('/desk/library/media',['alt'=>'Desk photo','caption'=>'Editorial desk','photo'=>UploadedFile::fake()->image('desk.png')])->assertRedirect();
        $asset=DB::table('media_assets')->first();
        $this->get('/desk/library')->assertOk()->assertSee('Desk photo');
        $this->post('/desk/save',['action'=>'publish','title'=>'Report','section'=>'Politics','author'=>'Jane','format'=>'markdown','body'=>'**Confirmed**','type'=>'analysis','asset'=>$asset->id,'video'=>'P5M6r8qavcY'])->assertRedirect();
        $story=Story::firstOrFail();
        $this->get('/story/'.$story->slug)->assertOk()->assertSee('<strong>Confirmed</strong>',false)->assertSee('பகுப்பாய்வு')->assertSee('VideoObject')->assertSee('BreadcrumbList')->assertSee($asset->url);
        $this->get('/?author=Jane')->assertSee('State correspondent');
        $this->get('/news-sitemap.xml')->assertSee($story->slug);
        $this->travel(3)->days();
        $this->get('/news-sitemap.xml')->assertDontSee($story->slug);
    }

    public function test_transcript_suggestion_never_creates_a_story(): void
    {
        $this->actingAs(User::factory()->create());
        config(['services.transcript.model'=>'test-model']);
        Http::fake(['*/api/chat'=>Http::response(['message'=>['content'=>'தமிழ் சுருக்கம்']])]);
        $this->post('/desk/transcript',['transcript'=>str_repeat('ஒரு பொது உரை. ',5)])->assertOk()->assertSee('தமிழ் சுருக்கம்');
        $this->assertDatabaseCount('stories',0);
    }
}
