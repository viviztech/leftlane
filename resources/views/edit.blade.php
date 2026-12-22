@extends('layout')
@section('content')
<h1>{{ $story?'Edit story':'New story' }}</h1>@if($story)<a href="/desk/preview/{{ $story->id }}">Preview saved draft →</a>@endif @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
@if(session('notice'))<p role="status">{{ session('notice') }}</p>@endif
<p><a href="/desk/library">Media &amp; directory</a>@if($story && auth()->user()->role==='editor') · <a href="/desk/history/{{ $story->id }}">Revision history</a>@endif</p>
@foreach($terms as $kind=>$items)<datalist id="list-{{ $kind }}">@foreach($items as $item)<option value="{{ $item->name }}"></option>@endforeach</datalist>@endforeach
<form method="post" enctype="multipart/form-data" action="/desk/save/{{ $story?->id }}">@csrf
@foreach(['title'=>'Headline','author'=>'Byline','section'=>'Category','topic'=>'Primary tag','video'=>'YouTube video ID','source'=>'Source URL','credit'=>'Image credit','alt'=>'Image description','correction'=>'Public correction note'] as $key=>$label)
<label class="field">{{ $label }}<input list="list-{{ $key }}" name="{{ $key }}" value="{{ old($key,$story?->working[$key]??'') }}"></label>@endforeach
<fieldset><legend>Additional tags</legend>@foreach($terms->get('topic',collect()) as $tag)<label><input type="checkbox" name="tags[]" value="{{ $tag->name }}" @checked(in_array($tag->name,old('tags',$story?->working['tags']??[]),true))> {{ $tag->name }}</label> @endforeach</fieldset>
<label class="field">Article type<select name="type">@foreach(['news'=>'News','analysis'=>'Analysis','opinion'=>'Opinion'] as $key=>$name)<option value="{{ $key }}" @selected(old('type',$story?->working['type']??'news')===$key)>{{ $name }}</option>@endforeach</select></label>
<label class="field">Formatting<select name="format"><option value="plain">Plain text</option><option value="markdown" @selected(old('format',$story?->working['format']??($story?'plain':'markdown'))==='markdown')>Rich text (Markdown)</option></select></label>
<div id="format-tools"><button type="button" data-prefix="**" data-suffix="**">Bold</button> · <button type="button" data-prefix="*" data-suffix="*">Italic</button> · <button type="button" data-prefix="
## ">Heading</button> · <button type="button" data-prefix="
- ">List</button></div>
<label class="field">Article<textarea id="article-body"  rows="12" name="body">{{ old('body',$story?->working['body']??'') }}</textarea></label><label class="field">Media library<select name="asset" id="media-choice"><option value="">Keep current lead image</option>@foreach($assets as $asset)<option value="{{ $asset->id }}" data-url="{{ $asset->url }}" data-alt="{{ $asset->alt }}" data-caption="{{ $asset->caption }}">{{ $asset->alt ?: basename($asset->url) }}</option>@endforeach</select></label>
<button type="button" id="insert-media">Insert selected image and caption into article instead</button>
<label class="field">Lead image<input type="file" name="photo" accept="image/*"></label>
@if(auth()->user()->role==='editor')<label class="field">Publication time (UTC; editable until first publication)<input type="datetime-local" name="publish_at" value="{{ old('publish_at',$story?->published_at?->format('Y-m-d\TH:i')) }}" @disabled($story?->published_at?->isPast())></label><label><input type="checkbox" name="lead" value="1" @checked($story?->lead)> Lead story</label>@endif
<div><x-button type="submit" name="action" value="draft" text="Save draft" /> <button class="action" name="action" value="review">Submit for review</button> @if(auth()->user()->role==='editor')<button class="action" name="action" value="publish">Publish / schedule</button>@endif</div></form>
@if($story?->approved && auth()->user()->role==='editor')<details class="next"><summary>Withdraw publication</summary><p>This removes public access and cancels scheduled publication. The draft remains editable.</p><form method="post" action="/desk/withdraw/{{ $story->id }}">@csrf<button class="action">Confirm withdrawal</button></form></details>@endif
@if($story && auth()->user()->role==='editor')<details class="next"><summary>Move article to trash</summary><form method="post" action="/desk/articles/{{ $story->id }}">@csrf @method('DELETE')<p>The article will be removed from public pages. It can be restored as a draft.</p><button class="action">Confirm move to trash</button></form></details>@endif
@endsection
