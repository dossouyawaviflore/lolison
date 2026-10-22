@extends('front.layouts.app')

@section('title', 'Panier')

@section('content')
<section class="py-10">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-8">
            <a href="{{ route('home') }}" class="hover:text-gold transition-colors">Accueil</a>
            <i class="fas fa-chevron-right text-xs"></i>
            <span class="text-gray-800 font-medium">Panier</span>
        </div>

        <h1 class="font-heading text-3xl font-bold text-primary mb-8">Mon panier</h1>

        @if($cartItems->count() > 0)
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-4">
                    @foreach($cartItems as $item)
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 flex items-center gap-4" id="cart-item-{{ $item['id'] }}">
                            <div class="w-20 h-20 rounded-xl overflow-hidden bg-gray-50 flex-shrink-0 product-image-frame">
                                @if($item['image'])
                                    <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center">
                                        <i class="fas fa-box text-gray-300"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <a href="{{ route('product.show', $item['slug']) }}" class="font-medium text-gray-800 hover:text-gold transition-colors">{{ $item['name'] }}</a>
                                <p class="text-sm text-gray-500 mt-1">{{ number_format($item['price'], 0, ',', ' ') }} FCFA</p>
                            </div>
                            <div class="flex items-center border border-gray-300 rounded-lg">
                                <button onclick="updateCartItem({{ $item['id'] }}, -1)" class="px-3 py-2 text-gray-600 hover:text-primary transition-colors text-sm">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <span class="px-3 py-2 text-sm font-medium border-x border-gray-300 min-w-[40px] text-center" id="qty-{{ $item['id'] }}">{{ $item['quantity'] }}</span>
                                <button onclick="updateCartItem({{ $item['id'] }}, 1)" class="px-3 py-2 text-gray-600 hover:text-primary transition-colors text-sm">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                            <div class="text-right">
                                <p class="font-heading font-bold text-primary" id="total-{{ $item['id'] }}">{{ number_format($item['total'], 0, ',', ' ') }} FCFA</p>
                                <button onclick="removeCartItem({{ $item['id'] }})" class="text-xs text-red-500 hover:text-red-700 mt-1 transition-colors">
                                    <i class="fas fa-trash mr-1"></i>Retirer
                                </button>
                            </div>
                        </div>
                    @endforeach
                    <div class="text-right">
                        <a href="{{ route('cart.clear') }}" class="text-sm text-red-500 hover:text-red-700 transition-colors" onclick="event.preventDefault(); Swal.fire({title:'Confirmation',text:'Vider le panier ?',icon:'warning',showCancelButton:true,confirmButtonColor:'#C9A227',cancelButtonColor:'#6B7280',confirmButtonText:'Oui, vider',cancelButtonText:'Annuler'}).then(r=>r.isConfirmed&&(window.location.href='{{ route('cart.clear') }}'));">
                            <i class="fas fa-trash mr-1"></i>Vider le panier
                        </a>
                    </div>
                </div>

                <div>
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 sticky top-24">
                        <h3 class="font-heading text-lg font-semibold text-primary mb-4">Résumé</h3>
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Sous-total</span>
                                <span class="font-medium" id="cartSubtotal">{{ number_format($subtotal, 0, ',', ' ') }} FCFA</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Livraison</span>
                                <span class="font-medium">Calculée à la confirmation</span>
                            </div>
                            <hr class="border-gray-100">
                            <div class="flex justify-between text-base">
                                <span class="font-semibold text-gray-800">Total</span>
                                <span class="font-heading font-bold text-primary" id="cartTotal">{{ number_format($subtotal, 0, ',', ' ') }} FCFA</span>
                            </div>
                        </div>
                        <a href="{{ route('checkout.index') }}" class="block w-full text-center mt-6 px-6 py-3 bg-gold text-primary font-semibold rounded-lg hover:bg-gold-hover transition-all text-sm">
                            <i class="fas fa-arrow-right mr-2"></i>Commander
                        </a>
                        <a href="{{ route('catalog') }}" class="block w-full text-center mt-3 px-6 py-3 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-all text-sm">
                            Continuer mes achats
                        </a>
                    </div>
                </div>
            </div>
        @else
            <div class="text-center py-16">
                <i class="fas fa-shopping-bag text-5xl text-gray-300 mb-4"></i>
                <h3 class="font-heading text-xl font-semibold text-gray-700 mb-2">Votre panier est vide</h3>
                <p class="text-gray-500 mb-6">Découvrez nos produits et ajoutez-les à votre panier.</p>
                <a href="{{ route('catalog') }}" class="inline-flex items-center px-6 py-3 bg-gold text-primary font-semibold rounded-lg hover:bg-gold-hover transition-all text-sm">
                    <i class="fas fa-arrow-right mr-2"></i>Voir la boutique
                </a>
            </div>
        @endif
    </div>
</section>

@push('scripts')
<script>
    function updateCartItem(productId, change) {
        const qtyEl = document.getElementById('qty-' + productId);
        const currentQty = parseInt(qtyEl.textContent);
        const newQty = currentQty + change;
        if (newQty < 1) return;

        fetch(window.cartUpdateUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': window.csrfToken,
            },
            body: JSON.stringify({ product_id: productId, quantity: newQty }),
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                qtyEl.textContent = newQty;
                document.getElementById('cartCount').textContent = data.cart_count;
                document.getElementById('cartSubtotal').textContent = data.subtotal + ' FCFA';
                document.getElementById('cartTotal').textContent = data.subtotal + ' FCFA';
                location.reload();
            }
        });
    }

    function removeCartItem(productId) {
        fetch(window.cartRemoveUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': window.csrfToken,
            },
            body: JSON.stringify({ product_id: productId }),
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                document.getElementById('cart-item-' + productId)?.remove();
                document.getElementById('cartCount').textContent = data.cart_count;
                location.reload();
            }
        });
    }
</script>
@endpush
@endsection
