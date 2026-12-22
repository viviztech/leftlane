@extends('layout')
@section('content')
<h1>Newsroom</h1><a class="action" href="/desk/edit">New story</a><form method="post" action="/logout" style="float:right">@csrf<button>Sign out</button></form>
@if(auth()->user()->role==='editor')<section class="next" style="margin-top:20px"><h2>Newsletter signups by source</h2>@forelse($sources as $row)<p>{{ $row->source }}: {{ $row->total }}</p>@empty<p>No signups yet.</p>@endforelse</section>@endif
<h2>Article queue</h2><livewire:story-queue/>
@endsection
