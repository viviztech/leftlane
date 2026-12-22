@extends('layout')
@section('content')
<h1>{{ ucfirst($directory) }}</h1>
<form class="admin-form" method="post" action="/desk/directory/{{ $directory }}">@csrf
<label class="field">New {{ $directory==='tags'?'tag':'category' }}<input name="name" required maxlength="100"></label>
<label class="field">Description<textarea name="description"></textarea></label><button class="action">Add entry</button></form>
@forelse($terms as $term)<details class="next"><summary>{{ $term->name }}</summary>
<form method="post" action="/desk/directory/{{ $directory }}/{{ $term->id }}">@csrf
<label class="field">Name<input required name="name" maxlength="100" value="{{ $term->name }}"></label>
<label class="field">Description<textarea name="description">{{ $term->description }}</textarea></label><button class="action">Save changes</button></form>
<form method="post" action="/desk/directory/{{ $directory }}/{{ $term->id }}">@csrf @method('DELETE')<button>Remove if unused</button></form>
</details>@empty<p>No entries yet.</p>@endforelse{{ $terms->links() }}
@endsection
