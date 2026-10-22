@props(['product'])

<div class="group bg-white rounded-xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100">
    <a href="{{ route('product.show', $product) }}" class="block relative aspect-square overflow-hidden bg-gray-50">
        @if($product->primaryImage)
            <div class="w-full h-full product-image-frame rounded-none border-0">
                <img src="{{ asset('storage/' . $product->primaryImage->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            </div>
        @else
            <div class="w-full h-full flex items-center justify-center">
                <i class="fas fa-box text-4xl text-gray-300"></i>
            </div>
        @endif
        @if($product->is_on_sale)
            <div class="absolute top-3 left-3 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded">
                -{{ number_format((1 - $product->sale_price / $product->price) * 100, 0) }}%
            </div>
        @endif
        <div class="absolute inset-0 bg-primary/0 group-hover:bg-primary/10 transition-colors duration-300"></div>
        <div class="absolute bottom-3 right-3 opacity-0 group-hover:opacity-100 transition-all duration-300 translate-y-2 group-hover:translate-y-0">
            <button onclick="addToCart({{ $product->id }}, 1)" class="w-10 h-10 rounded-full bg-gold text-primary flex items-center justify-center hover:bg-gold-hover transition-all shadow-lg">
                <i class="fas fa-shopping-bag text-sm"></i>
            </button>
        </div>
    </a>
    <div class="p-4">
        @if($product->category)
            <p class="text-xs text-gray-500 mb-1">{{ $product->category->name }}</p>
        @endif
        <a href="{{ route('product.show', $product) }}">
            <h3 class="font-medium text-sm text-gray-800 hover:text-gold transition-colors line-clamp-2 mb-2">{{ $product->name }}</h3>
        </a>
        <div class="flex items-center gap-2">
            @if($product->is_on_sale)
                <span class="font-heading font-bold text-lg text-primary">{{ number_format($product->current_price, 0, ',', ' ') }} FCFA</span>
                <span class="text-sm text-gray-400 line-through">{{ number_format($product->price, 0, ',', ' ') }} FCFA</span>
            @else
                <span class="font-heading font-bold text-lg text-primary">{{ number_format($product->price, 0, ',', ' ') }} FCFA</span>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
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
