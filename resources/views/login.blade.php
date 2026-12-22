@extends('layout')
@section('content')
<h1>Newsroom sign in</h1><form method="post">@csrf<label class="field">Email<input required type="email" name="email"></label><label class="field">Password<input required type="password" name="password"></label>{{ $errors->first() }} <button class="action">Sign in</button></form>
@endsection
