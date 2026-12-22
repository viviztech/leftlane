<?php

namespace App\Http\Controllers;

use App\Models\Story;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReaderController
{
    public function captureSource(Request $request): void
    {
        $source = $request->query('utm_source');
        if (in_array($source, ['youtube', 'instagram', 'whatsapp', 'share'], true)) {
            $request->session()->put('reader_source', $source);
        }
    }

    public function index(Request $request)
    {
        $this->captureSource($request);
        $filters = $request->validate([
            'section'=>'nullable|string|max:100', 'author'=>'nullable|string|max:150',
            'topic'=>'nullable|string|max:100', 'q'=>'nullable|string|max:300',
        ]);
        $query = Story::visible();
        if (!empty($filters['topic'])) {
            $tag=$filters['topic'];
            $query->where(fn ($q)=>$q->where('approved->topic',$tag)->orWhereJsonContains('approved->tags',$tag));
        }
        foreach (['section', 'author'] as $field) {
            if (!empty($filters[$field])) $query->where('approved->'.$field, $filters[$field]);
        }
        if ($request->boolean('watch')) $query->where('approved->video', '!=', '');
        if ($request->boolean('saved')) $query->whereIn('id', session('saved', []));
        if (!empty($filters['q'])) {
            $term = '%'.$filters['q'].'%';
            $query->where(fn ($q) => $q->where('approved->title', 'like', $term)->orWhere('approved->body', 'like', $term));
        }
        $isEdition = !array_filter($filters) && !$request->boolean('watch') && !$request->boolean('saved') && !$request->boolean('latest') && !$request->has('page');
        if ($isEdition) {
            $lead = Story::visible()->orderByDesc('lead')->latest('published_at')->first();
            $headlines = Story::visible()->when($lead, fn ($q) => $q->where('id','!=',$lead->id))->latest('published_at')->limit(4)->get();
            $videos = Story::visible()->where('approved->video','!=','')->latest('published_at')->limit(4)->get();
            $sections = Story::visible()->select('approved->section as section')->distinct()->orderBy('section')->pluck('section')->filter();
            return view('edition', compact('lead','headlines','videos','sections'));
        }
        $stories = $query->latest('published_at')->paginate(10)->withQueryString();
        $profile=null;
        foreach (['author','section','topic'] as $kind) {
            if (!empty($filters[$kind]) && $stories->total()>0) {
                $profile=DB::table('editorial_terms')->where('kind',$kind)->where('name',$filters[$kind])->value('description');
                break;
            }
        }
        return view('front', compact('stories','profile'));
    }

    public function show(Request $request, string $slug)
    {
        $this->captureSource($request);
        $story = Story::visible()->whereSlug($slug)->firstOrFail();
        $related = Story::visible()->where('id','!=',$story->id)->where('approved->section',$story->approved['section'])->latest('published_at')->limit(3)->get();
        return view('story', compact('story','related'));
    }

    public function bookmark(Request $request, string $slug)
    {
        $id = Story::visible()->whereSlug($slug)->firstOrFail()->id;
        $saved = collect($request->session()->get('saved', []))->reject(fn ($value) => $value === $id);
        if ($request->boolean('save')) $saved->push($id);
        $request->session()->put('saved', $saved->values()->all());
        return back();
    }

    public function subscribe(Request $request)
    {
        $data = $request->validate(['email'=>'required|email|max:254','consent'=>'accepted']);
        DB::table('subscribers')->insertOrIgnore([
            'email'=>strtolower(trim($data['email'])),
            'source'=>$request->session()->get('reader_source', 'direct'),
            'consented_at'=>now(),
        ]);
        return back()->with('signup', 'நன்றி! உங்கள் பதிவு பெறப்பட்டது.');
    }
}
