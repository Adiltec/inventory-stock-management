<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Support\StockService;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = SampleUsers::make('admin@example.com', 'Admin', 'admin');
        $staff = SampleUsers::make('staff@example.com', 'Staff', 'staff');

        // sku => [name, category, supplier, price, reorder level, bought, sold]
        $samples = [
            'CEM-001' => ['Cement bag 50 kg', 'Building materials', 'Sample Supplier A', '2450.00', 40, 200, 170],
            'STL-010' => ['Steel bar 10 mm', 'Building materials', 'Sample Supplier A', '1850.00', 50, 300, 120],
            'PNT-004' => ['White emulsion paint 4 L', 'Paint', 'Sample Supplier B', '5200.00', 10, 30, 22],
            'TLS-021' => ['Claw hammer', 'Tools', 'Sample Supplier B', '1450.00', 5, 25, 6],
            'ELC-100' => ['LED bulb 9 W', 'Electrical', 'Sample Supplier B', '650.00', 30, 0, 0],
        ];

        foreach ($samples as $sku => [$name, $category, $supplier, $price, $reorder, $bought, $sold]) {
            $product = Product::firstOrCreate(['sku' => $sku], [
                'name' => $name, 'price' => $price, 'reorder_level' => $reorder,
                'category_id' => Category::firstOrCreate(['name' => $category])->id,
                'supplier_id' => Supplier::firstOrCreate(['name' => $supplier])->id,
            ]);
            if ($bought && ! $product->movements()->exists()) {
                StockService::move($product, 'purchase', $bought, number_format($price * 0.8, 2, '.', ''), $admin);
                StockService::move($product, 'sale', $sold, $price, $staff);
            }
        }
    }
}
