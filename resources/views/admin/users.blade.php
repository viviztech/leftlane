@extends('layout')
@section('content')
<h1>Users</h1><p>Manage newsroom access. Disabling an account preserves its articles and revisions.</p>
<a class="action" href="/desk/users/edit">Add user</a>
<div class="admin-list">@foreach($users as $account)
<div><strong>{{ $account->name }}</strong><span>{{ $account->email }}</span><span>{{ ucfirst($account->role) }} · {{ $account->active?'Active':'Disabled' }}</span><a href="/desk/users/edit/{{ $account->id }}">Edit account →</a></div>
@endforeach</div>{{ $users->links() }}
@endsection
