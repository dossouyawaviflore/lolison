@props(['product'])

@php
    $outOfStock = $product->manage_stock && $product->available_stock <= 0;
@endphp

<div class="group card card-hover overflow-hidden flex flex-col">
    <a href="{{ route('product.show', $product) }}" class="relative block aspect-square overflow-hidden bg-[#f5f8f5]">
        @if($product->primaryImage)
            <img src="{{ asset('storage/' . $product->primaryImage->image) }}" alt="{{ $product->name }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
        @else
            <div class="w-full h-full flex items-center justify-center text-gray-300"><i class="fas fa-pills text-5xl"></i></div>
        @endif

        <div class="absolute top-3 left-3 flex flex-col gap-2">
            @if($product->is_on_sale)
                <span class="badge bg-[#079b3a] text-white shadow-sm"><i class="fas fa-tag"></i>Promo</span>
            @endif
            @if($product->featured)
                <span class="badge bg-[#101310] text-white"><i class="fas fa-star text-[#7ce39b]"></i>Top</span>
            @endif
        </div>

        @if($outOfStock)
            <div class="absolute inset-0 bg-white/65 backdrop-blur-[1px] flex items-center justify-center">
                <span class="badge bg-[#101310] text-white px-3 py-1.5 text-xs">Rupture de stock</span>
            </div>
        @endif
    </a>

    <div class="p-4 flex flex-col flex-1">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#079b3a] mb-1">{{ $product->category?->name ?? 'Produit' }}</p>
        <a href="{{ route('product.show', $product) }}" class="group/title">
            <h3 class="font-semibold text-sm text-[#101310] group-hover/title:text-[#079b3a] transition-colors line-clamp-2 min-h-[40px]">{{ $product->name }}</h3>
        </a>
        @if($product->dci)<p class="text-xs text-[#667067] mt-1 line-clamp-1">DCI : {{ $product->dci }}</p>@endif

        <div class="flex items-end justify-between gap-3 mt-auto pt-4">
            <div class="leading-tight">
                @if($product->is_on_sale)
                    <span class="font-heading font-bold text-lg text-[#101310]">{{ number_format($product->current_price, 0, ',', ' ') }} <span class="text-[11px] font-sans font-semibold">FCFA</span></span>
                    <span class="block text-xs text-gray-400 line-through">{{ number_format($product->price, 0, ',', ' ') }} FCFA</span>
                @else
                    <span class="font-heading font-bold text-lg text-[#101310]">{{ number_format($product->price, 0, ',', ' ') }} <span class="text-[11px] font-sans font-semibold">FCFA</span></span>
                @endif
            </div>
            <button type="button"
                onclick="window.lolisonAddToCart && window.lolisonAddToCart({{ $product->id }}, 1)"
                class="w-10 h-10 rounded-xl bg-[#e8f6eb] text-[#079b3a] flex items-center justify-center hover:bg-[#079b3a] hover:text-white transition-all active:scale-95"
                title="Ajouter au panier" {{ $outOfStock ? 'disabled' : '' }}>
                <i class="fas fa-shopping-bag text-sm"></i>
            </button>
        </div>
    </div>
</div>

@once
@push('scripts')
<script>
    window.lolisonAddToCart = window.lolisonAddToCart || function(productId, quantity) {
        if (!window.isAuthenticated) {
            window.lolisonRedirectToAuth();
            return;
        }

        fetch(window.cartAddUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': window.csrfToken, 'Accept': 'application/json' },
            body: JSON.stringify({ product_id: productId, quantity: quantity }),
        })
        .then(async r => {
            if (r.status === 401) { window.lolisonRedirectToAuth(); return; }
            const data = await r.json().catch(() => ({}));
            return { ok: r.ok, data };
        })
        .then(result => {
            if (!result) return;
            const { ok, data } = result;
            if (data.redirect) {
                Swal.fire({ icon: 'info', title: 'Informations requises', text: data.message || 'Veuillez compléter vos informations.', confirmButtonText: 'Compléter' })
                    .then(() => { window.location.href = data.redirect; });
                return;
            }
            if (ok && data.success) {
                const el = document.getElementById('cartCount');
                if (el) el.textContent = data.cart_count;
                Swal.fire({ icon: 'success', title: 'Ajouté au panier', text: data.message, timer: 1400, showConfirmButton: false });
            } else {
                Swal.fire({ icon: 'error', title: 'Panier', text: data.message || "Impossible d'ajouter ce produit." });
            }
        })
        .catch(() => Swal.fire({ icon: 'error', title: 'Erreur', text: 'Une erreur est survenue.' }));
    }
</script>
@endpush
@endonce
