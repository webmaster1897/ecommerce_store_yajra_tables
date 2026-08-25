<?php

namespace App\Repositories\Contracts;
use Illuminate\Database\Eloquent\Builder; 
interface ProductRepositoryInterface
{
    public function getAllProducts();
    public function createProduct(array $data);
        public function getProductsQuery(): Builder;
    public function updateProduct(int $id, array $data);
    public function deleteProduct(int $id);

}
