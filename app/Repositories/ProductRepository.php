<?php
namespace App\Repositories;
use App\Models\WPIC\Products;
use App\Models\WPIC\Category;
use App\Models\WPIC\Inventory;
use Illuminate\Database\Eloquent\Builder; 
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Support\Facades\DB;
class ProductRepository implements ProductRepositoryInterface
{
    protected Products $product;
    public function __construct(Products $product)
    {
        $this->product = $product;
    }
    public function getAllProducts()
    {
        return $this->product
            ->with([
                'category',
                'inventory.warehouse',
            ])
            ->latest()
            ->get();
    }
    public function getProductsQuery(): Builder
    {
        return $this->product
            ->with(['category', 'inventory.warehouse'])
            ->select('products_wpic.*');
    }


    public function createProduct(array $data)
    {
        return DB::transaction(function () use ($data) {
            $category = Category::findOrFail($data['category_id']);
            $prefix = strtoupper(substr($category->name, 0, 3));
            $lastProduct = $this->product
                ->where('category_id', $category->id)
                ->where('sku', 'like', $prefix . '-%')
                ->orderByDesc('id')
                ->first();

            if ($lastProduct) {
                $lastNumber = (int) substr($lastProduct->sku, -3);
                $nextNumber = $lastNumber + 1;
            } else {
                $nextNumber = 1;
            }
            $sku = $prefix . '-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

            $productData = [
                'sku' => $data['sku'],
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'image' => $data['image'] ?? null,
                'costprice' => $data['cost_price'],
                'sellingprice' => $data['selling_price'],
                'category_id' => $data['category_id'],
            ];


            $product = $this->product->create($productData);
            Inventory::create([
                'product_id' => $product->id,
                'warehouse_id' => $data['warehouse_id'] ?? 1, // Dynamic with fallback
                'quantity' => $data['quantity'] ?? 0,
            ]);
             return $product->load(['category', 'inventory.warehouse']);
        });
    }
    public function updateProduct(int $id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {

            $product = $this->product->findOrFail($id);
            // Keep old SKU by default
            $sku = $product->sku;

            // Check if category has changed
            if ($product->category_id != $data['category_id']) {

                $category = Category::findOrFail($data['category_id']);

                $prefix = strtoupper(substr($category->name, 0, 3));

                $lastProduct = $this->product
                    ->where('category_id', $category->id)
                    ->where('sku', 'like', $prefix . '-%')
                    ->orderByDesc('id')
                    ->first();

                if ($lastProduct) {

                    $lastNumber = (int) substr($lastProduct->sku, -3);

                    $nextNumber = $lastNumber + 1;

                } else {

                    $nextNumber = 1;
                }

                $sku = $prefix . '-' . str_pad(
                    $nextNumber,
                    3,
                    '0',
                    STR_PAD_LEFT
                );
            }
            $product->update([
                // New SKU only when category changes
                'sku' => $sku,
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'image' => $data['image'] ?? $product->image,
                'costprice' => $data['cost_price'],
                'sellingprice' => $data['selling_price'],
                'category_id' => $data['category_id'],
            ]);

            $inventory = Inventory::where(
                'product_id',
                $product->id
            )->first();

            if ($inventory) {

                $inventory->update([
                    'quantity' => $data['quantity'] ?? 0,
                ]);

            } else {

                Inventory::create([
                    'product_id' => $product->id,
                    'warehouse_id' => $data['warehouse_id'] ?? 1,
                    'quantity' => $data['quantity'] ?? 0,
                ]);
            }

            return $product->load([
                'category',
                'inventory.warehouse'
            ]);
        });
    }
    public function deleteProduct(int $id)
    {
        return DB::transaction(function () use ($id) {

            $product = $this->product->findOrFail($id);

            // Delete inventory first
            Inventory::where(
                'product_id',
                $product->id
            )->delete();

            // Delete product
            $product->delete();

            return true;
        });
    }


}


