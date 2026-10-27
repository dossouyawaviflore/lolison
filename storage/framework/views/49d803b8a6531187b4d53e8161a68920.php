<?php
    $settings = App\Models\Setting::first();
?>

<header class="bg-white border-b border-gray-100 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-center justify-between h-16">
            <a href="<?php echo e(route('home')); ?>" class="font-heading text-2xl font-bold text-primary">
                <span class="text-gold">LOLI'SON</span> GLOBAL
            </a>

            <nav class="hidden lg:flex items-center gap-8">
                <a href="<?php echo e(route('home')); ?>" class="text-sm font-medium text-gray-700 hover:text-gold transition-colors <?php echo e(request()->routeIs('home') ? 'text-gold' : ''); ?>">
                    Accueil
                </a>
                <a href="<?php echo e(route('catalog')); ?>" class="text-sm font-medium text-gray-700 hover:text-gold transition-colors <?php echo e(request()->routeIs('catalog') || request()->routeIs('category.products') ? 'text-gold' : ''); ?>">
                    Boutique
                </a>
                <a href="<?php echo e(route('catalog')); ?>#categories" class="text-sm font-medium text-gray-700 hover:text-gold transition-colors">
                    Catégories
                </a>
                <?php if($settings && $settings->whatsapp): ?>
                    <a href="https://wa.me/<?php echo e($settings->whatsapp); ?>" target="_blank" class="text-sm font-medium text-gray-700 hover:text-gold transition-colors">
                        <i class="fab fa-whatsapp text-green-500 mr-1"></i>WhatsApp
                    </a>
                <?php endif; ?>
            </nav>

            <div class="flex items-center gap-4">
                <a href="<?php echo e(route('search')); ?>" class="text-gray-600 hover:text-gold transition-colors" title="Rechercher">
                    <i class="fas fa-search text-lg"></i>
                </a>

                <a href="<?php echo e(route('cart.index')); ?>" class="relative text-gray-600 hover:text-gold transition-colors" title="Panier">
                    <i class="fas fa-shopping-bag text-lg"></i>
                    <span class="absolute -top-2 -right-2 bg-gold text-primary text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center cart-count" id="cartCount">0</span>
                </a>

                <?php if(auth()->guard()->check()): ?>
                    <?php if(auth()->user()->isAdmin()): ?>
                        <a href="<?php echo e(route('admin.dashboard')); ?>" class="text-sm text-gray-600 hover:text-gold transition-colors">
                            <i class="fas fa-cog"></i>
                        </a>
                    <?php else: ?>
                        <a href="<?php echo e(route('orders.mine')); ?>" class="text-sm text-gray-600 hover:text-gold transition-colors" title="Mes commandes">
                            <i class="fas fa-receipt"></i>
                        </a>
                    <?php endif; ?>
                    <form method="POST" action="<?php echo e(route('logout')); ?>" class="inline">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="text-sm text-gray-600 hover:text-red-600 transition-colors">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </form>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="text-sm text-gray-600 hover:text-gold transition-colors">
                        <i class="fas fa-user"></i>
                    </a>
                <?php endif; ?>

                <button x-data @click="$refs.mobileMenu.classList.toggle('hidden')" class="lg:hidden text-gray-600">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>
    </div>

    <div x-ref="mobileMenu" class="hidden lg:hidden bg-white border-t border-gray-100">
        <div class="px-4 py-4 space-y-3">
            <a href="<?php echo e(route('home')); ?>" class="block text-sm font-medium text-gray-700 hover:text-gold">Accueil</a>
            <a href="<?php echo e(route('catalog')); ?>" class="block text-sm font-medium text-gray-700 hover:text-gold">Boutique</a>
            <a href="<?php echo e(route('catalog')); ?>#categories" class="block text-sm font-medium text-gray-700 hover:text-gold">Catégories</a>
            <?php if($settings && $settings->whatsapp): ?>
                <a href="https://wa.me/<?php echo e($settings->whatsapp); ?>" target="_blank" class="block text-sm font-medium text-gray-700 hover:text-gold">
                    <i class="fab fa-whatsapp text-green-500 mr-1"></i>WhatsApp
                </a>
            <?php endif; ?>
        </div>
    </div>
</header>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        fetch('<?php echo e(route("cart.count")); ?>')
            .then(r => r.json())
            .then(data => {
                document.getElementById('cartCount').textContent = data.count;
            });
    });
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\Users\FLORE\Desktop\LOLI'SON Group\Online_shop\resources\views/front/partials/header.blade.php ENDPATH**/ ?>