@extends('layout')
@section('content')
<h1>Revision history</h1><a href="/desk/edit/{{ $story->id }}">← Edit story</a>
@forelse($revisions as $revision)
@php($snapshot=json_decode($revision->content,true))
<details class="next"><summary>#{{ $revision->id }} · {{ $revision->created_at }} UTC · {{ $snapshot['title'] }}</summary>
@foreach($snapshot as $key=>$value)
<p><strong>{{ $key }}</strong>: {{ is_array($value)?implode(', ',$value):$value }}</p>
@if(($story->working[$key]??null)!==$value)<p>Current draft: {{ is_array($story->working[$key]??null)?implode(', ',$story->working[$key]):($story->working[$key]??'—') }}</p>@endif
@endforeach<form method="post" action="/desk/history/{{ $story->id }}/{{ $revision->id }}">@csrf<button class="action">Restore this version as draft</button></form></details>
@empty<p>No recorded revisions yet.</p>@endforelse{{ $revisions->links() }}
@endsection
