<?php

namespace Database\Seeders;
use App\Models\Products;
use App\Models\Category;
use App\Models\Type;
use Database\Factories\InventoryFactory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Models\Wpic\Warehouse;
use Illuminate\Database\Seeder;

class WarehouseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        (new InventoryFactory())->createAll();
    }
}
