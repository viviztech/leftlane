<?php

namespace App\Http\Controllers;

use App\Models\Story;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class NewsroomAdminController
{
    public function users()
    {
        return view('admin.users', ['users'=>User::orderBy('name')->paginate(20)]);
    }

    public function userForm(?User $user = null)
    {
        return view('admin.account', compact('user'));
    }

    public function saveUser(Request $request, ?User $user = null)
    {
        $data=$request->validate([
            'name'=>'required|string|max:150',
            'email'=>['required','email','max:254',Rule::unique('users')->ignore($user?->id)],
            'role'=>'required|in:editor,contributor',
            'active'=>'required|boolean',
            'password'=>[$user ? 'nullable' : 'required','string','min:12','confirmed'],
        ]);
        if ($user?->id === auth()->id() && (!$data['active'] || $data['role'] !== 'editor')) {
            throw ValidationException::withMessages(['role'=>'You cannot disable or demote your current editor account.']);
        }
        $account=$user ?? new User();
        $account->name=$data['name'];
        $account->email=$data['email'];
        $account->active=$data['active'];
        $account->role=$data['role'];
        if (!empty($data['password'])) $account->password=$data['password'];
        $account->save();
        return redirect('/desk/users')->with('notice','Account saved.');
    }

    private function kind(string $directory): string
    {
        return match ($directory) {
            'categories'=>'section', 'tags'=>'topic', default=>abort(404),
        };
    }

    public function directory(string $directory)
    {
        $terms=DB::table('editorial_terms')->where('kind',$this->kind($directory))->orderBy('name')->paginate(25);
        return view('admin.directory',compact('directory','terms'));
    }

    public function saveTerm(Request $request, string $directory, ?int $id = null)
    {
        $kind=$this->kind($directory);
        $data=$request->validate([
            'name'=>['required','string','max:100',Rule::unique('editorial_terms')->where('kind',$kind)->ignore($id)],
            'description'=>'nullable|string|max:2000',
        ]);
        DB::transaction(function () use ($kind,$data,$id) {
            $terms=DB::table('editorial_terms')->where('kind',$kind);
            if (!$id) {
                DB::table('editorial_terms')->insert($data+['kind'=>$kind]);
                return;
            }
            $old=$terms->where('id',$id)->lockForUpdate()->firstOrFail();
            if ($old->name !== $data['name']) {
                foreach ($this->usingTerm($kind,$old->name)->lockForUpdate()->lazyById() as $story) {
                    foreach (['working','approved'] as $version) {
                        $content=$story->$version;
                        if (!$content) continue;
                        if (($content[$kind]??null)===$old->name) $content[$kind]=$data['name'];
                        if ($kind==='topic' && isset($content['tags'])) {
                            $content['tags']=array_values(array_unique(array_map(fn ($tag)=>$tag===$old->name?$data['name']:$tag,$content['tags'])));
                        }
                        $story->$version=$content;
                    }
                    $story->save();
                }
            }
            $terms->update($data);
        });
        return back()->with('notice','Saved.');
    }

    private function usingTerm(string $kind, string $name)
    {
        return Story::withTrashed()->where(function ($query) use ($kind,$name) {
            foreach (['working','approved'] as $version) {
                $query->orWhere($version.'->'.$kind,$name);
                if ($kind==='topic') $query->orWhereJsonContains($version.'->tags',$name);
            }
        });
    }

    public function removeTerm(string $directory, int $id)
    {
        $kind=$this->kind($directory);
        DB::transaction(function () use ($kind,$id) {
            $query=DB::table('editorial_terms')->where('kind',$kind)->where('id',$id);
            $term=$query->lockForUpdate()->firstOrFail();
            if ($this->usingTerm($kind,$term->name)->exists()) {
                throw ValidationException::withMessages(['name'=>'This entry is assigned to an article. Reassign it before removal.']);
            }
            $query->delete();
        });
        return back()->with('notice','Unused entry removed.');
    }

    public function trash(Story $story)
    {
        $story->delete();
        return redirect('/desk/articles')->with('notice','Article moved to trash.');
    }

    public function recover(int $id)
    {
        DB::transaction(function () use ($id) {
            $story=Story::onlyTrashed()->lockForUpdate()->findOrFail($id);
            $story->forceFill(['approved'=>null,'published_at'=>null,'lead'=>false,'status'=>'draft']);
            $story->restore();
        });
        return redirect('/desk/edit/'.$id)->with('notice','Recovered as an unpublished draft.');
    }
}
