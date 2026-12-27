<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryTest extends TestCase
{
    use RefreshDatabase;

    private function signIn(string $role = 'admin'): void
    {
        $user = new User(['name' => 'Tester', 'email' => "$role@example.com", 'password' => 'test-only-pass']);
        $user->role = $role;
        $user->save();
        $this->actingAs($user);
    }

    private function product(array $values = []): Product
    {
        return Product::create($values + [
            'sku' => 'SKU-1', 'name' => 'Cement', 'price' => '100.00', 'reorder_level' => 5,
            'category_id' => Category::firstOrCreate(['name' => 'Building'])->id,
            'supplier_id' => Supplier::firstOrCreate(['name' => 'Supplier'])->id,
        ]);
    }

    public function test_guest_is_sent_to_login(): void
    {
        $this->get('/products')->assertRedirect('/login');
    }

    public function test_purchases_and_sales_change_stock_and_history(): void
    {
        $this->signIn('staff');
        $url = "/products/{$this->product()->id}/movements";
        $this->post($url, ['type' => 'purchase', 'quantity' => 10, 'unit_price' => '80'])->assertSessionHasNoErrors();
        $this->post($url, ['type' => 'sale', 'quantity' => 4, 'unit_price' => '100'])->assertSessionHasNoErrors();
        $this->assertSame(6, Product::first()->stock);
        $this->post($url, ['type' => 'sale', 'quantity' => 7, 'unit_price' => '100'])->assertSessionHasErrors('quantity');
        $this->post($url, ['type' => 'sale', 'quantity' => -5, 'unit_price' => '100'])->assertSessionHasErrors('quantity');
        $this->assertSame(6, Product::first()->stock);
        $this->assertSame([10, 6], Product::first()->movements()->pluck('stock_after')->all());
    }

    public function test_only_admin_adjusts_stock_and_a_reason_is_needed(): void
    {
        $url = "/products/{$this->product()->id}/movements";
        $this->signIn('staff');
        $this->post($url, ['type' => 'adjustment', 'quantity' => 3, 'unit_price' => '0', 'note' => 'Count'])->assertForbidden();
        $this->signIn('admin');
        $this->post($url, ['type' => 'adjustment', 'quantity' => 3, 'unit_price' => '0'])->assertSessionHasErrors('note');
        $this->post($url, ['type' => 'adjustment', 'quantity' => 3, 'unit_price' => '0', 'note' => 'Count'])->assertSessionHasNoErrors();
        $this->post($url, ['type' => 'adjustment', 'quantity' => -1, 'unit_price' => '0', 'note' => 'Broken'])->assertSessionHasNoErrors();
        $this->assertSame(2, Product::first()->stock);
    }

    public function test_products_can_be_added_edited_and_deleted(): void
    {
        $this->signIn();
        $old = $this->product();
        $values = $old->only(['category_id', 'supplier_id']) + ['sku' => 'SKU-2', 'name' => 'Paint', 'price' => '9.50', 'reorder_level' => 1];
        $this->post('/products', ['sku' => 'SKU-1'] + $values)->assertSessionHasErrors('sku');
        $this->post('/products', $values)->assertSessionHasNoErrors();
        $new = Product::where('sku', 'SKU-2')->first();
        $this->put("/products/$new->id", ['name' => 'Blue paint'] + $values)->assertSessionHasNoErrors();
        $this->assertSame('Blue paint', $new->fresh()->name);
        $this->delete("/products/$new->id")->assertRedirect('/products');
        $this->assertModelMissing($new);
    }

    public function test_staff_cannot_reach_admin_screens(): void
    {
        $this->signIn('staff');
        $this->product();
        $this->post('/products', [])->assertForbidden();
        $this->get('/lists/suppliers')->assertForbidden();
        $this->get('/report')->assertForbidden();
    }

    public function test_lists_can_be_edited_but_not_deleted_while_in_use(): void
    {
        $this->signIn();
        $supplier = $this->product()->supplier;
        $this->get('/lists/suppliers')->assertOk()->assertSee('Supplier');
        $this->put("/lists/suppliers/$supplier->id", ['name' => 'Renamed', 'email' => 'shop@example.com'])->assertSessionHasNoErrors();
        $this->assertSame('Renamed', $supplier->fresh()->name);
        $this->delete("/lists/suppliers/$supplier->id")->assertSessionHasErrors();
        $this->post('/lists/categories', ['name' => 'Unused'])->assertSessionHasNoErrors();
        $this->delete('/lists/categories/'.Category::where('name', 'Unused')->first()->id)->assertSessionHasNoErrors();
        $this->assertDatabaseMissing('categories', ['name' => 'Unused']);
    }

    public function test_barcode_search_and_pages(): void
    {
        $this->signIn();
        $product = $this->product(['barcode' => '4791234567890']);
        $this->get('/')->assertOk()->assertSee('Cement');
        $this->get('/products?low=1')->assertOk()->assertSee('Cement');
        $this->get('/products?q=4791234567890')->assertRedirect("/products/$product->id");
        $this->get("/products/$product->id")->assertOk()->assertSee('4791234567890');
        $this->get("/products/$product->id/label")->assertOk();
        $this->get("/products/$product->id/barcode")->assertOk()->assertHeader('Content-Type', 'image/svg+xml')->assertSee('<svg', false);
    }

    public function test_reports_export(): void
    {
        $this->signIn();
        $product = $this->product();
        $this->post("/products/$product->id/movements", ['type' => 'purchase', 'quantity' => 10, 'unit_price' => '80']);
        $this->get('/report?type=purchase')->assertOk()->assertSee('800.00');
        $this->assertStringContainsString('Cement', $this->get('/report/stock/csv')->assertOk()->streamedContent());
        $this->assertStringNotContainsString('Cement', $this->get('/report/movements/csv?type=sale')->assertOk()->streamedContent());
        $this->assertStringStartsWith('%PDF', $this->get('/report/movements/pdf')->assertOk()->getContent());
        $this->get('/report/stock/xlsx')->assertOk();
    }
}
