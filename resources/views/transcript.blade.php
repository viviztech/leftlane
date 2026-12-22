@extends('layout')
@section('content')
<h1>Transcript drafting</h1><a href="/desk">← Newsroom</a><p>Generate suggestions from a transcript using the configured model. Nothing is published or added to a story automatically.</p>
<form method="post">@csrf<label class="field">Source transcript<textarea required rows="12" name="transcript">{{ old('transcript',$transcript??'') }}</textarea></label>@error('transcript')<p role="alert">{{ $message }}</p>@enderror<button class="action">Generate Tamil suggestions</button></form>
@isset($suggestion)<h2>Suggestions for editorial review</h2><div class="prose">{{ $suggestion }}</div>@endisset
@endsection
