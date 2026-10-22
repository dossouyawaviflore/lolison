@extends('front.layouts.app')

@section('title', $product->name)
@section('meta_description', $product->short_description)

@section('content')
<section class="py-10">
    <div class="max-w-7xl mx-auto px-4">
        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-8">
            <a href="{{ route('home') }}" class="hover:text-gold transition-colors">Accueil</a>
            <i class="fas fa-chevron-right text-xs"></i>
            <a href="{{ route('catalog') }}" class="hover:text-gold transition-colors">Boutique</a>
            @if($product->category)
                <i class="fas fa-chevron-right text-xs"></i>
                <a href="{{ route('category.products', $product->category) }}" class="hover:text-gold transition-colors">{{ $product->category->name }}</a>
            @endif
            <i class="fas fa-chevron-right text-xs"></i>
            <span class="text-gray-800 font-medium">{{ $product->name }}</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
            {{-- Gallery --}}
            <div x-data="{ activeImage: 0 }">
                <div class="aspect-square rounded-2xl overflow-hidden bg-gray-50 mb-4 product-image-frame rounded-2xl">
                    @if($product->images->count() > 0)
                        <img :src="'{{ asset('storage/') }}' + '/' + $el.querySelectorAll('[data-img]')[activeImage]?.dataset.img" x-init="$el.querySelectorAll('[data-img]')[0]?.dataset.img && ($el.src = '{{ asset('storage/') }}/' + $el.querySelectorAll('[data-img]')[0].dataset.img)" src="{{ asset('storage/' . $product->images->first()->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center">
                            <i class="fas fa-box text-6xl text-gray-300"></i>
                        </div>
                    @endif
                </div>
                @if($product->images->count() > 1)
                    <div class="flex gap-3 overflow-x-auto pb-2">
                        @foreach($product->images as $index => $image)
                            <button @click="activeImage = {{ $index }}" class="w-20 h-20 rounded-xl overflow-hidden flex-shrink-0 border-2 transition-all duration-200" :class="activeImage === {{ $index }} ? 'border-gold shadow-md' : 'border-gray-200 shadow-sm hover:border-gray-300'">
                                <img data-img="{{ $image->image }}" src="{{ asset('storage/' . $image->image) }}" alt="" class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Product Info --}}
            <div>
                @if($product->brand)
                    <p class="text-sm text-gray-500 mb-1">{{ $product->brand }}</p>
                @endif
                <h1 class="font-heading text-3xl font-bold text-primary mb-4">{{ $product->name }}</h1>

                <div class="flex items-center gap-3 mb-6">
                    @if($product->is_on_sale)
                        <span class="font-heading text-3xl font-bold text-primary">{{ number_format($product->current_price, 0, ',', ' ') }} FCFA</span>
                        <span class="text-xl text-gray-400 line-through">{{ number_format($product->price, 0, ',', ' ') }} FCFA</span>
                        <span class="px-2 py-1 bg-red-100 text-red-600 text-xs font-bold rounded">-{{ number_format((1 - $product->sale_price / $product->price) * 100, 0) }}%</span>
                    @else
                        <span class="font-heading text-3xl font-bold text-primary">{{ number_format($product->price, 0, ',', ' ') }} FCFA</span>
                    @endif
                </div>

                @if($product->short_description)
                    <p class="text-gray-600 mb-6">{{ $product->short_description }}</p>
                @endif

                {{-- Stock info --}}
                <div class="mb-6">
                    @if($product->manage_stock)
                        @if($product->stock > 0)
                            <p class="text-sm text-green-600">
                                <i class="fas fa-check-circle mr-1"></i>
                                En stock ({{ $product->stock }} unité(s))
                            </p>
                        @else
                            <p class="text-sm text-red-600">
                                <i class="fas fa-times-circle mr-1"></i>
                                Rupture de stock
                            </p>
                        @endif
                    @else
                        <p class="text-sm text-green-600">
                            <i class="fas fa-check-circle mr-1"></i>
                            En stock
                        </p>
                    @endif
                </div>

                {{-- Add to cart --}}
                @if(!$product->manage_stock || $product->stock > 0)
                    <div class="flex items-center gap-4 mb-8">
                        <div class="flex items-center border border-gray-300 rounded-lg">
                            <button onclick="updateQuantity(-1)" class="px-4 py-3 text-gray-600 hover:text-primary transition-colors">
                                <i class="fas fa-minus text-sm"></i>
                            </button>
                            <input type="number" id="quantity" value="1" min="1" max="99" readonly class="w-16 text-center border-x border-gray-300 py-3 text-sm font-medium bg-transparent">
                            <button onclick="updateQuantity(1)" class="px-4 py-3 text-gray-600 hover:text-primary transition-colors">
                                <i class="fas fa-plus text-sm"></i>
                            </button>
                        </div>
                        <button onclick="addToCart({{ $product->id }}, parseInt(document.getElementById('quantity').value))" class="flex-1 px-8 py-3 bg-gold text-primary font-semibold rounded-lg hover:bg-gold-hover transition-all text-sm">
                            <i class="fas fa-shopping-bag mr-2"></i>Ajouter au panier
                        </button>
                    </div>
                @endif

                {{-- Description --}}
                @if($product->description)
                    <div class="border-t border-gray-100 pt-6">
                        <h3 class="font-heading font-semibold text-primary mb-3">Description</h3>
                        <div class="text-gray-600 text-sm leading-relaxed">
                            {!! nl2br(e($product->description)) !!}
                        </div>
                    </div>
                @endif

                {{-- SKU & Category --}}
                <div class="border-t border-gray-100 pt-4 mt-6 space-y-2 text-sm text-gray-500">
                    <p>SKU: <span class="font-medium text-gray-700">{{ $product->sku }}</span></p>
                    @if($product->category)
                        <p>Catégorie: <a href="{{ route('category.products', $product->category) }}" class="text-gold hover:text-gold-hover">{{ $product->category->name }}</a></p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Related Products --}}
        @if($relatedProducts->count() > 0)
            <section class="mt-16">
                <h2 class="font-heading text-2xl font-bold text-primary mb-8">Produits associés</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($relatedProducts as $related)
                        <x-product-card :product="$related" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</section>

@push('scripts')
<script>
    function updateQuantity(change) {
        const input = document.getElementById('quantity');
        let val = parseInt(input.value) + change;
        if (val < 1) val = 1;
        if (val > 99) val = 99;
        input.value = val;
    }

    function addToCart(productId, quantity) {
        fetch(window.cartAddUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': window.csrfToken,
            },
            body: JSON.stringify({ product_id: productId, quantity: quantity }),
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                document.getElementById('cartCount').textContent = data.cart_count;
                Swal.fire({
                    icon: 'success',
                    title: 'Ajouté au panier',
                    text: data.message,
                    timer: 2000,
                    showConfirmButton: false,
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur',
                    text: data.message,
                });
            }
        })
        .catch(() => {
            Swal.fire({
                icon: 'error',
                title: 'Erreur',
                text: 'Une erreur est survenue.',
            });
        });
    }
</script>
@endpush
@endsection
