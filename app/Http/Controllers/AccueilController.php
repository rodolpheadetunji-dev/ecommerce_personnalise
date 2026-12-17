<?php

namespace App\Http\Controllers;

use App\Models\Produit;

class AccueilController extends Controller
{
    public function index()
    {
        $produits = Produit::with('categorie')
            ->where('est_actif', true)
            ->whereHas('categorie', function ($query) {
                $query->where('est_actif', true);
            })
            ->latest()
            ->take(10)
            ->get();

        $produitsSelection = $produits->take(6);
        $produitsVedettes = $produits->skip(6)->take(4);

        return view('boutique.accueil', compact(
            'produitsSelection',
            'produitsVedettes'
        ));
    }
}
