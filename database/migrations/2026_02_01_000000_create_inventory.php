<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->string('name', 100)->unique();
            $t->timestamps();
        });
        Schema::create('suppliers', function (Blueprint $t) {
            $t->id();
            $t->string('name', 100)->unique();
            $t->string('phone', 30)->nullable();
            $t->string('email')->nullable();
            $t->timestamps();
        });
        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->string('sku', 40)->unique();
            $t->string('barcode', 40)->nullable()->unique();
            $t->string('name')->index();
            $t->foreignId('category_id')->constrained()->restrictOnDelete();
            $t->foreignId('supplier_id')->constrained()->restrictOnDelete();
            $t->decimal('price', 12, 2);
            $t->unsignedInteger('reorder_level');
            $t->unsignedInteger('stock')->default(0);
            $t->timestamps();
        });
        Schema::create('movements', function (Blueprint $t) {
            $t->id();
            $t->foreignId('product_id')->constrained()->restrictOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('type', 12);
            $t->integer('quantity');
            $t->decimal('unit_price', 12, 2);
            $t->unsignedInteger('stock_after');
            $t->string('note')->nullable();
            $t->timestamps();
            $t->index(['type', 'created_at']);
        });
    }

    public function down(): void
    {
        foreach (['movements', 'products', 'suppliers', 'categories'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
