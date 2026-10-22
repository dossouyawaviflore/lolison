@extends('front.layouts.app')

@section('title', 'Accueil')

@section('content')
{{-- Hero Section --}}
@if($banners->count() > 0)
    <section class="relative overflow-hidden" x-data="{ current: 0 }">
        <div class="relative h-[500px] md:h-[600px]">
            @foreach($banners as $index => $banner)
                <div x-show="current === {{ $index }}" x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" class="absolute inset-0">
                    <img src="{{ asset('storage/' . $banner->image) }}" alt="{{ $banner->title }}" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-r from-primary/80 via-primary/60 to-transparent"></div>
                    <div class="absolute inset-0 flex items-center">
                        <div class="max-w-7xl mx-auto px-4 w-full">
                            <div class="max-w-2xl">
                                @if($banner->subtitle)
                                    <p class="text-gold font-medium text-sm md:text-base uppercase tracking-wider mb-2">{{ $banner->subtitle }}</p>
                                @endif
                                <h1 class="font-heading text-3xl md:text-5xl lg:text-6xl font-bold text-white mb-4">{{ $banner->title }}</h1>
                                @if($banner->description)
                                    <p class="text-gray-200 text-base md:text-lg mb-6">{{ $banner->description }}</p>
                                @endif
                                @if($banner->button_text && $banner->button_link)
                                    <a href="{{ $banner->button_link }}" class="inline-flex items-center px-6 py-3 bg-gold text-primary font-semibold rounded-lg hover:bg-gold-hover transition-all text-sm">
                                        {{ $banner->button_text }}
                                        <i class="fas fa-arrow-right ml-2"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        @if($banners->count() > 1)
            <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex gap-2">
                @foreach($banners as $index => $banner)
                    <button @click="current = {{ $index }}" class="w-3 h-3 rounded-full transition-all" :class="current === {{ $index }} ? 'bg-gold w-8' : 'bg-white/50 hover:bg-white/80'"></button>
                @endforeach
            </div>
            <div class="absolute top-1/2 -translate-y-1/2 left-4">
                <button @click="current = current > 0 ? current - 1 : {{ $banners->count() - 1 }}" class="w-10 h-10 rounded-full bg-white/20 backdrop-blur flex items-center justify-center text-white hover:bg-white/40 transition-all">
                    <i class="fas fa-chevron-left"></i>
                </button>
            </div>
            <div class="absolute top-1/2 -translate-y-1/2 right-4">
                <button @click="current = current < {{ $banners->count() - 1 }} ? current + 1 : 0" class="w-10 h-10 rounded-full bg-white/20 backdrop-blur flex items-center justify-center text-white hover:bg-white/40 transition-all">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
            <script>
                setInterval(() => {
                    if (document.querySelector('[x-data]')) {
                        const next = (window._heroCurrent || 0) < {{ $banners->count() - 1 }} ? (window._heroCurrent || 0) + 1 : 0;
                        window._heroCurrent = next;
                        document.querySelector('[x-data]').__x.$data.current = next;
                    }
                }, 5000);
            </script>
        @endif
    </section>
@endif

{{-- Categories Section --}}
@if($categories->count() > 0)
    <section id="categories" class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-12">
                <p class="text-gold font-medium text-sm uppercase tracking-wider mb-2">Catégories</p>
                <h2 class="font-heading text-3xl md:text-4xl font-bold text-primary">Nos catégories</h2>
                <p class="text-gray-500 mt-2">Découvrez nos différentes gammes de produits</p>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach($categories as $category)
                    <a href="{{ route('category.products', $category) }}" class="group relative bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300 border border-gray-100">
                        <div class="aspect-square relative overflow-hidden">
                            @if($category->image)
                                <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @else
                                <div class="w-full h-full bg-gray-100 flex items-center justify-center">
                                    <i class="fas fa-tags text-4xl text-gray-300"></i>
                                </div>
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-primary/60 to-transparent"></div>
                        </div>
                        <div class="absolute bottom-0 left-0 right-0 p-4">
                            <h3 class="font-heading text-lg font-semibold text-white">{{ $category->name }}</h3>
                            <p class="text-sm text-gray-200">{{ $category->products()->count() }} produit(s)</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endif

{{-- Featured Products --}}
@if($featuredProducts->count() > 0)
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center justify-between mb-10">
                <div>
                    <p class="text-gold font-medium text-sm uppercase tracking-wider mb-2">Sélection</p>
                    <h2 class="font-heading text-3xl md:text-4xl font-bold text-primary">Produits en vedette</h2>
                </div>
                <a href="{{ route('catalog') }}" class="hidden md:inline-flex items-center text-sm font-medium text-gold hover:text-gold-hover transition-colors">
                    Voir tout <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($featuredProducts as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
            <div class="text-center mt-8 md:hidden">
                <a href="{{ route('catalog') }}" class="inline-flex items-center px-6 py-3 bg-gold text-primary font-semibold rounded-lg hover:bg-gold-hover transition-all text-sm">
                    Voir tout <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </section>
@endif

{{-- Promotions --}}
@if($promotions->count() > 0)
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center justify-between mb-10">
                <div>
                    <p class="text-gold font-medium text-sm uppercase tracking-wider mb-2">Promotions</p>
                    <h2 class="font-heading text-3xl md:text-4xl font-bold text-primary">Bonnes affaires</h2>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($promotions as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </div>
    </section>
@endif

{{-- Latest Products --}}
@if($latestProducts->count() > 0)
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center justify-between mb-10">
                <div>
                    <p class="text-gold font-medium text-sm uppercase tracking-wider mb-2">Nouveautés</p>
                    <h2 class="font-heading text-3xl md:text-4xl font-bold text-primary">Derniers arrivages</h2>
                </div>
                <a href="{{ route('catalog') }}" class="hidden md:inline-flex items-center text-sm font-medium text-gold hover:text-gold-hover transition-colors">
                    Voir tout <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($latestProducts as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
            <div class="text-center mt-8 md:hidden">
                <a href="{{ route('catalog') }}" class="inline-flex items-center px-6 py-3 bg-gold text-primary font-semibold rounded-lg hover:bg-gold-hover transition-all text-sm">
                    Voir tout <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </section>
@endif

{{-- Features Strip --}}
<section class="py-12 bg-primary">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
            <div>
                <div class="w-12 h-12 rounded-full bg-gold/20 flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-truck text-gold text-xl"></i>
                </div>
                <h4 class="font-heading text-lg font-semibold text-white mb-1">Livraison rapide</h4>
                <p class="text-gray-400 text-sm">Livraison dans tout le Togo</p>
            </div>
            <div>
                <div class="w-12 h-12 rounded-full bg-gold/20 flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-shield-alt text-gold text-xl"></i>
                </div>
                <h4 class="font-heading text-lg font-semibold text-white mb-1">Produits authentiques</h4>
                <p class="text-gray-400 text-sm">100% originaux et certifiés</p>
            </div>
            <div>
                <div class="w-12 h-12 rounded-full bg-gold/20 flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-headset text-gold text-xl"></i>
                </div>
                <h4 class="font-heading text-lg font-semibold text-white mb-1">Support client</h4>
                <p class="text-gray-400 text-sm">Service client réactif</p>
            </div>
        </div>
    </div>
</section>
@endsection
