@extends('layout')
@section('title','செய்தி மடலில் இருந்து விலக — Left Lane தமிழ்')
@section('content')
<article><h1>செய்தி மடலில் இருந்து விலக</h1>
@if($removed)<p role="status">உங்கள் சந்தா நீக்கப்பட்டது.</p>
@else<p>சந்தாவை நீக்கிய பிறகு செய்தி மடல் அனுப்பப்படாது.</p>
<form action="{{ request()->fullUrl() }}" method="post">@csrf<button class="action">சந்தாவை நீக்கு</button></form>@endif
</article>
@endsection
