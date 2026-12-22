@extends('layout')
@php
    $p = ($preview ?? false) ? $story->working : $story->approved;
@endphp
@section('title',$p['title'].' — Left Lane Tamil')
@section('meta')
@php
    $canonical = route('story', $story->slug);
    $description = Str::limit($p['body'] ?: $p['title'], 155);
    $image = $p['image'] ? url($p['image']) : ($p['video'] ? 'https://i.ytimg.com/vi/'.$p['video'].'/hqdefault.jpg' : asset('left-lane-logo.png'));
    $schema = ['@context'=>'https://schema.org','@type'=>$p['body']?'NewsArticle':'WebPage','headline'=>$p['title'],'author'=>['@type'=>'Organization','name'=>$p['author']],'datePublished'=>$story->published_at?->toAtomString()];
    $schema['image']=$image;
    $schema['dateModified']=max($p['modified_at']??'', $story->published_at?->toAtomString()??'');
    $schema['breadcrumb']=['@type'=>'BreadcrumbList','itemListElement'=>[
        ['@type'=>'ListItem','position'=>1,'name'=>'முகப்பு','item'=>route('home')],
        ['@type'=>'ListItem','position'=>2,'name'=>$p['section'],'item'=>route('home',['section'=>$p['section']])],
        ['@type'=>'ListItem','position'=>3,'name'=>$p['title'],'item'=>$canonical],
    ]];
    if ($p['video']) {
        $schema['video']=['@type'=>'VideoObject','name'=>$p['title'],'description'=>$description,'thumbnailUrl'=>'https://i.ytimg.com/vi/'.$p['video'].'/hqdefault.jpg','embedUrl'=>'https://www.youtube-nocookie.com/embed/'.$p['video']];
        if ($story->slug===$p['video'] && $story->published_at) $schema['video']['uploadDate']=$story->published_at->toAtomString();
    }
@endphp
<link rel="canonical" href="{{ $canonical }}">
<meta name="description" content="{{ $description }}">
<meta property="og:site_name" content="Left Lane தமிழ்">
<meta property="og:type" content="article">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:title" content="{{ $p['title'] }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:image" content="{{ $image }}">
<meta property="og:image:alt" content="{{ $p['alt'] ?: $p['title'] }}">
<meta name="twitter:card" content="summary_large_image">
<script type="application/ld+json">{!! json_encode($schema,JSON_HEX_TAG|JSON_UNESCAPED_UNICODE) !!}</script>
@endsection
@section('content')
@if($preview??false)<p>Private draft preview · <a href="/desk/edit/{{ $story->id }}">Back to editor</a></p>@endif
<article><small>{{ ['news'=>'செய்தி','analysis'=>'பகுப்பாய்வு','opinion'=>'கருத்து'][$p['type']??''] ?? '' }} <a href="/">{{ __('முகப்பு') }}</a> / <a href="{{ url('/').'?'.http_build_query(['section'=>$p['section']]) }}">{{ $p['section'] }}</a></small><h1>{{ $p['title'] }}</h1><p><a href="{{ url('/').'?'.http_build_query(['author'=>$p['author']]) }}">{{ $p['author'] }}</a> · {{ $story->published_at?->format('d.m.Y') }}</p>
@if($p['image'])<figure><img src="{{ $p['image'] }}" alt="{{ $p['alt'] }}"><figcaption>{{ $p['credit'] }}</figcaption></figure>@endif
@if($p['video'])<a class="player" href="https://www.youtube.com/watch?v={{ $p['video'] }}" data-video="{{ $p['video'] }}"><img src="https://i.ytimg.com/vi/{{ $p['video'] }}/hqdefault.jpg" alt=""><b>▶ காணொளியைப் பார்க்க</b></a>@endif
@if(($p['format']??'plain')==='markdown')<div class="prose article-body">{!! Str::markdown($p['body']??'', ['html_input'=>'strip','allow_unsafe_links'=>false]) !!}</div>@else<div class="prose">{{ $p['body'] }}</div>@endif
@foreach(array_filter($p['tags']??[$p['topic']??null]) as $tag)<a class="pill" href="{{ route('home',['topic'=>$tag]) }}">#{{ $tag }}</a> @endforeach
@if(!empty($p['modified_at']) && $story->published_at && strtotime($p['modified_at'])>$story->published_at->timestamp)<p>புதுப்பிக்கப்பட்டது: {{ \Illuminate\Support\Carbon::parse($p['modified_at'])->format('d.m.Y H:i') }} UTC</p>@endif@if($p['source'])<a href="{{ $p['source'] }}">மூலம் ↗</a>@endif @if($p['correction'])<p>திருத்தம் {{ $p['corrected_at']??'' }}: {{ $p['correction'] }}</p>@endif@unless($preview??false)@include('partials.actions')<p><a href="{{ route('corrections',$story->slug) }}">இந்தச் செய்தியில் பிழையைச் சுட்டிக்காட்டுங்கள் →</a></p>@endunless
@if(isset($related) && $related->isNotEmpty())<section class="next"><h2>தொடர்புடைய செய்திகள்</h2>@foreach($related as $item)<a href="{{ route('story',$item->slug) }}">{{ $item->approved['title'] }}</a>@endforeach</section>@endif
</article>@include('partials.signup')
<script>document.querySelector('.player')?.addEventListener('click',function(e){e.preventDefault();const f=document.createElement('iframe');f.title=this.textContent.trim();f.src='https://www.youtube-nocookie.com/embed/'+this.dataset.video+'?autoplay=1';f.allow='autoplay; fullscreen';this.replaceWith(f)})</script>
@endsection
