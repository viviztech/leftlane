<!doctype html>
<html lang="ta"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="alternate" type="application/rss+xml" title="Left Lane தமிழ்" href="{{ url('/feed.xml') }}"><link rel="icon" href="/left-lane-logo.png"><title>@yield('title','Left Lane தமிழ் | ஒடுக்கப்படுபவர்களின் குரல்')</title>@yield('meta')
@if(request()->is('desk*'))<tallstackui:script />@livewireStyles @endif
@vite(['resources/css/app.css','resources/js/app.js'])</head>
<body><a class="skip" href="#content">செய்திகளுக்குச் செல்ல</a><header class="mast"><div class="wrap mast-inner">
<a class="wordmark" href="/" aria-label="Left Lane Tamil"><img src="/left-lane-logo.png" width="48" height="48" alt="Left Lane தமிழ்" class="brand-logo"><span class="brand-name">LEFT LANE <em>தமிழ்</em></span></a>
<form action="/" role="search"><input name="q" aria-label="செய்திகளைத் தேடு" value="{{ is_string(request('q'))?request('q'):'' }}" placeholder="செய்திகளைத் தேடு…"></form>
<a class="channel" href="https://www.youtube.com/@LeftLaneTamil">▶ YouTube</a></div></header>
<div class="nav-band"><nav class="wrap news-nav" aria-label="முதன்மை">
@foreach(['முகப்பு'=>'/', 'அண்மை'=>'/?latest=1','காணொளிகள்'=>'/?watch=1','சேமித்தவை'=>'/?saved=1','எங்களை பற்றி'=>'/about'] as $label=>$href)
<a href="{{ $href }}" @if(request()->getRequestUri()===$href) aria-current="page" @endif>{{ $label }}</a>@endforeach
<a href="/#follow">செய்தி மடல்</a></nav></div>
<div class="wrap news-shell"><main id="content">
@if(request()->is('desk*') && auth()->check())
<nav class="admin-nav" aria-label="Newsroom navigation">
@foreach(['Newsroom'=>'/desk','Articles'=>'/desk/articles','Media & authors'=>'/desk/library','Transcript'=>'/desk/transcript'] as $label=>$path)<a href="{{ $path }}">{{ $label }}</a>@endforeach
@can('manage-newsroom')<a href="/desk/users">Users</a><a href="/desk/directory/categories">Categories</a><a href="/desk/directory/tags">Tags</a>@endcan
</nav>
@if(session('notice'))<p role="status">{{ session('notice') }}</p>@endif
@foreach($errors->all() as $error)<p role="alert">{{ $error }}</p>@endforeach
@endif
@yield('content')</main></div><footer class="wrap"><strong>Left Lane தமிழ்</strong> · <a href="/about">எங்களை பற்றி</a> · <a href="{{ route('standards') }}">ஆசிரியர் நெறிமுறைகள்</a> · <a href="{{ route('corrections') }}">திருத்தம் / தொடர்பு</a> · <a href="{{ route('privacy') }}">தனியுரிமை</a> · <a href="/feed.xml">RSS</a> · <a href="/desk">Newsroom</a></footer>
@if(request()->is('desk*'))@livewireScripts @endif</body></html>
