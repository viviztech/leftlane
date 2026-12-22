<!doctype html><html lang="ta"><head><meta charset="utf-8"></head>
<body><h1>Left Lane தமிழ் செய்தி மடல்</h1>
<ul>@foreach($stories as $story)<li><a href="{{ route('story', $story->slug) }}">{{ $story->approved['title'] }}</a></li>@endforeach</ul>
<p>Left Lane தமிழ் செய்தி மடலுக்குப் பதிவு செய்ததால் இந்த மின்னஞ்சலைப் பெறுகிறீர்கள்.</p>
<a href="{{ $unsubscribe }}">செய்தி மடலில் இருந்து விலக</a></body></html>
