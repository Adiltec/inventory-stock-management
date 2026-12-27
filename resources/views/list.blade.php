@extends('layout')
@section('title', ucfirst($type))
@section('body')
<h1 class="h4 mb-3">{{ ucfirst($type) }}</h1>
@php($fields = $type === 'suppliers' ? ['name', 'phone', 'email'] : ['name'])
<div class="card mb-3"><ul class="list-group list-group-flush">
@forelse($items as $item)
    <li class="list-group-item d-flex flex-wrap gap-2 align-items-center">
        <form method="post" action="/lists/{{ $type }}/{{ $item->id }}" class="d-flex flex-wrap gap-2 flex-grow-1">@csrf @method('PUT')
            @foreach($fields as $f)<input class="form-control form-control-sm w-auto" name="{{ $f }}" value="{{ $item->$f }}" placeholder="{{ ucfirst($f) }}" aria-label="{{ ucfirst($f) }}" @required($f === 'name')>@endforeach
            <button class="btn btn-sm btn-outline-secondary">Save</button></form>
        <span class="text-secondary small">{{ $item->products_count }} products</span>
        <form method="post" action="/lists/{{ $type }}/{{ $item->id }}" onsubmit="return confirm('Delete this entry?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" @disabled($item->products_count)>Delete</button></form>
    </li>
@empty<li class="list-group-item">Nothing here yet.</li>@endforelse
</ul></div>
{{ $items->links('pagination::bootstrap-5') }}
<form method="post" action="/lists/{{ $type }}" class="d-flex flex-wrap gap-2">@csrf
    @foreach($fields as $f)<input class="form-control w-auto" name="{{ $f }}" placeholder="{{ ucfirst($f) }}" aria-label="New {{ $f }}" @required($f === 'name')>@endforeach
    <button class="btn btn-primary">Add</button></form>
@endsection
