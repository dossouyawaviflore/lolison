<?php
    $settings = App\Models\Setting::first();
?>

<footer class="bg-primary text-white">
    <div class="max-w-7xl mx-auto px-4 py-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div>
                <h4 class="font-heading text-xl font-bold text-gold mb-4"><?php echo e($settings->site_name ?? config('app.name')); ?></h4>
                <p class="text-gray-400 text-sm leading-relaxed">
                    Votre destination pour les cosmétiques, produits pharmaceutiques, bio, compléments alimentaires, équipements médicaux et produits d'hygiène.
                </p>
            </div>

            <div>
                <h4 class="font-heading text-lg font-semibold text-white mb-4">Liens rapides</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="<?php echo e(route('home')); ?>" class="text-gray-400 hover:text-gold transition-colors">Accueil</a></li>
                    <li><a href="<?php echo e(route('catalog')); ?>" class="text-gray-400 hover:text-gold transition-colors">Boutique</a></li>
                    <li><a href="<?php echo e(route('catalog')); ?>#categories" class="text-gray-400 hover:text-gold transition-colors">Catégories</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-heading text-lg font-semibold text-white mb-4">Contact</h4>
                <ul class="space-y-2 text-sm text-gray-400">
                    <?php if($settings && $settings->phone): ?>
                        <li class="flex items-center gap-2">
                            <i class="fas fa-phone text-gold w-4"></i>
                            <span><?php echo e($settings->phone); ?></span>
                        </li>
                    <?php endif; ?>
                    <?php if($settings && $settings->email): ?>
                        <li class="flex items-center gap-2">
                            <i class="fas fa-envelope text-gold w-4"></i>
                            <span><?php echo e($settings->email); ?></span>
                        </li>
                    <?php endif; ?>
                    <?php if($settings && $settings->address): ?>
                        <li class="flex items-center gap-2">
                            <i class="fas fa-map-marker-alt text-gold w-4"></i>
                            <span><?php echo e($settings->address); ?></span>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>

            <div>
                <h4 class="font-heading text-lg font-semibold text-white mb-4">Suivez-nous</h4>
                <div class="flex gap-3">
                    <?php if($settings && $settings->facebook): ?>
                        <a href="<?php echo e($settings->facebook); ?>" target="_blank" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center text-gray-400 hover:bg-gold hover:text-primary transition-all">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                    <?php endif; ?>
                    <?php if($settings && $settings->instagram): ?>
                        <a href="<?php echo e($settings->instagram); ?>" target="_blank" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center text-gray-400 hover:bg-gold hover:text-primary transition-all">
                            <i class="fab fa-instagram"></i>
                        </a>
                    <?php endif; ?>
                    <?php if($settings && $settings->linkedin): ?>
                        <a href="<?php echo e($settings->linkedin); ?>" target="_blank" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center text-gray-400 hover:bg-gold hover:text-primary transition-all">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    <?php endif; ?>
                    <?php if($settings && $settings->whatsapp): ?>
                        <a href="https://wa.me/<?php echo e($settings->whatsapp); ?>" target="_blank" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center text-gray-400 hover:bg-green-500 hover:text-white transition-all">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="border-t border-white/10 mt-8 pt-8 text-center text-sm text-gray-500">
            &copy; <?php echo e(date('Y')); ?> <?php echo e($settings->site_name ?? config('app.name')); ?>. Tous droits réservés.
        </div>
    </div>
</footer>
<?php /**PATH C:\Users\FLORE\Desktop\LOLI'SON Group\Online_shop\resources\views/front/partials/footer.blade.php ENDPATH**/ ?>