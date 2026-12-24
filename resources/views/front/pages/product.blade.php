@extends('front.layouts.app')

@section('title', $product->name)
@section('meta_description', $product->short_description)

@section('content')
<section class="py-8 md:py-12 bg-[#f5f8f5] min-h-screen">
    <div class="container-page">
        {{-- Breadcrumb --}}
        <nav class="flex flex-wrap items-center gap-2 text-sm text-[#667067] mb-6">
            <a href="{{ route('home') }}" class="link-quiet">Accueil</a>
            <i class="fas fa-chevron-right text-[10px]"></i>
            <a href="{{ route('catalog') }}" class="link-quiet">Boutique</a>
            @if($product->category)
                <i class="fas fa-chevron-right text-[10px]"></i>
                <a href="{{ route('category.products', $product->category) }}" class="link-quiet">{{ $product->category->name }}</a>
            @endif
            <i class="fas fa-chevron-right text-[10px]"></i>
            <span class="text-[#101310] font-semibold truncate max-w-[16rem]">{{ $product->name }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-10">
            {{-- Gallery --}}
            <div x-data="{ active: 0 }" class="lg:sticky lg:top-24 self-start">
                <div class="aspect-square rounded-2xl overflow-hidden bg-white border border-[#e1e7e2]">
                    @if($product->images->count() > 0)
                        @foreach($product->images as $i => $img)
                            <img x-show="active === {{ $i }}" src="{{ asset('storage/' . $img->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover" {{ $i > 0 ? 'x-cloak' : '' }}>
                        @endforeach
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-300"><i class="fas fa-box text-7xl"></i></div>
                    @endif
                </div>
                @if($product->images->count() > 1)
                    <div class="flex gap-3 overflow-x-auto pb-1 mt-4">
                        @foreach($product->images as $i => $img)
                            <button @click="active = {{ $i }}" class="w-20 h-20 rounded-xl overflow-hidden border-2 flex-shrink-0 transition-all" :class="active === {{ $i }} ? 'border-[#079b3a]' : 'border-[#e1e7e2] hover:border-[#9bd7aa]'">
                                <img src="{{ asset('storage/' . $img->image) }}" alt="" class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Details / Buy box --}}
            <div>
                @if($product->brand)<p class="section-eyebrow">{{ $product->brand }}</p>@endif
                <h1 class="font-heading text-2xl md:text-3xl font-bold text-[#101310] mt-1 mb-3">{{ $product->name }}</h1>

                <div class="flex items-center gap-3 mb-4">
                    @if($product->is_on_sale)
                        <span class="badge bg-[#079b3a] text-white"><i class="fas fa-tag"></i>Promo</span>
                    @endif
                    @if($product->dci)<span class="badge-brand">DCI : {{ $product->dci }}</span>@endif
                </div>

                <div class="flex items-end gap-3 mb-5">
                    @if($product->is_on_sale)
                        <span class="font-heading text-3xl md:text-4xl font-bold text-[#101310]">{{ number_format($product->current_price, 0, ',', ' ') }} FCFA</span>
                        <span class="text-lg text-gray-400 line-through mb-1">{{ number_format($product->price, 0, ',', ' ') }} FCFA</span>
                    @else
                        <span class="font-heading text-3xl md:text-4xl font-bold text-[#101310]">{{ number_format($product->price, 0, ',', ' ') }} FCFA</span>
                    @endif
                </div>

                @if($product->short_description)<p class="text-[#667067] leading-relaxed mb-5">{{ $product->short_description }}</p>@endif

                <div class="mb-5">
                    @if(!$product->manage_stock || $product->available_stock > 0)
                        <p class="text-sm text-[#057b2d] font-semibold inline-flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#079b3a]"></span> Disponible
                            @if($product->manage_stock) <span class="text-[#667067] font-normal">· {{ $product->available_stock }} en stock</span> @endif
                        </p>
                    @else
                        <p class="text-sm text-red-600 font-semibold inline-flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-red-500"></span> Rupture de stock
                        </p>
                    @endif
                </div>

                @if(!$product->manage_stock || $product->available_stock > 0)
                    <div class="flex flex-col sm:flex-row items-stretch gap-3 mb-6">
                        <div class="inline-flex items-center justify-between border border-[#e1e7e2] rounded-xl bg-white">
                            <button type="button" onclick="const i=document.getElementById('quantity'); i.value=Math.max(1,parseInt(i.value||1)-1)" class="w-11 h-12 text-[#667067] hover:text-[#079b3a]" aria-label="Diminuer"><i class="fas fa-minus text-xs"></i></button>
                            <input type="number" id="quantity" value="1" min="1" max="99" class="w-14 text-center border-x border-[#e1e7e2] h-12 text-sm font-semibold focus:outline-none">
                            <button type="button" onclick="const i=document.getElementById('quantity'); i.value=Math.min(99,parseInt(i.value||1)+1)" class="w-11 h-12 text-[#667067] hover:text-[#079b3a]" aria-label="Augmenter"><i class="fas fa-plus text-xs"></i></button>
                        </div>
                        <button type="button" onclick="addToCart({{ $product->id }}, parseInt(document.getElementById('quantity').value||1))" class="btn-primary flex-1 h-12 text-base">
                            <i class="fas fa-shopping-bag"></i> Ajouter au panier
                        </button>
                    </div>
                @endif

                {{-- Trust --}}
                <div class="grid grid-cols-3 gap-3 mb-6">
                    <div class="card p-3 text-center">
                        <i class="fas fa-truck-fast text-[#079b3a] mb-1"></i>
                        <p class="text-[11px] font-semibold text-[#101310] leading-tight">Livraison<br>rapide</p>
                    </div>
                    <div class="card p-3 text-center">
                        <i class="fas fa-shield-halved text-[#079b3a] mb-1"></i>
                        <p class="text-[11px] font-semibold text-[#101310] leading-tight">Produits<br>fiables</p>
                    </div>
                    <div class="card p-3 text-center">
                        <i class="fas fa-headset text-[#079b3a] mb-1"></i>
                        <p class="text-[11px] font-semibold text-[#101310] leading-tight">Support<br>client</p>
                    </div>
                </div>

                {{-- Specs --}}
                <div class="card p-5 space-y-3 text-sm">
                    <div class="flex justify-between gap-4"><span class="text-[#667067]">Code produit</span><span class="font-semibold text-[#101310]">{{ $product->code ?? $product->sku ?? '—' }}</span></div>
                    @if($product->category)<div class="flex justify-between gap-4"><span class="text-[#667067]">Catégorie</span><a href="{{ route('category.products', $product->category) }}" class="font-semibold text-[#079b3a]">{{ $product->category->name }}</a></div>@endif
                    @if($product->weight !== null)<div class="flex justify-between gap-4"><span class="text-[#667067]">Poids</span><span class="font-semibold text-[#101310]">{{ rtrim(rtrim(number_format((float)$product->weight, 2, ',', ' '), '0'), ',') }} g</span></div>@endif
                    @if($product->composition)<div><p class="text-[#667067] mb-1">Composition</p><p class="text-[#101310] whitespace-pre-line">{{ $product->composition }}</p></div>@endif
                </div>
            </div>
        </div>

        @if($product->description)
            <div class="card card-pad mt-6 md:mt-10">
                <h2 class="font-heading text-2xl font-bold text-[#101310] mb-4">Description</h2>
                <div class="text-[#667067] leading-relaxed whitespace-pre-line">{{ $product->description }}</div>
            </div>
        @endif

        @if($relatedProducts->count() > 0)
            <section class="mt-12">
                <div class="flex items-end justify-between mb-6">
                    <h2 class="font-heading text-2xl font-bold text-[#101310]">Produits associés</h2>
                    <a href="{{ route('catalog') }}" class="text-sm font-semibold text-[#079b3a] hover:underline">Tout voir <i class="fas fa-arrow-right ml-1"></i></a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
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
    function addToCart(productId, quantity) {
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
                Swal.fire({ icon: 'success', title: 'Ajouté au panier', text: data.message, timer: 1600, showConfirmButton: false });
            } else {
                Swal.fire({ icon: 'error', title: 'Stock / panier', text: data.message || "Impossible d'ajouter ce produit." });
            }
        })
        .catch(() => Swal.fire({ icon: 'error', title: 'Erreur', text: 'Une erreur est survenue.' }));
    }
</script>
@endpush
@endsection
