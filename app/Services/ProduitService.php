<?php

namespace App\Services;

use App\Models\Produit;
use App\DTOs\Produit\CreateProduitDTO;

class ProduitService
{
    public function getAll()
    {
        return Produit::all();
    }
    public function getById(int $id): Produit
    { return Produit::findOrFail($id); }                       //findOrFail finds the product by id, or raises an error if it doesn't exist. Laravel turns that error into a 404

    public function create(CreateProduitDTO $dto): Produit
{
    return Produit::create($dto->toArray());
}
}

