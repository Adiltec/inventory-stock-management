@extends('layout')
@section('title', $product->name)
@section('body')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
    <div><h1 class="h4 mb-1">{{ $product->name }}</h1><div class="{{ $product->isLow() ? 'text-danger' : 'text-secondary' }}">{{ $product->stock }} in stock, reorder at {{ $product->reorder_level }}</div></div>
    <div class="text-center bg-white p-2 border rounded"><img src="/products/{{ $product->id }}/barcode" alt="Barcode {{ $product->barcodeValue() }}" style="height: 50px; max-width: 220px"><div class="small">{{ $product->barcodeValue() }} | <a href="/products/{{ $product->id }}/label">Print label</a></div></div>
</div>
<div class="card mb-3"><div class="card-body"><h2 class="h5">Record stock change</h2>
<form method="post" action="/products/{{ $product->id }}/movements" class="row g-3">@csrf
    <div class="col-md-3"><label class="form-label" for="type">Type</label><select class="form-select" id="type" name="type"><option value="sale">Sale (stock out)</option><option value="purchase">Purchase (stock in)</option>@if(auth()->user()->hasRole('admin'))<option value="adjustment">Adjustment (+ or -)</option>@endif</select></div>
    <div class="col-md-2"><label class="form-label" for="quantity">Quantity</label><input class="form-control" id="quantity" type="number" name="quantity" required></div>
    <div class="col-md-2"><label class="form-label" for="unit_price">Unit price</label><input class="form-control" id="unit_price" type="number" step="0.01" min="0" name="unit_price" value="{{ $product->price }}" required></div>
    <div class="col-md-3"><label class="form-label" for="note">Note</label><input class="form-control" id="note" name="note" maxlength="255"></div>
    <div class="col-md-2 d-flex align-items-end"><button class="btn btn-success w-100">Record</button></div></form></div></div>
<div class="card mb-3"><div class="card-body"><h2 class="h5">Stock history</h2><div class="table-responsive"><table class="table table-sm"><thead><tr><th>Date</th><th>Type</th><th class="num">Quantity</th><th class="num">Unit price</th><th class="num">Stock after</th><th>User</th><th>Note</th></tr></thead><tbody>
@forelse($movements as $m)<tr><td>{{ $m->created_at->format('Y-m-d H:i') }}</td><td>{{ $m->type }}</td><td class="num">{{ $m->quantity }}</td><td class="num">{{ number_format($m->unit_price, 2) }}</td><td class="num">{{ $m->stock_after }}</td><td>{{ $m->user?->name }}</td><td>{{ $m->note }}</td></tr>@empty<tr><td colspan="7">No stock changes yet.</td></tr>@endforelse</tbody></table></div>{{ $movements->links('pagination::bootstrap-5') }}</div></div>
@if(auth()->user()->hasRole('admin'))
<div class="card"><div class="card-body"><h2 class="h5">Edit product</h2><form method="post" action="/products/{{ $product->id }}" class="row g-3 mb-3">@csrf @method('PUT') @include('products.fields')<div class="col-12"><button class="btn btn-primary">Save product</button></div></form>
<form method="post" action="/products/{{ $product->id }}" onsubmit="return confirm('Delete this product?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete product</button></form></div></div>
@endif
@endsection
