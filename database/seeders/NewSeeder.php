<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\wpic\Products;
use Illuminate\Database\Eloquent\Model;
class NewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Products::firstOrCreate([

            [
                'id' => 3,
                'sku' => 'LAP-003',
                'name' => 'Lenovo ThinkPad E14',
                'description' => 'Professional Laptop',
                'image' => 'thinkpad_e14.jpg',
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
                'image' => 'archer_c6.jpg',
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
                'image' => 'mikrotik_hap_ac2.jpg',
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
                'image' => 'cisco_rv340.jpg',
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
                'image' => '970_evo_plus.jpg',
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
                'image' => 'seagate_2tb.jpg',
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
                'image' => 'wd_blue_1tb.jpg',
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
                'image' => 'kingston_nv2.jpg',
                'costprice' => 8500,
                'sellingprice' => 10500,
                'category_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
