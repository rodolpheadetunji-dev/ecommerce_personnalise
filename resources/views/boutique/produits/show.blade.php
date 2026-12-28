
@extends('templates.boutique')

@section('titre', $produit->nom . ' - RORO Shop')

@section('contenu')

<!--================= Breadcrumb =================-->
<div class="rts-breadcrumb-area">
    <div class="container">
        <div class="breadcrumb-inner">
            <div class="breadcrumb-content">
                <h2 class="section-title">{{ $produit->nom }}</h2>
                <div class="nav-link">
                    <a href="{{ route('accueil') }}">Accueil</a>
                    <span>/</span>
                    <a href="{{ route('categories.index') }}">Catégories</a>
                    <span>/</span>
                    <span>{{ $produit->nom }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!--================= Product Details =================-->
<div class="rts-product-details-section section-gap">
    <div class="container">
        <div class="row">

            <!-- Image du produit -->
            <div class="col-lg-6 col-md-6">
                <div class="product-thumb">
                    <div class="product-thumb-image">

                        <img
                            src="{{ $produit->chemin_image
                                ? asset('storage/' . $produit->chemin_image)
                                : asset('assets/images/hand-picked/slider-img8.webp') }}"
                            alt="{{ $produit->nom }}"
                            style="width: 100%; height: auto; object-fit: contain;"
                        >

                    </div>
                </div>
            </div>

            <!-- Informations du produit -->
            <div class="col-lg-6 col-md-6">
                <div class="product-details-content">

                    <div class="product-catagory">
                        {{ $produit->categorie->nom }}
                    </div>

                    <h2 class="product-title">
                        {{ $produit->nom }}
                    </h2>

                    <div class="product-price">
                        <span class="price">
                            {{ number_format($produit->prix, 0, ',', ' ') }} FCFA
                        </span>
                    </div>

                    <div class="product-description">
                        <h5>Description</h5>

                        <p>
                            {{ $produit->description ?: 'Aucune description disponible pour ce produit.' }}
                        </p>
                    </div>

                    <div class="product-stock">
                        @if ($produit->quantite_stock > 0)
                            <span class="text-success">
                                <i class="fas fa-check-circle"></i>
                                En stock : {{ $produit->quantite_stock }} disponible(s)
                            </span>
                        @else
                            <span class="text-danger">
                                <i class="fas fa-times-circle"></i>
                                Rupture de stock
                            </span>
                        @endif
                    </div>

                    <hr>

                    <!-- Options de personnalisation -->
                    @if (!empty($produit->champs_personnalisation))
                        <div class="product-personnalisation">

                            <h4>Personnalisez votre produit</h4>

                            @foreach ($produit->champs_personnalisation as $index => $champ)

                                <div class="mb-3">

                                    <label class="form-label">
                                        {{ ucfirst(str_replace('_', ' ', $champ['nom'] ?? 'Option')) }}

                                        @if (!empty($champ['obligatoire']))
                                            <span class="text-danger">*</span>
                                        @endif
                                    </label>

                                    @if (($champ['type'] ?? 'text') === 'select')

                                        <select class="form-control"
                                                name="personnalisations[{{ $index }}]">

                                            <option value="">Choisir une option</option>

                                            @foreach (($champ['options'] ?? []) as $option)
                                                <option value="{{ $option }}">
                                                    {{ $option }}
                                                </option>
                                            @endforeach

                                        </select>

                                    @elseif (($champ['type'] ?? 'text') === 'textarea')

                                        <textarea
                                            class="form-control"
                                            name="personnalisations[{{ $index }}]"
                                            rows="3"
                                            placeholder="Votre personnalisation"></textarea>

                                    @else

                                        <input
                                            type="text"
                                            class="form-control"
                                            name="personnalisations[{{ $index }}]"
                                            placeholder="Saisissez votre personnalisation">

                                    @endif

                                </div>

                            @endforeach

                        </div>
                    @endif

                    <hr>

                    <!-- Quantité -->
                    <div class="product-quantity mb-4">
                        <label class="form-label">Quantité</label>

                        <input
                            type="number"
                            class="form-control"
                            value="1"
                            min="1"
                            max="{{ $produit->quantite_stock }}"
                            style="max-width: 120px;"
                            @disabled($produit->quantite_stock <= 0)
                        >
                    </div>

                    <!-- Bouton panier : activation à la prochaine phase -->
                    <button type="button"
                            class="rts-btn btn-primary"
                            disabled
                            title="Fonctionnalité en cours d'intégration">

                        <i class="rt-basket-shopping"></i>
                        Ajouter au panier

                    </button>

                    <div class="mt-4">
                        <a href="{{ route('accueil') }}">
                            <i class="fas fa-arrow-left"></i>
                            Retour à la boutique
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection
