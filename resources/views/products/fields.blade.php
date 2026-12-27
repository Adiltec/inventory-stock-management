<div class="col-md-3"><label class="form-label" for="sku">SKU</label><input class="form-control" id="sku" name="sku" value="{{ old('sku', $product?->sku) }}" required></div>
<div class="col-md-3"><label class="form-label" for="barcode">Maker's barcode (optional)</label><input class="form-control" id="barcode" name="barcode" value="{{ old('barcode', $product?->barcode) }}"></div>
<div class="col-md-6"><label class="form-label" for="name">Name</label><input class="form-control" id="name" name="name" value="{{ old('name', $product?->name) }}" required></div>
@foreach(['category_id' => ['Category', $categories], 'supplier_id' => ['Supplier', $suppliers]] as $field => [$label, $options])
<div class="col-md-3"><label class="form-label" for="{{ $field }}">{{ $label }}</label><select class="form-select" id="{{ $field }}" name="{{ $field }}" required>@foreach($options as $o)<option value="{{ $o->id }}" @selected(old($field, $product?->$field) == $o->id)>{{ $o->name }}</option>@endforeach</select></div>
@endforeach
<div class="col-md-3"><label class="form-label" for="price">Selling price (Rs.)</label><input class="form-control" id="price" type="number" step="0.01" min="0" name="price" value="{{ old('price', $product?->price) }}" required></div>
<div class="col-md-3"><label class="form-label" for="reorder_level">Reorder level</label><input class="form-control" id="reorder_level" type="number" min="0" name="reorder_level" value="{{ old('reorder_level', $product?->reorder_level) }}" required></div>
