<!doctype html>
<html lang="en"><head><meta charset="utf-8"><title>Label {{ $product->sku }}</title>
<style>body { font-family: sans-serif; text-align: center; padding: 16px; } img { height: 70px; max-width: 100%; } @media print { button { display: none; } }</style></head>
<body><div><b>{{ $product->name }}</b></div><img src="/products/{{ $product->id }}/barcode" alt="Barcode"><div>{{ $product->barcodeValue() }}</div><div>Rs. {{ number_format($product->price, 2) }}</div><p><button onclick="window.print()">Print</button></p></body></html>
