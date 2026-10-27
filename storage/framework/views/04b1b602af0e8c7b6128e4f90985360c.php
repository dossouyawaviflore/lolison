<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', config('app.name')); ?> - Administration</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="font-sans antialiased bg-gray-100">
    <div class="flex h-screen overflow-hidden">
        <?php if (isset($component)) { $__componentOriginal5dbcd2c5f624951ffc95c729c55bdb11 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5dbcd2c5f624951ffc95c729c55bdb11 = $attributes; } ?>
<?php $component = App\View\Components\AdminSidebar::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-sidebar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AdminSidebar::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5dbcd2c5f624951ffc95c729c55bdb11)): ?>
<?php $attributes = $__attributesOriginal5dbcd2c5f624951ffc95c729c55bdb11; ?>
<?php unset($__attributesOriginal5dbcd2c5f624951ffc95c729c55bdb11); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5dbcd2c5f624951ffc95c729c55bdb11)): ?>
<?php $component = $__componentOriginal5dbcd2c5f624951ffc95c729c55bdb11; ?>
<?php unset($__componentOriginal5dbcd2c5f624951ffc95c729c55bdb11); ?>
<?php endif; ?>
        <div class="flex-1 flex flex-col overflow-hidden">
            <?php if (isset($component)) { $__componentOriginalec6b0940b981aec7453f768a1110aa81 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalec6b0940b981aec7453f768a1110aa81 = $attributes; } ?>
<?php $component = App\View\Components\AdminNavbar::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-navbar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AdminNavbar::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalec6b0940b981aec7453f768a1110aa81)): ?>
<?php $attributes = $__attributesOriginalec6b0940b981aec7453f768a1110aa81; ?>
<?php unset($__attributesOriginalec6b0940b981aec7453f768a1110aa81); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalec6b0940b981aec7453f768a1110aa81)): ?>
<?php $component = $__componentOriginalec6b0940b981aec7453f768a1110aa81; ?>
<?php unset($__componentOriginalec6b0940b981aec7453f768a1110aa81); ?>
<?php endif; ?>
            <main class="flex-1 overflow-y-auto p-6">
                <?php if (isset($component)) { $__componentOriginalc8691c7e27485c699d284169f5828f31 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc8691c7e27485c699d284169f5828f31 = $attributes; } ?>
<?php $component = App\View\Components\AdminAlert::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AdminAlert::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc8691c7e27485c699d284169f5828f31)): ?>
<?php $attributes = $__attributesOriginalc8691c7e27485c699d284169f5828f31; ?>
<?php unset($__attributesOriginalc8691c7e27485c699d284169f5828f31); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc8691c7e27485c699d284169f5828f31)): ?>
<?php $component = $__componentOriginalc8691c7e27485c699d284169f5828f31; ?>
<?php unset($__componentOriginalc8691c7e27485c699d284169f5828f31); ?>
<?php endif; ?>
                <?php echo $__env->yieldContent('content'); ?>
            </main>
            <?php if (isset($component)) { $__componentOriginal4c5bbc9a2d53d24d7188884ff0365c23 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4c5bbc9a2d53d24d7188884ff0365c23 = $attributes; } ?>
<?php $component = App\View\Components\AdminFooter::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-footer'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AdminFooter::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4c5bbc9a2d53d24d7188884ff0365c23)): ?>
<?php $attributes = $__attributesOriginal4c5bbc9a2d53d24d7188884ff0365c23; ?>
<?php unset($__attributesOriginal4c5bbc9a2d53d24d7188884ff0365c23); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4c5bbc9a2d53d24d7188884ff0365c23)): ?>
<?php $component = $__componentOriginal4c5bbc9a2d53d24d7188884ff0365c23; ?>
<?php unset($__componentOriginal4c5bbc9a2d53d24d7188884ff0365c23); ?>
<?php endif; ?>
        </div>
    </div>
    <?php echo $__env->yieldPushContent('scripts'); ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('submit', function(e) {
            const form = e.target;
            const confirmMessage = form.getAttribute('data-confirm');
            if (confirmMessage) {
                e.preventDefault();
                Swal.fire({
                    title: 'Confirmation',
                    text: confirmMessage,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#C9A227',
                    cancelButtonColor: '#6B7280',
                    confirmButtonText: 'Oui, supprimer',
                    cancelButtonText: 'Annuler',
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.removeAttribute('data-confirm');
                        form.submit();
                    }
                });
            }
        });
    </script>
</body>
</html>
<?php /**PATH C:\Users\FLORE\Desktop\LOLI'SON Group\Online_shop\resources\views/layouts/admin.blade.php ENDPATH**/ ?>