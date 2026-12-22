<?php
use App\Models\Story;
use App\Http\Controllers\EditorialController;
use App\Http\Controllers\NewsroomAdminController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Http\Controllers\ReaderController;
Route::get('/', [ReaderController::class, 'index'])->name('home');
Route::get('/story/{slug}', [ReaderController::class, 'show'])->name('story');
Route::post('/story/{slug}/bookmark', [ReaderController::class, 'bookmark']);
Route::post('/subscribe', [ReaderController::class, 'subscribe'])->middleware('throttle:10,1');
Route::match(['get','post'], '/newsletter/unsubscribe/{subscriber}', function (Request $request, int $subscriber) {
    $removed = false;
    if ($request->isMethod('post')) {
        DB::table('subscribers')->where('id', $subscriber)->delete();
        $removed = true;
    }
    return response()->view('newsletter.unsubscribe', compact('removed'))->header('Referrer-Policy', 'no-referrer');
})->whereNumber('subscriber')->middleware('signed')->name('newsletter.unsubscribe');
Route::get('/feed.xml',fn()=>response()->view('feed',['stories'=>Story::visible()->latest('published_at')->limit(50)->get()])->header('Content-Type','application/rss+xml'));
Route::get('/news-sitemap.xml', fn()=>response()->view('news-sitemap',['stories'=>Story::visible()->where('published_at','>=',now()->subDays(2))->where('approved->body','!=','')->latest('published_at')->limit(1000)->get()])->header('Content-Type','application/xml'));
Route::get('/sitemap.xml',fn()=>response()->view('sitemap',['stories'=>Story::visible()->get()])->header('Content-Type','application/xml'));
Route::view('/privacy-policy.html', 'privacy')->name('privacy');
Route::view('/editorial-standards', 'standards')->name('standards');
Route::get('/corrections/{slug?}', function (?string $slug = null) {
    $story = $slug === null ? null : Story::visible()->whereSlug($slug)->firstOrFail();
    return view('corrections', compact('story'));
})->name('corrections');
Route::view('/about', 'about')->name('about');
Route::view('/login','login')->name('login');
Route::post('/login',function(Request $r){
    if(!Auth::attempt($r->validate(['email'=>'required|email','password'=>'required|string']) + ['active'=>true])) return back()->withErrors(['email'=>'Invalid credentials']);
    $r->session()->regenerate();return redirect('/desk');
})->middleware('throttle:5,1');
Route::middleware('auth')->group(function(){
    Route::view('/desk/articles','admin.articles');
    Route::middleware('can:manage-newsroom')->group(function () {
        Route::get('/desk/users',[NewsroomAdminController::class,'users']);
        Route::get('/desk/users/edit/{user?}',[NewsroomAdminController::class,'userForm']);
        Route::post('/desk/users/save/{user?}',[NewsroomAdminController::class,'saveUser']);
        Route::get('/desk/directory/{directory}',[NewsroomAdminController::class,'directory']);
        Route::post('/desk/directory/{directory}/{id?}',[NewsroomAdminController::class,'saveTerm'])->whereNumber('id');
        Route::delete('/desk/directory/{directory}/{id}',[NewsroomAdminController::class,'removeTerm'])->whereNumber('id');
        Route::delete('/desk/articles/{story}',[NewsroomAdminController::class,'trash']);
        Route::post('/desk/articles/{id}/recover',[NewsroomAdminController::class,'recover'])->whereNumber('id');
    });
    Route::get('/desk/library',[EditorialController::class,'library']);
    Route::post('/desk/library/terms',[EditorialController::class,'term']);
    Route::post('/desk/library/media',[EditorialController::class,'upload']);
    Route::get('/desk/history/{story}',[EditorialController::class,'history']);
    Route::post('/desk/history/{story}/{revision}',[EditorialController::class,'restore']);
    Route::post('/desk/withdraw/{story}',[EditorialController::class,'withdraw']);
    Route::view('/desk/transcript','transcript');
    Route::post('/desk/transcript',[EditorialController::class,'suggest'])->middleware('throttle:10,1');
    Route::post('/logout',function(Request $r){Auth::logout();$r->session()->invalidate();$r->session()->regenerateToken();return redirect('/');});
    Route::get('/desk',fn()=>view('desk',['sources'=>auth()->user()->role==='editor' ? DB::table('subscribers')->selectRaw('source, count(*) as total')->groupBy('source')->get() : collect()]));
    Route::get('/desk/edit/{story?}',function(?Story $story=null){
        abort_if($story && auth()->user()->role!=='editor' && $story->user_id!==auth()->id(),403);
        return view('edit',['story'=>$story,'terms'=>DB::table('editorial_terms')->orderBy('name')->get()->groupBy('kind'),'assets'=>DB::table('media_assets')->latest('id')->get()]);
    });
    Route::get('/desk/preview/{story}', function(Story $story){
        abort_if(auth()->user()->role!=='editor' && $story->user_id!==auth()->id(),403);
        return response()->view('story',['story'=>$story,'preview'=>true])->header('Cache-Control','private, no-store')->header('X-Robots-Tag','noindex');
    });
    Route::post('/desk/save/{story?}',function(Request $r,?Story $story=null){
        $editor=$r->user()->role==='editor';
        abort_if(!$editor && (($story && $story->user_id!==auth()->id()) || $r->input('action')==='publish'),403);
        $data=$r->validate(['title'=>'required|string|max:400','body'=>'nullable|string','format'=>'nullable|in:plain,markdown','type'=>'nullable|in:news,analysis,opinion','section'=>'required|string|max:100','author'=>'required|string|max:150','topic'=>'nullable|string|max:100','video'=>'nullable|regex:/^[A-Za-z0-9_-]{11}$/','source'=>'nullable|url:http,https','correction'=>'nullable|string','alt'=>'nullable|string','credit'=>'nullable|string']);
        $tags=$r->validate(['tags'=>'nullable|array|max:30','tags.*'=>'required|string|max:100'])['tags']??[];
        $data['tags']=array_values(array_unique(array_filter(array_merge([$data['topic']??null],$tags),fn ($tag)=>$tag!==null && $tag!=='')));
        $data += array_fill_keys(['body','topic','video','source','correction','alt','credit'], '');
        $r->validate(['action'=>'required|in:draft,review,publish','publish_at'=>'nullable|date','photo'=>'nullable|image|max:5120']);
        $r->validate(['asset'=>'nullable|integer|exists:media_assets,id']);
        $asset=$r->filled('asset') ? DB::table('media_assets')->find($r->integer('asset')) : null;
        $data['image']=$r->hasFile('photo')?'/storage/'.$r->file('photo')->store('news','public'):($asset->url??$story?->working['image']??'');
        if ($asset && !$r->hasFile('photo')) {
            $data['alt']=$data['alt'] ?: $asset->alt;
            $data['credit']=$data['credit'] ?: $asset->caption;
        }
        if ($r->hasFile('photo')) DB::table('media_assets')->insertOrIgnore(['url'=>$data['image'],'alt'=>Str::limit($data['alt']??'',250,''),'caption'=>Str::limit($data['credit']??'',250,'')]);
        DB::transaction(function() use($story,$data,$r,$editor){
            $story=$story?Story::lockForUpdate()->findOrFail($story->id):new Story(['slug'=>Str::ulid()->toBase32(),'user_id'=>$r->user()->id]);
            foreach (['author','section','topic'] as $kind) {
                if (!empty($data[$kind])) DB::table('editorial_terms')->insertOrIgnore(['kind'=>$kind,'name'=>$data[$kind]]);
            }
            foreach ($data['tags'] as $tag) DB::table('editorial_terms')->insertOrIgnore(['kind'=>'topic','name'=>$tag]);
            $story->working=$data;
            $story->status=$r->input('action');
            if($editor && $story->status==='publish'){
                $previous=$story->approved;
                if(!empty($data['correction'])) {
                    $data['corrected_at']=($previous['correction']??null)===$data['correction'] ? ($previous['corrected_at']??now()->toDateString()) : now()->toDateString();
                }
                $data['modified_at']=now()->toAtomString();
                $story->approved=$data;
                if (!$story->published_at || ($story->published_at->isFuture() && $r->filled('publish_at'))) {
                    $story->published_at=$r->input('publish_at') ?: now();
                }
                $story->status='published';
                if($r->boolean('lead')) Story::where('lead',true)->update(['lead'=>false]);
                $story->lead=$r->boolean('lead');
            }
            $story->save();
            DB::table('revisions')->insert(['story_id'=>$story->id,'user_id'=>$r->user()->id,'content'=>json_encode($data),'created_at'=>now(),'updated_at'=>now()]);
        });return redirect('/desk');
    });
});
