<?php

namespace Tests\Feature;

use App\Models\Story;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class NewsroomAdministrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_manages_users_and_disabled_accounts_cannot_log_in(): void
    {
        $editor=User::factory()->create(['role'=>'editor']);
        $this->actingAs($editor)->get('/desk/users')->assertOk();
        $payload=['name'=>'Writer','email'=>'writer@example.test','role'=>'contributor','active'=>1,
            'password'=>'example-password','password_confirmation'=>'example-password'];
        $this->post('/desk/users/save',$payload)->assertRedirect('/desk/users');
        $writer=User::whereEmail($payload['email'])->firstOrFail();
        $this->post('/desk/users/save/'.$writer->id,array_merge($payload,['active'=>0]))->assertRedirect('/desk/users');
        $this->actingAs($writer->fresh())->get('/desk')->assertRedirect('/login');
        $this->post('/login', $payload)->assertSessionHasErrors('email');
        $this->actingAs(User::factory()->create())->get('/desk/users')->assertForbidden();
    }

    public function test_directory_changes_propagate_and_trashed_articles_return_as_drafts(): void
    {
        $this->actingAs(User::factory()->create(['role'=>'editor']));
        $this->post('/desk/save',['title'=>'Report','section'=>'Politics','author'=>'Desk','topic'=>'Assembly','tags'=>['Budget'],'action'=>'publish'])->assertRedirect();
        $story=Story::firstOrFail();
        $id=DB::table('editorial_terms')->where('name','Budget')->value('id');
        $this->get('/desk/directory/tags')->assertOk()->assertSee('Budget');
        $this->post('/desk/directory/tags/'.$id,['name'=>'Finance'])->assertRedirect();
        $this->get('/?topic=Finance')->assertSee('Report');
        $this->delete('/desk/directory/tags/'.$id)->assertSessionHasErrors('name');
        $this->delete('/desk/articles/'.$story->id)->assertRedirect('/desk/articles');
        $this->get('/story/'.$story->slug)->assertNotFound();
        $this->post('/desk/articles/'.$story->id.'/recover')->assertRedirect();
        $this->assertSame('draft',$story->fresh()->status);
        $this->get('/story/'.$story->slug)->assertNotFound();
    }
}
