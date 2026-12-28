<?php

namespace App\Http\Controllers;

use App\Models\Panier;
use App\Models\LignePanier;
use App\Models\Produit;
use Illuminate\Http\Request;

class PanierController extends Controller
{
    /**
     * Afficher le panier du client connecté.
     */
    public function index()
    {
        $panier = auth()->user()->panier()
            ->with('lignes.produit')
            ->first();

        $lignes = $panier ? $panier->lignes : collect();

        $total = $lignes->sum(function ($ligne) {
            return $ligne->quantite * $ligne->produit->prix;
        });

        return view('client.panier.index', compact('panier', 'lignes', 'total'));
    }

    /**
     * Ajouter un produit au panier.
     */
    public function ajouter(Request $request, Produit $produit)
    {
        if (!$produit->est_actif) {
            return back()->with('erreur', 'Ce produit n’est plus disponible.');
        }

        $donnees = $request->validate([
            'quantite' => ['required', 'integer', 'min:1'],
            'personnalisations' => ['nullable', 'array'],
        ]);

        $quantite = $donnees['quantite'];

        if ($quantite > $produit->quantite_stock) {
            return back()->with('erreur', 'La quantité demandée dépasse le stock disponible.');
        }

        $panier = auth()->user()->panier()->firstOrCreate([]);

        LignePanier::create([
            'panier_id' => $panier->id,
            'produit_id' => $produit->id,
            'quantite' => $quantite,
            'donnees_personnalisée' => $donnees['personnalisations'] ?? null,
        ]);

        return redirect()->route('panier.index')
            ->with('succes', 'Le produit a été ajouté à votre panier.');
    }

    /**
     * Modifier la quantité d'un article.
     */
    public function modifier(Request $request, LignePanier $ligne)
    {
        $donnees = $request->validate([
            'quantite' => ['required', 'integer', 'min:1'],
        ]);

        // Vérifier que la ligne appartient au client connecté.
        abort_unless(
            $ligne->panier->user_id === auth()->id(),
            404
        );

        $produit = $ligne->produit;

        if ($donnees['quantite'] > $produit->quantite_stock) {
            return back()->with('erreur', 'La quantité demandée dépasse le stock disponible.');
        }

        $ligne->update([
            'quantite' => $donnees['quantite'],
        ]);

        return back()->with('succes', 'La quantité a été mise à jour.');
    }

    /**
     * Supprimer un article du panier.
     */
    public function supprimer(LignePanier $ligne)
    {
        // Vérifier que la ligne appartient au client connecté.
        abort_unless(
            $ligne->panier->user_id === auth()->id(),
            404
        );

        $ligne->delete();

        return back()->with('succes', 'Le produit a été retiré du panier.');
    }
}