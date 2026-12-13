<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProduitController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/bonjour', function () {
    return response()->json([
        'message' => 'Bonjour depuis notre API Laravel'
    ]);
});

Route::get('/produits', [ProduitController::class, 'index']);