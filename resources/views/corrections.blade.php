@extends('layout')
@section('title','திருத்தம் மற்றும் தொடர்பு — Left Lane தமிழ்')
@section('content')
@php
    $subject = 'திருத்தக் கோரிக்கை'.($story ? ': '.$story->approved['title'] : '');
    $body = $story ? route('story',$story->slug)."\n\n" : '';
    $mail = 'mailto:theleftlanemedia@gmail.com?'.http_build_query(['subject'=>$subject,'body'=>$body], '', '&', PHP_QUERY_RFC3986);
@endphp
<article><h1>திருத்தம் மற்றும் தொடர்பு</h1>
@if($story)<p>செய்தி: <a href="{{ route('story',$story->slug) }}">{{ $story->approved['title'] }}</a></p>@endif
<p>பிழை உள்ள வாக்கியம், சரியான தகவல், அதற்கான ஆதாரம் ஆகியவற்றை எங்களுக்கு அனுப்புங்கள். காணொளி எனில், பிழை இடம்பெறும் நேரத்தையும் குறிப்பிடுங்கள்.</p>
<p><a class="action" href="{{ $mail }}">மின்னஞ்சல் எழுதுங்கள் ↗</a></p>
<p>இந்த இணைப்பு உங்கள் மின்னஞ்சல் செயலியைத் திறக்கும். நேரடியாக எழுத: <a href="mailto:theleftlanemedia@gmail.com">theleftlanemedia@gmail.com</a>.</p>
<a href="{{ route('standards') }}">ஆசிரியர் நெறிமுறைகள் →</a></article>
@endsection
