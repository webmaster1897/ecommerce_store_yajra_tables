<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\WPIC\Category;
use App\Models\WPIC\Inventory;
use App\Models\WPIC\Products;
use App\Models\WPIC\Warehouse;
/**
 * @extends Factory<Inventory>
 */
class InventoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    public function definition(): array
    {
        return [
            //
        ];
    }
    public function createAll(): void
    {
        $now = now();
        Category::firstOrCreate([

            [
                'id' => 1,
                'name' => 'Laptop',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 2,
                'name' => 'Router',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 3,
                'name' => 'Storage',
                'created_at' => $now,
                'updated_at' => $now,
            ],

        ]);

        Warehouse::firstOrCreate([

            [
                'id' => 1,
                'name' => 'Main Warehouse',
                'address' => 'Rawalpindi Pakistan',
                'created_at' => $now,
                'updated_at' => $now,
            ],

            [
                'id' => 2,
                'name' => 'Islamabad Warehouse',
                'address' => 'Islamabad Pakistan',
                'created_at' => $now,
                'updated_at' => $now,
            ],

        ]);



        /*
        |--------------------------------------------------------------------------
        | Products
        |--------------------------------------------------------------------------
        */

        Products::firstOrCreate([

            [
                'id' => 1,
                'sku' => 'LAP-001',
                'name' => 'Dell Laptop',
                'description' => 'Business Laptop',
                'image' => 'products/dell.jpg',
                'costprice' => 80000,
                'sellingprice' => 95000,
                'category_id' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],


            [
                'id' => 2,
                'sku' => 'ROU-001',
                'name' => 'TP Link Router',
                'description' => 'Wireless Router',
                'image' => 'products/router.jpg',
                'costprice' => 3000,
                'sellingprice' => 4500,
                'category_id' => 2,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 3,
                'sku' => 'LAP-003',
                'name' => 'Lenovo ThinkPad E14',
                'description' => 'Professional Laptop',
                'image' => 'products/thinkpad_e14.jpg',
                'costprice' => 82000,
                'sellingprice' => 98000,
                'category_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 4,
                'sku' => 'ROU-001',
                'name' => 'TP-Link Archer C6',
                'description' => 'Dual Band WiFi Router',
                'image' => 'products/archer_c6.jpg',
                'costprice' => 4500,
                'sellingprice' => 6200,
                'category_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 5,
                'sku' => 'ROU-002',
                'name' => 'MikroTik hAP ac²',
                'description' => 'Advanced Wireless Router',
                'image' => 'products/mikrotik_hap_ac2.jpg',
                'costprice' => 8500,
                'sellingprice' => 11000,
                'category_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 6,
                'sku' => 'ROU-003',
                'name' => 'Cisco RV340',
                'description' => 'VPN Gigabit Router',
                'image' => 'products/cisco_rv340.jpg',
                'costprice' => 24000,
                'sellingprice' => 29000,
                'category_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 7,
                'sku' => 'STO-001',
                'name' => 'Samsung 970 EVO Plus 1TB',
                'description' => 'NVMe SSD',
                'image' => 'products/970_evo_plus.jpg',
                'costprice' => 17000,
                'sellingprice' => 20000,
                'category_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 8,
                'sku' => 'STO-002',
                'name' => 'Seagate Barracuda 2TB',
                'description' => 'Internal HDD',
                'image' => 'products/seagate_2tb.jpg',
                'costprice' => 9500,
                'sellingprice' => 12000,
                'category_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 9,
                'sku' => 'STO-003',
                'name' => 'Western Digital Blue 1TB',
                'description' => 'SATA SSD',
                'image' => 'products/wd_blue_1tb.jpg',
                'costprice' => 12000,
                'sellingprice' => 14500,
                'category_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 10,
                'sku' => 'STO-004',
                'name' => 'Kingston NV2 500GB',
                'description' => 'PCIe NVMe SSD',
                'image' => 'products/kingston_nv2.jpg',
                'costprice' => 8500,
                'sellingprice' => 10500,
                'category_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);



        /*
        |--------------------------------------------------------------------------
        | Inventory
        |--------------------------------------------------------------------------
        */

        Inventory::firstOrCreate([

            [
                'product_id' => 1,
                'warehouse_id' => 1,
                'quantity' => 50,
                'created_at' => $now,
                'updated_at' => $now,
            ],

            [
                'product_id' => 2,
                'warehouse_id' => 2,
                'quantity' => 100,
                'created_at' => $now,
                'updated_at' => $now,
            ],

        ]);



    }



}
