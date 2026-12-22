@extends('layout')
@section('content')
@php($heading=request('q')?'தேடல் முடிவுகள்':(request('section') ?: request('author') ?: request('topic') ?: (request('saved')?'சேமித்தவை':(request('watch')?'காணொளிகள்':'அண்மைச் செய்திகள்'))))
<div class="reader-grid"><section><div class="feed-head"><h1>{{ $heading }}</h1><span class="edition">தமிழ்</span></div>
@if($profile)<p class="next">{{ $profile }}</p>@endif
@forelse($stories as $story)
@php($p=$story->approved)
<div class="post"><div class="byline"><img class="avatar" src="/left-lane-logo.png" width="36" height="36" alt=""><div><strong>{{ $p['author'] }}</strong><small>{{ $story->published_at->format('d.m.Y') }}</small></div><a class="pill" href="{{ route('home',['section'=>$p['section']]) }}">{{ $p['section'] }}</a>@if(!empty($p['type']))<span>{{ ['news'=>'செய்தி','analysis'=>'பகுப்பாய்வு','opinion'=>'கருத்து'][$p['type']] }}</span>@endif</div>
<a href="{{ route('story',$story->slug) }}">@if($p['image'] || $p['video'])<div class="media"><img alt="{{ $p['alt'] }}" src="{{ $p['image'] ?: 'https://i.ytimg.com/vi/'.$p['video'].'/hqdefault.jpg' }}" loading="{{ $loop->first?'eager':'lazy' }}">@if($p['video'])<span class="play" aria-hidden="true">▶</span>@endif</div>@endif
<h2>{{ $p['title'] }}</h2></a>@include('partials.actions')</div>
@empty<p class="empty">{{ request('saved')?'சேமித்த செய்திகள் இங்கே தோன்றும்.':'செய்திகள் இல்லை.' }}</p>@endforelse
{{ $stories->links() }}</section><aside class="side">
@if($stories->count()>1)<section class="next"><h2>இந்தப் பதிப்பில்</h2>@foreach($stories->skip(1)->take(3) as $item)<a href="{{ route('story',$item->slug) }}"><span>{{ sprintf('%02d',$loop->iteration) }}</span>{{ $item->approved['title'] }}</a>@endforeach</section>@endif
@include('partials.signup')</aside></div>
@endsection
