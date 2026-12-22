@extends('layout')
@section('content')
<h1>Newsroom library</h1><a href="/desk">← Newsroom</a>
@if(session('notice'))<p role="status">{{ session('notice') }}</p>@endif
@foreach($errors->all() as $error)<p role="alert">{{ $error }}</p>@endforeach
<section class="next"><h2>Authors, sections and topics</h2>
@foreach($terms->groupBy('kind') as $kind=>$items)<h3>{{ ucfirst($kind) }}</h3>@foreach($items as $term)<p>{{ $term->name }} — {{ $term->description }}</p>@endforeach @endforeach
@if(auth()->user()->role==='editor')<form method="post" action="/desk/library/terms">@csrf<label class="field">Type<select name="kind"><option>author</option><option>section</option><option>topic</option></select></label><label class="field">Name<input required name="name"></label><label class="field">Profile or description<textarea name="description"></textarea></label><button class="action">Save directory entry</button></form>@endif</section>
<section class="next"><h2>Reusable images</h2><form method="post" enctype="multipart/form-data" action="/desk/library/media">@csrf<label class="field">Image<input required type="file" name="photo" accept="image/*"></label><label class="field">Image description<input required name="alt"></label><label class="field">Caption / credit<input name="caption"></label><button class="action">Upload image</button></form>
@foreach($assets as $asset)<figure><img width="160" src="{{ $asset->url }}" alt="{{ $asset->alt }}"><figcaption>{{ $asset->caption ?: $asset->alt }}</figcaption></figure>@endforeach{{ $assets->links() }}</section>
@endsection
