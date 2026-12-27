@extends('layout')
@section('title', 'Products')
@section('body')
<h1 class="h4 mb-3">Products</h1>
<form class="row g-2 mb-3">
    <div class="col-md-5"><input class="form-control" name="q" value="{{ $q }}" placeholder="Name or SKU, or scan a barcode" aria-label="Search products" autofocus></div>
    <div class="col-md-3"><select class="form-select" name="category" aria-label="Category"><option value="">All categories</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>@endforeach</select></div>
    <div class="col-auto form-check align-self-center ms-2"><input class="form-check-input" type="checkbox" id="low" name="low" value="1" @checked(request()->boolean('low'))><label class="form-check-label" for="low">Low stock only</label></div>
    <div class="col-auto"><button class="btn btn-primary">Search</button></div>
</form>
<div class="card mb-3"><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>SKU</th><th>Product</th><th>Category</th><th class="num">Price</th><th class="num">Stock</th></tr></thead><tbody>
@forelse($products as $p)<tr><td>{{ $p->sku }}</td><td><a href="/products/{{ $p->id }}">{{ $p->name }}</a></td><td>{{ $p->category->name }}</td><td class="num">{{ number_format($p->price, 2) }}</td><td class="num {{ $p->isLow() ? 'text-danger fw-semibold' : '' }}">{{ $p->stock }}{{ $p->isLow() ? ' (low)' : '' }}</td></tr>
@empty<tr><td colspan="5">No products found.</td></tr>@endforelse</tbody></table></div></div>
{{ $products->links('pagination::bootstrap-5') }}
@if(auth()->user()->hasRole('admin'))
<div class="card"><div class="card-body"><h2 class="h5">Add product</h2><form method="post" action="/products" class="row g-3">@csrf @include('products.fields', ['product' => null])<div class="col-12"><button class="btn btn-primary">Add product</button></div></form></div></div>
@endif
@endsection
