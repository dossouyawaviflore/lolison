@extends('front.layouts.app')

@section('title', isset($category) ? $category->name : (isset($query) && $query !== '' ? 'Recherche : ' . $query : 'Boutique'))

@section('content')
@php
    $isSearch = isset($query) && $query !== '';
    $heading = $category->name ?? ($isSearch ? 'Résultats de recherche' : 'Toute la boutique');
    $currentSort = request('sort', 'latest');
@endphp

<section class="py-8 md:py-12 bg-[#f5f8f5] min-h-screen">
    <div class="container-page">
        {{-- Fil d'ariane --}}
        <nav class="flex flex-wrap items-center gap-2 text-sm text-[#667067] mb-6">
            <a href="{{ route('home') }}" class="link-quiet">Accueil</a>
            <i class="fas fa-chevron-right text-[10px]"></i>
            @if(isset($category))
                <a href="{{ route('catalog') }}" class="link-quiet">Boutique</a>
                <i class="fas fa-chevron-right text-[10px]"></i>
                <span class="text-[#101310] font-semibold">{{ $category->name }}</span>
            @elseif($isSearch)
                <a href="{{ route('catalog') }}" class="link-quiet">Boutique</a>
                <i class="fas fa-chevron-right text-[10px]"></i>
                <span class="text-[#101310] font-semibold">Recherche</span>
            @else
                <span class="text-[#101310] font-semibold">Boutique</span>
            @endif
        </nav>

        {{-- En-tête --}}
        <div class="mb-6">
            <p class="section-eyebrow">Boutique</p>
            <h1 class="section-title mt-2">{{ $heading }}</h1>
            @if($isSearch)
                <p class="text-sm text-[#667067] mt-2">Résultats pour «&nbsp;<span class="font-semibold text-[#101310]">{{ $query }}</span>&nbsp;»</p>
            @endif
        </div>

        {{-- Barre d'outils : recherche + catégories + tri (délimitée) --}}
        <div class="card p-4 md:p-5 mb-8">
            {{-- Recherche simple --}}
            <form action="{{ route('search') }}" method="GET" class="relative">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-[#667067]"></i>
                <input type="text" name="q" value="{{ $query ?? request('q') }}" placeholder="Rechercher un produit, une DCI, un code..."
                       class="w-full rounded-xl border-[#e1e7e2] bg-white pl-11 pr-28 py-3 text-sm text-[#101310] placeholder:text-gray-400 focus:border-[#079b3a] focus:ring-[#079b3a]">
                <button type="submit" class="btn-primary absolute right-1.5 top-1/2 -translate-y-1/2 btn-sm">
                    Rechercher
                </button>
            </form>

            <div class="mt-4 pt-4 border-t border-[#e1e7e2] flex flex-col lg:flex-row lg:items-center gap-4">
                {{-- Pastilles catégories --}}
                <div class="flex-1 min-w-0 flex items-center gap-2 overflow-x-auto pb-1 -mb-1">
                    <a href="{{ route('catalog') }}"
                       class="shrink-0 px-3.5 py-2 rounded-full text-sm font-semibold transition-colors {{ !isset($category) && !$isSearch ? 'bg-[#079b3a] text-white' : 'bg-[#f5f8f5] text-[#667067] hover:bg-[#e8f6eb] hover:text-[#057b2d]' }}">
                        Toutes
                    </a>
                    @foreach($categories as $cat)
                        <a href="{{ route('category.products', $cat) }}"
                           class="shrink-0 px-3.5 py-2 rounded-full text-sm font-semibold transition-colors {{ isset($category) && $category->id === $cat->id ? 'bg-[#079b3a] text-white' : 'bg-[#f5f8f5] text-[#667067] hover:bg-[#e8f6eb] hover:text-[#057b2d]' }}">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </div>

                {{-- Tri compact --}}
                <form method="GET" action="" class="shrink-0 flex items-center gap-2">
                    @if($isSearch)<input type="hidden" name="q" value="{{ $query }}">@endif
                    <label class="text-sm text-[#667067] whitespace-nowrap">Trier par</label>
                    <select name="sort" onchange="this.form.submit()" class="rounded-xl border-[#e1e7e2] bg-white text-sm text-[#101310] py-2 pl-3 pr-8 focus:border-[#079b3a] focus:ring-[#079b3a]">
                        <option value="latest" {{ $currentSort === 'latest' ? 'selected' : '' }}>Nouveautés</option>
                        <option value="price_asc" {{ $currentSort === 'price_asc' ? 'selected' : '' }}>Prix croissant</option>
                        <option value="price_desc" {{ $currentSort === 'price_desc' ? 'selected' : '' }}>Prix décroissant</option>
                        <option value="name" {{ $currentSort === 'name' ? 'selected' : '' }}>Nom (A → Z)</option>
                        <option value="popular" {{ $currentSort === 'popular' ? 'selected' : '' }}>Populaires</option>
                    </select>
                </form>
            </div>
        </div>

        {{-- Barre de résultat --}}
        <div class="flex items-center justify-between mb-4">
            <p class="text-sm text-[#667067]">
                <span class="font-bold text-[#101310]">{{ $products->total() }}</span> produit(s) disponible(s)
            </p>
            @if($isSearch || isset($category))
                <a href="{{ route('catalog') }}" class="text-sm font-semibold text-[#079b3a] hover:underline"><i class="fas fa-xmark mr-1"></i>Réinitialiser</a>
            @endif
        </div>

        {{-- Grille produits (délimitée) --}}
        @if($products->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5 lg:gap-6">
                @foreach($products as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
            <div class="mt-10">{{ $products->withQueryString()->links() }}</div>
        @else
            <div class="card p-10 md:p-16 text-center">
                <div class="w-16 h-16 rounded-full bg-[#f5f8f5] flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-search text-2xl text-[#9bd7aa]"></i>
                </div>
                <h3 class="font-heading text-xl font-semibold text-[#101310] mb-2">Aucun produit trouvé</h3>
                <p class="text-[#667067] mb-6">
                    @if($isSearch)
                        Aucun résultat pour «&nbsp;{{ $query }}&nbsp;». Essayez un autre mot-clé.
                    @else
                        Aucun produit dans cette catégorie pour le moment.
                    @endif
                </p>
                <a href="{{ route('catalog') }}" class="btn-primary"><i class="fas fa-store"></i> Voir tous les produits</a>
            </div>
        @endif
    </div>
</section>
@endsection
