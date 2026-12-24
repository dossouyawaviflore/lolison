@extends('front.layouts.app')

@section('title', 'Panier')

@section('content')
<section class="py-8 md:py-12 bg-[#f5f8f5] min-h-screen">
    <div class="container-page">
        <nav class="flex items-center gap-2 text-sm text-[#667067] mb-6">
            <a href="{{ route('home') }}" class="link-quiet">Accueil</a>
            <i class="fas fa-chevron-right text-[10px]"></i>
            <span class="text-[#101310] font-semibold">Panier</span>
        </nav>

        <h1 class="section-title mb-8">Mon panier</h1>

        @if($cartItems->count() > 0)
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8">
                <div class="lg:col-span-2 space-y-4">
                    @foreach($cartItems as $item)
                        <div class="card p-4 flex items-center gap-4" id="cart-item-{{ $item['id'] }}" data-price="{{ $item['price'] }}">
                            <a href="{{ route('product.show', $item['slug']) }}" class="w-20 h-20 md:w-24 md:h-24 rounded-xl overflow-hidden bg-[#f5f8f5] flex-shrink-0">
                                @if($item['image'])
                                    <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center"><i class="fas fa-box text-gray-300"></i></div>
                                @endif
                            </a>
                            <div class="flex-1 min-w-0">
                                <a href="{{ route('product.show', $item['slug']) }}" class="font-semibold text-[#101310] hover:text-[#079b3a] transition-colors line-clamp-2">{{ $item['name'] }}</a>
                                <p class="text-sm text-[#667067] mt-1">{{ number_format($item['price'], 0, ',', ' ') }} FCFA</p>
                                <button onclick="removeCartItem({{ $item['id'] }})" class="text-xs text-red-500 hover:text-red-700 mt-2 inline-flex items-center gap-1">
                                    <i class="fas fa-trash"></i> Retirer
                                </button>
                            </div>
                            <div class="flex flex-col items-end gap-2">
                                <div class="inline-flex items-center border border-[#e1e7e2] rounded-lg bg-white">
                                    <button onclick="updateCartItem({{ $item['id'] }}, -1)" class="w-9 h-9 text-[#667067] hover:text-[#079b3a]" aria-label="Diminuer"><i class="fas fa-minus text-[10px]"></i></button>
                                    <span class="px-3 min-w-[36px] text-center text-sm font-semibold" id="qty-{{ $item['id'] }}">{{ $item['quantity'] }}</span>
                                    <button onclick="updateCartItem({{ $item['id'] }}, 1)" class="w-9 h-9 text-[#667067] hover:text-[#079b3a]" aria-label="Augmenter"><i class="fas fa-plus text-[10px]"></i></button>
                                </div>
                                <p class="font-heading font-bold text-[#101310]" id="total-{{ $item['id'] }}">{{ number_format($item['total'], 0, ',', ' ') }} FCFA</p>
                            </div>
                        </div>
                    @endforeach

                    <div class="flex items-center justify-between pt-2">
                        <a href="{{ route('catalog') }}" class="text-sm font-semibold text-[#079b3a] hover:underline"><i class="fas fa-arrow-left mr-1"></i>Continuer mes achats</a>
                        <a href="{{ route('cart.clear') }}" class="text-sm text-red-500 hover:text-red-700" onclick="event.preventDefault(); Swal.fire({title:'Vider le panier ?',text:'Tous les articles seront retirés.',icon:'warning',showCancelButton:true,confirmButtonColor:'#079b3a',cancelButtonColor:'#6B7280',confirmButtonText:'Oui, vider',cancelButtonText:'Annuler'}).then(r=>r.isConfirmed&&(window.location.href='{{ route('cart.clear') }}'));">
                            <i class="fas fa-trash mr-1"></i>Vider le panier
                        </a>
                    </div>
                </div>

                <div>
                    <div class="card p-6 lg:sticky lg:top-24">
                        <h3 class="font-heading text-lg font-semibold text-[#101310] mb-4">Résumé</h3>
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between">
                                <span class="text-[#667067]">Sous-total</span>
                                <span class="font-semibold" id="cartSubtotal">{{ number_format($subtotal, 0, ',', ' ') }} FCFA</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-[#667067]">Livraison</span>
                                <span class="font-medium text-[#667067]">Calculée à la commande</span>
                            </div>
                            <hr class="border-[#e1e7e2]">
                            <div class="flex justify-between text-base">
                                <span class="font-semibold text-[#101310]">Total</span>
                                <span class="font-heading font-bold text-[#101310] text-xl" id="cartTotal">{{ number_format($subtotal, 0, ',', ' ') }} FCFA</span>
                            </div>
                        </div>
                        <a href="{{ route('checkout.index') }}" class="btn-primary w-full mt-6 btn-lg">
                            <i class="fas fa-arrow-right"></i> Passer la commande
                        </a>
                        <p class="text-xs text-[#667067] text-center mt-3"><i class="fas fa-lock mr-1"></i>Paiement sécurisé à la livraison ou mobile money</p>
                    </div>
                </div>
            </div>
        @else
            <div class="card p-12 md:p-20 text-center max-w-2xl mx-auto">
                <div class="w-20 h-20 rounded-full bg-[#f5f8f5] flex items-center justify-center mx-auto mb-5">
                    <i class="fas fa-shopping-bag text-3xl text-[#9bd7aa]"></i>
                </div>
                <h3 class="font-heading text-2xl font-semibold text-[#101310] mb-2">Votre panier est vide</h3>
                <p class="text-[#667067] mb-6">Découvrez nos produits et ajoutez-les à votre panier.</p>
                <a href="{{ route('catalog') }}" class="btn-primary"><i class="fas fa-store"></i> Voir la boutique</a>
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
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': window.csrfToken, 'Accept': 'application/json' },
            body: JSON.stringify({ product_id: productId, quantity: newQty }),
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                qtyEl.textContent = newQty;
                const row = document.getElementById('cart-item-' + productId);
                const price = parseFloat(row.dataset.price || 0);
                const lineTotal = price * newQty;
                document.getElementById('total-' + productId).textContent = new Intl.NumberFormat('fr-FR').format(lineTotal).replace(/\u202f/g, ' ') + ' FCFA';
                document.getElementById('cartSubtotal').textContent = data.subtotal + ' FCFA';
                document.getElementById('cartTotal').textContent = data.subtotal + ' FCFA';
                const countEl = document.getElementById('cartCount');
                if (countEl) countEl.textContent = data.cart_count;
            } else {
                Swal.fire({ icon: 'warning', title: 'Stock', text: data.message || 'Quantité indisponible.' });
            }
        });
    }

    function removeCartItem(productId) {
        fetch(window.cartRemoveUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': window.csrfToken, 'Accept': 'application/json' },
            body: JSON.stringify({ product_id: productId }),
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                const countEl = document.getElementById('cartCount');
                if (countEl) countEl.textContent = data.cart_count;
                if (data.cart_count <= 0) {
                    window.location.reload();
                    return;
                }
                document.getElementById('cart-item-' + productId)?.remove();
                document.getElementById('cartSubtotal').textContent = data.subtotal + ' FCFA';
                document.getElementById('cartTotal').textContent = data.subtotal + ' FCFA';
            }
        });
    }
</script>
@endpush
@endsection
