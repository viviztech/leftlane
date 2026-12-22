<?php

namespace Tests\Feature;

use App\Models\Story;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReaderJourneyTest extends TestCase
{
    use RefreshDatabase;

    public function test_source_is_retained_and_duplicate_signup_is_not_counted(): void
    {
        $this->get('/?utm_source=youtube')->assertOk();
        $signup=['email'=>'reader@example.com','consent'=>'1'];
        $this->post('/subscribe',$signup)->assertSessionHas('signup');
        $this->post('/subscribe',$signup)->assertSessionHas('signup');
        $this->assertDatabaseCount('subscribers',1);
        $this->assertDatabaseHas('subscribers',['source'=>'youtube']);
    }

    public function test_drafts_scheduling_corrections_and_saves(): void
    {
        $writer=User::factory()->create();
        $editor=User::factory()->create(['role'=>'editor']);
        $data=['title'=>'Test interview','section'=>'News','author'=>'Desk'];
        $this->actingAs($writer)->post('/desk/save',$data+['action'=>'review'])->assertRedirect();
        $story=Story::firstOrFail();
        $path='/story/'.$story->slug;
        $save='/desk/save/'.$story->id;
        $this->get('/desk/preview/'.$story->id)->assertOk()->assertSee('Test interview');
        $this->get($path)->assertNotFound();
        $this->post($save,$data+['action'=>'publish'])->assertForbidden();
        $this->actingAs($editor)->post($save,$data+['action'=>'publish','publish_at'=>now()->addHour()->toDateTimeString()])->assertRedirect();
        $this->get('/feed.xml')->assertDontSee('Test interview');
        $this->travel(2)->hours();
        $this->get($path)->assertOk()->assertSee('Test interview');
        $data['title']='Updated interview';
        $this->actingAs($writer)->post($save,$data+['action'=>'draft'])->assertRedirect();
        $this->get($path)->assertDontSee('Updated interview');
        $this->actingAs($editor)->post($save,$data+['action'=>'publish','correction'=>'Date corrected'])->assertRedirect();
        $this->get($path)->assertSee('Date corrected');
        $this->post($path.'/bookmark',['save'=>1])->assertRedirect();
        $this->get('/?saved=1')->assertSee('Updated interview');
        $this->post($path.'/bookmark',['save'=>0])->assertRedirect();
        $this->get('/?saved=1')->assertDontSee('Updated interview');
    }
}
