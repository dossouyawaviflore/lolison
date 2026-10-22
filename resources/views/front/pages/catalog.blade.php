@extends('front.layouts.app')

@section('title', isset($category) ? $category->name : (isset($query) ? 'Recherche : ' . $query : 'Boutique'))

@section('content')
<section class="py-10">
    <div class="max-w-7xl mx-auto px-4">
        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-8">
            <a href="{{ route('home') }}" class="hover:text-gold transition-colors">Accueil</a>
            <i class="fas fa-chevron-right text-xs"></i>
            @if(isset($category))
                <a href="{{ route('catalog') }}" class="hover:text-gold transition-colors">Boutique</a>
                <i class="fas fa-chevron-right text-xs"></i>
                <span class="text-gray-800 font-medium">{{ $category->name }}</span>
            @elseif(isset($query))
                <span class="text-gray-800 font-medium">Recherche : "{{ $query }}"</span>
            @else
                <span class="text-gray-800 font-medium">Boutique</span>
            @endif
        </div>

        <div class="flex flex-col lg:flex-row gap-8">
            {{-- Sidebar Filters --}}
            <div class="lg:w-64 flex-shrink-0">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 sticky top-24">
                    <h3 class="font-heading font-semibold text-primary mb-4">Catégories</h3>
                    <div class="space-y-2">
                        <a href="{{ route('catalog') }}" class="block text-sm {{ !isset($category) ? 'text-gold font-medium' : 'text-gray-600 hover:text-gold' }} transition-colors">
                            Toutes les catégories
                        </a>
                        @foreach($categories as $cat)
                            <a href="{{ route('category.products', $cat) }}" class="block text-sm {{ isset($category) && $category->id === $cat->id ? 'text-gold font-medium' : 'text-gray-600 hover:text-gold' }} transition-colors">
                                {{ $cat->name }}
                                <span class="text-gray-400">({{ $cat->products()->count() }})</span>
                            </a>
                        @endforeach
                    </div>

                    <hr class="my-4 border-gray-100">

                    <h3 class="font-heading font-semibold text-primary mb-4">Recherche</h3>
                    <form action="{{ route('search') }}" method="GET">
                        <div class="relative">
                            <input type="text" name="q" value="{{ $query ?? '' }}" placeholder="Rechercher..." class="w-full rounded-lg border-gray-300 pl-10 pr-4 py-2 text-sm focus:border-gold focus:ring-gold">
                            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Products Grid --}}
            <div class="flex-1">
                @if(isset($query))
                    <p class="text-gray-600 mb-4">{{ $products->total() }} résultat(s) pour "{{ $query }}"</p>
                @endif

                @if($products->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($products as $product)
                            <x-product-card :product="$product" />
                        @endforeach
                    </div>
                    <div class="mt-8">
                        {{ $products->withQueryString()->links() }}
                    </div>
                @else
                    <div class="text-center py-16">
                        <i class="fas fa-box-open text-5xl text-gray-300 mb-4"></i>
                        <h3 class="font-heading text-xl font-semibold text-gray-700 mb-2">Aucun produit trouvé</h3>
                        <p class="text-gray-500">Essayez de modifier vos critères de recherche.</p>
                        <a href="{{ route('catalog') }}" class="inline-flex items-center mt-4 px-6 py-3 bg-gold text-primary font-semibold rounded-lg hover:bg-gold-hover transition-all text-sm">
                            Voir tous les produits
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
