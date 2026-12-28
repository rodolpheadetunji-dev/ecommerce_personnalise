<?php

namespace App\Http\Controllers;

use App\Models\Produit;

class ProduitController extends Controller
{
    /**
     * Afficher les détails d'un produit.
     */
    public function show(Produit $produit)
    {
        // Charger la catégorie associée au produit
        $produit->load('categorie');

        // Ne pas afficher les produits inactifs
        if (
            !$produit->est_actif ||
            !$produit->categorie ||
            !$produit->categorie->est_actif
        ) {
            abort(404);
        }

        return view('boutique.produits.show', compact('produit'));
    }
}
