@extends('layout')
@section('title', 'Report')
@section('body')
<h1 class="h4 mb-3">Stock movements report</h1>
<form class="row g-3 align-items-end mb-3">
    <div class="col-md-3"><label class="form-label" for="from">From</label><input class="form-control" id="from" type="date" name="from" value="{{ request('from') }}"></div>
    <div class="col-md-3"><label class="form-label" for="to">To</label><input class="form-control" id="to" type="date" name="to" value="{{ request('to') }}"></div>
    <div class="col-md-2"><label class="form-label" for="type">Type</label><select class="form-select" id="type" name="type"><option value="">All</option>@foreach(\App\Models\Movement::TYPES as $t)<option @selected(request('type') === $t)>{{ $t }}</option>@endforeach</select></div>
    <div class="col-auto"><button class="btn btn-primary">Filter</button></div></form>
<p>Movements: @foreach(['pdf' => 'PDF', 'xlsx' => 'Excel', 'csv' => 'CSV'] as $f => $label)<a class="btn btn-sm btn-outline-secondary" href="/report/movements/{{ $f }}?{{ http_build_query(request()->only('from', 'to', 'type')) }}">{{ $label }}</a> @endforeach
<span class="ms-3">Current stock:</span> @foreach(['pdf' => 'PDF', 'xlsx' => 'Excel', 'csv' => 'CSV'] as $f => $label)<a class="btn btn-sm btn-outline-secondary" href="/report/stock/{{ $f }}">{{ $label }}</a> @endforeach</p>
<div class="row g-3 mb-3">@foreach($totals as $t)<div class="col-md-4"><div class="card"><div class="card-body"><div class="text-secondary small">{{ ucfirst($t->type) }}: {{ $t->units }} units</div><div class="stat">Rs. {{ number_format($t->amount, 2) }}</div></div></div></div>@endforeach</div>
<div class="card mb-3"><div class="table-responsive"><table class="table table-sm mb-0"><thead><tr><th>Date</th><th>Product</th><th>Type</th><th class="num">Quantity</th><th class="num">Amount</th><th>User</th></tr></thead><tbody>
@forelse($movements as $m)<tr><td>{{ $m->created_at->format('Y-m-d H:i') }}</td><td><a href="/products/{{ $m->product_id }}">{{ $m->product->name }}</a></td><td>{{ $m->type }}</td><td class="num">{{ $m->quantity }}</td><td class="num">{{ number_format($m->quantity * $m->unit_price, 2) }}</td><td>{{ $m->user?->name }}</td></tr>@empty<tr><td colspan="6">Nothing matches.</td></tr>@endforelse</tbody></table></div></div>
{{ $movements->links('pagination::bootstrap-5') }}
@endsection
