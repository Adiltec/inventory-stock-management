@extends('layout')
@section('title', 'Dashboard')
@section('body')
<h1 class="h4 mb-3">Dashboard</h1>
<div class="row g-3 mb-4">
    @foreach(['Products' => $products, 'Stock value' => 'Rs. '.number_format($value, 2), 'Sales this month' => 'Rs. '.number_format($salesTotal, 2), 'Low stock' => $lowCount] as $label => $figure)
        <div class="col-6 col-lg-3"><div class="card h-100"><div class="card-body"><div class="text-secondary small">{{ $label }}</div><div class="stat {{ $label === 'Low stock' && $lowCount ? 'text-danger' : '' }}">{{ $figure }}</div></div></div></div>
    @endforeach
</div>
<div class="row g-3">
    <div class="col-lg-7"><div class="card h-100"><div class="card-body"><h2 class="h6">Low stock</h2>
        <div class="table-responsive"><table class="table table-sm mb-0"><thead><tr><th>Product</th><th>Supplier</th><th class="num">Stock</th><th class="num">Reorder at</th></tr></thead><tbody>
        @forelse($low as $p)<tr><td><a href="/products/{{ $p->id }}">{{ $p->name }}</a></td><td>{{ $p->supplier->name }}</td><td class="num text-danger">{{ $p->stock }}</td><td class="num">{{ $p->reorder_level }}</td></tr>@empty<tr><td colspan="4">Every product is above its reorder level.</td></tr>@endforelse
        </tbody></table></div></div></div></div>
    <div class="col-lg-5"><div class="card h-100"><div class="card-body"><h2 class="h6">Best sellers this month</h2>
        <ol class="mb-0">@forelse($top as $row)<li>{{ $row->product->name }}: {{ $row->sold }} sold</li>@empty<li>No sales yet.</li>@endforelse</ol></div></div></div>
    <div class="col-12"><div class="card"><div class="card-body"><h2 class="h6">Recent stock changes</h2>
        <div class="table-responsive"><table class="table table-sm mb-0"><thead><tr><th>Date</th><th>Product</th><th>Type</th><th class="num">Quantity</th><th>User</th></tr></thead><tbody>
        @forelse($recent as $m)<tr><td>{{ $m->created_at->format('Y-m-d H:i') }}</td><td>{{ $m->product->name }}</td><td>{{ $m->type }}</td><td class="num">{{ $m->quantity }}</td><td>{{ $m->user?->name }}</td></tr>@empty<tr><td colspan="5">Nothing recorded yet.</td></tr>@endforelse
        </tbody></table></div></div></div></div>
</div>
@endsection
