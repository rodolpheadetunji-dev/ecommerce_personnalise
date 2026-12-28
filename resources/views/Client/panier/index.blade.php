@extends('templates.boutique')

@section('titre', 'Mon panier - RORO Shop')

@section('contenu')

<div class="container py-5">

    <h2 class="mb-4">Mon panier</h2>

    {{-- Messages de confirmation et d'erreur --}}
    @if(session('succes'))
        <div class="alert alert-success">
            {{ session('succes') }}
        </div>
    @endif

    @if(session('erreur'))
        <div class="alert alert-danger">
            {{ session('erreur') }}
        </div>
    @endif

    @if($lignes->isEmpty())

        <div class="text-center py-5">
            <h4>Votre panier est vide.</h4>
            <p>Découvrez nos produits et ajoutez vos articles préférés.</p>

            <a href="{{ route('produits.index') }}" class="btn btn-primary">
                Découvrir les produits
            </a>
        </div>

    @else

        <div class="table-responsive">
            <table class="table align-middle">

                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Prix unitaire</th>
                        <th>Quantité</th>
                        <th>Sous-total</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($lignes as $ligne)

                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">

                                    @if($ligne->produit->chemin_image)
                                        <img
                                            src="{{ asset('storage/' . $ligne->produit->chemin_image) }}"
                                            alt="{{ $ligne->produit->nom }}"
                                            width="75"
                                            height="75"
                                            style="object-fit: cover;"
                                        >
                                    @endif

                                    <div>
                                        <strong>{{ $ligne->produit->nom }}</strong>

                                        @if($ligne->donnees_personnalisée)
                                            <div class="small text-muted mt-1">
                                                @foreach($ligne->donnees_personnalisée as $nom => $valeur)
                                                    <div>
                                                        {{ $nom }} : {{ $valeur }}
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>

                                </div>
                            </td>

                            <td>
                                {{ number_format($ligne->produit->prix, 0, ',', ' ') }} FCFA
                            </td>

                            <td>
                                <form
                                    action="{{ route('panier.modifier', $ligne->id) }}"
                                    method="POST"
                                    class="d-flex gap-2"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <input
                                        type="number"
                                        name="quantite"
                                        value="{{ $ligne->quantite }}"
                                        min="1"
                                        max="{{ $ligne->produit->quantite_stock }}"
                                        class="form-control"
                                        style="width: 80px;"
                                    >

                                    <button type="submit" class="btn btn-sm btn-outline-primary">
                                        Modifier
                                    </button>
                                </form>
                            </td>

                            <td>
                                <strong>
                                    {{ number_format($ligne->quantite * $ligne->produit->prix, 0, ',', ' ') }}
                                    FCFA
                                </strong>
                            </td>

                            <td>
                                <form
                                    action="{{ route('panier.supprimer', $ligne->id) }}"
                                    method="POST"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Retirer ce produit du panier ?')"
                                    >
                                        Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>

                    @endforeach
                </tbody>

            </table>
        </div>

        <div class="text-end mt-4">
            <h4>
                Total :
                {{ number_format($total, 0, ',', ' ') }} FCFA
            </h4>

            <a href="{{ route('produits.index') }}" class="btn btn-outline-secondary mt-3">
                Continuer mes achats
            </a>
        </div>

    @endif

</div>

@endsection