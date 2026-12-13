<?php

use Illuminate\Support\Facades\Route;

/*
| Routes de l'API (préfixe automatique /api).
| Les routes de la ressource Produit sont organisées dans routes/api/produits.php.
*/

Route::get('/bonjour', function () {
    return response()->json([
        'message' => 'Bonjour depuis notre API Laravel',
    ]);
});

require __DIR__.'/api/produits.php';
