@extends('layout')
@section('meta')
<meta name="description" content="தமிழகத்தின் சமூக, அரசியல், பொருளாதாரச் செய்திகள் மற்றும் Left Lane தமிழ் காணொளிகள்."><link rel="canonical" href="{{ route('home') }}">
@endsection
@section('content')
@if($lead)
<div class="edition-grid"><section class="splash">
@php($p=$lead->approved)
<a class="splash-link" href="{{ route('story',$lead->slug) }}">
@if($p['image'] || $p['video'])<img class="splash-photo" fetchpriority="high" alt="{{ $p['alt'] }}" src="{{ $p['image'] ?: 'https://i.ytimg.com/vi/'.$p['video'].'/hqdefault.jpg' }}">@endif
<div class="splash-copy"><div class="rubric">முதன்மைச் செய்தி <span> / {{ $p['section'] }}</span></div><h1>{{ $p['title'] }}</h1><div class="signature">{{ $p['author'] }} <span aria-hidden="true">↗</span></div></div></a></section>
<section class="bulletins"><div class="section-head"><h2>அண்மைச் செய்திகள்</h2><a href="/?latest=1" aria-label="அனைத்து அண்மைச் செய்திகள்">↗</a></div>
@foreach($headlines as $item)<a class="brief" href="{{ route('story',$item->slug) }}"><small>{{ $item->approved['section'] }}</small><h3>{{ $item->approved['title'] }}</h3></a>@endforeach</section></div>
@else<p class="empty">செய்திகள் இல்லை.</p>@endif
@if($videos->isNotEmpty())<section class="watch-block"><div class="section-head"><h2>காணொளிகள்</h2><a href="/?watch=1">அனைத்தும் ↗</a></div><div class="watch-grid">
@foreach($videos as $item)<a href="{{ route('story',$item->slug) }}"><div class="watch-image"><img loading="lazy" src="https://i.ytimg.com/vi/{{ $item->approved['video'] }}/hqdefault.jpg" alt=""><span aria-hidden="true">▶</span></div><h3>{{ $item->approved['title'] }}</h3></a>@endforeach</div></section>@endif
<div class="lower-edition"><section class="directory"><h2>செய்திப் பிரிவுகள்</h2>@foreach($sections as $section)<a href="{{ route('home',['section'=>$section]) }}">{{ $section }} ↗</a>@endforeach<a href="/feed.xml">RSS ↗</a></section>@include('partials.signup')</div>
@endsection
