<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['product']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['product']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div class="group bg-white rounded-xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100">
    <a href="<?php echo e(route('product.show', $product)); ?>" class="block relative aspect-square overflow-hidden bg-gray-50">
        <?php if($product->primaryImage): ?>
            <div class="w-full h-full product-image-frame rounded-none border-0">
                <img src="<?php echo e(asset('storage/' . $product->primaryImage->image)); ?>" alt="<?php echo e($product->name); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            </div>
        <?php else: ?>
            <div class="w-full h-full flex items-center justify-center">
                <i class="fas fa-box text-4xl text-gray-300"></i>
            </div>
        <?php endif; ?>
        <?php if($product->is_on_sale): ?>
            <div class="absolute top-3 left-3 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded">
                -<?php echo e(number_format((1 - $product->sale_price / $product->price) * 100, 0)); ?>%
            </div>
        <?php endif; ?>
        <div class="absolute inset-0 bg-primary/0 group-hover:bg-primary/10 transition-colors duration-300"></div>
        <div class="absolute bottom-3 right-3 opacity-0 group-hover:opacity-100 transition-all duration-300 translate-y-2 group-hover:translate-y-0">
            <button onclick="addToCart(<?php echo e($product->id); ?>, 1)" class="w-10 h-10 rounded-full bg-gold text-primary flex items-center justify-center hover:bg-gold-hover transition-all shadow-lg">
                <i class="fas fa-shopping-bag text-sm"></i>
            </button>
        </div>
    </a>
    <div class="p-4">
        <?php if($product->category): ?>
            <p class="text-xs text-gray-500 mb-1"><?php echo e($product->category->name); ?></p>
        <?php endif; ?>
        <a href="<?php echo e(route('product.show', $product)); ?>">
            <h3 class="font-medium text-sm text-gray-800 hover:text-gold transition-colors line-clamp-2 mb-2"><?php echo e($product->name); ?></h3>
        </a>
        <div class="flex items-center gap-2">
            <?php if($product->is_on_sale): ?>
                <span class="font-heading font-bold text-lg text-primary"><?php echo e(number_format($product->current_price, 0, ',', ' ')); ?> FCFA</span>
                <span class="text-sm text-gray-400 line-through"><?php echo e(number_format($product->price, 0, ',', ' ')); ?> FCFA</span>
            <?php else: ?>
                <span class="font-heading font-bold text-lg text-primary"><?php echo e(number_format($product->price, 0, ',', ' ')); ?> FCFA</span>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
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
<?php $__env->stopPush(); ?>
<?php /**PATH C:\Users\FLORE\Desktop\LOLI'SON Group\Online_shop\resources\views/components/product-card.blade.php ENDPATH**/ ?>