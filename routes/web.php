<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AccueilController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\RechercheController;
use App\Http\Controllers\PanierController;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\HistoriqueCommandeController;

// BOUTIQUE PUBLIQUE
Route::get('/', [AccueilController::class, 'index'])
    ->name('accueil');

Route::get('/categories', [CategorieController::class, 'index'])
    ->name('categories.index');

Route::get('/categories/{categorie}', [CategorieController::class, 'show'])
    ->name('categories.show');

Route::get('/produits', [ProduitController::class, 'index'])
    ->name('produits.index');

Route::get('/produits/{produit}', [ProduitController::class, 'show'])
    ->name('produits.show');

Route::get('/recherche', [RechercheController::class, 'index'])
    ->name('recherche');

// ESPACE CLIENT : UTILISATEUR CONNECTÉ
Route::middleware('auth')->group(function () {

    Route::get('/panier', [PanierController::class, 'index'])
        ->name('panier.index');

    Route::get('/commandes', [CommandeController::class, 'index'])
        ->name('commandes.index');

    Route::get('/commandes/{commande}', [CommandeController::class, 'show'])
        ->name('commandes.show');

    Route::get(
        '/commandes/{commande}/historique',
        [HistoriqueCommandeController::class, 'index']
    )->name('commandes.historique');

});

// AUTHENTIFICATION BREEZE
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    Route::post('/panier/ajouter/{produit}', [PanierController::class, 'ajouter'])
    ->name('panier.ajouter');

    Route::patch('/panier/{ligne}', [PanierController::class, 'modifier'])
    ->name('panier.modifier');

    Route::delete('/panier/{ligne}', [PanierController::class, 'supprimer'])
    ->name('panier.supprimer');

});

require __DIR__.'/auth.php';
