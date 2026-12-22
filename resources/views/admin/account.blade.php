@extends('layout')
@section('content')
<h1>{{ $user?'Edit account':'Add user' }}</h1>
<form class="admin-form" method="post" action="/desk/users/save/{{ $user?->id }}">@csrf
<label class="field">Name<input required name="name" value="{{ old('name',$user?->name) }}"></label>
<label class="field">Email<input required type="email" name="email" value="{{ old('email',$user?->email) }}"></label>
<label class="field">Role<select name="role">@foreach(['contributor','editor'] as $role)<option @selected(old('role',$user?->role)===$role)>{{ $role }}</option>@endforeach</select></label>
<label class="field">Access<select name="active"><option value="1" @selected(old('active',$user?->active??1))>Active</option><option value="0" @selected(!old('active',$user?->active??1))>Disabled</option></select></label>
<label class="field">{{ $user?'New password (leave blank to keep)':'Password' }}<input type="password" minlength="12" autocomplete="new-password" name="password" @required(!$user)></label>
<label class="field">Confirm password<input type="password" autocomplete="new-password" name="password_confirmation"></label>
<button class="action">Save account</button></form>
@endsection
