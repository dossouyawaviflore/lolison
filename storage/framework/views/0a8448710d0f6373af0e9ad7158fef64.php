<?php $__env->startSection('title', 'Accueil - LOLISSON GLOBAL'); ?>

<?php $__env->startSection('content'); ?>

<section class="relative overflow-hidden" x-data="{ current: 0, slides: 3 }" x-init="setInterval(() => { current = (current + 1) % slides }, 6000)">
    <div class="relative h-[320px] sm:h-[380px] md:h-[420px] lg:h-[460px]">
        <div x-show="current === 0" x-transition:enter="transition ease-out duration-700" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-500" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="absolute inset-0">
            <img src="<?php echo e(asset('images/lolison/WhatsApp Image 2026-10-23 at 13.14.36.jpeg')); ?>" alt="LOLI'SON GLOBAL" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-[#031A35] via-[#031A35]/90 to-transparent"></div>
            <div class="absolute inset-0">
                <div class="max-w-7xl mx-auto px-4 h-full flex flex-col justify-center">
                    <div class="max-w-3xl">
                        <div class="flex items-center gap-3 mb-6">
                            <img src="<?php echo e(asset('images/lolison/logo.jpeg')); ?>" alt="LOLI'SON GLOBAL Logo" class="h-12 w-auto bg-white rounded px-2 py-1">
                            <div>
                                <div class="text-white font-bold text-lg leading-tight">LOLI'SON GLOBAL</div>
                                <div class="text-gray-300 text-xs">Représentation Commerciale & Développement de Marchés</div>
                            </div>
                        </div>
                        <h1 class="font-heading text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold leading-tight mb-4">
                            <span class="text-white">Vous avez le produit.<br></span>
                            <span class="text-[#FFC629]">Nous construisons le marché.</span>
                        </h1>
                        <div class="flex flex-wrap items-center gap-3 text-white text-sm md:text-base mb-6">
                            <span>Représentation</span><span class="text-[#FFC629]">|</span>
                            <span>Force de vente</span><span class="text-[#FFC629]">|</span>
                            <span>Formation</span><span class="text-[#FFC629]">|</span>
                            <span>Market Entry</span>
                        </div>
                        <p class="hidden md:block absolute top-8 right-8 text-white/90 italic text-sm">« Ensemble, ouvrons de nouveaux horizons ! »</p>
                    </div>
                </div>
            </div>
        </div>
        <div x-show="current === 1" x-transition:enter="transition ease-out duration-700" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-500" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="absolute inset-0">
            <img src="<?php echo e(asset('images/lolison/WhatsApp Image 2026-10-23 at 13.14.37.jpeg')); ?>" alt="LOLI'SON GLOBAL" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-[#031A35] via-[#031A35]/90 to-transparent"></div>
            <div class="absolute inset-0">
                <div class="max-w-7xl mx-auto px-4 h-full flex flex-col justify-center">
                    <div class="max-w-3xl">
                        <div class="flex items-center gap-3 mb-6">
                            <img src="<?php echo e(asset('images/lolison/logo.jpeg')); ?>" alt="LOLI'SON GLOBAL Logo" class="h-12 w-auto bg-white rounded px-2 py-1">
                            <div>
                                <div class="text-white font-bold text-lg leading-tight">LOLI'SON GLOBAL</div>
                                <div class="text-gray-300 text-xs">Représentation Commerciale & Développement de Marchés</div>
                            </div>
                        </div>
                        <h1 class="font-heading text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold leading-tight mb-4">
                            <span class="text-white">Force de vente externalisée.<br></span>
                            <span class="text-[#FFC629]">Résultats garantis.</span>
                        </h1>
                        <div class="flex flex-wrap items-center gap-3 text-white text-sm md:text-base mb-6">
                            <span>Représentation</span><span class="text-[#FFC629]">|</span>
                            <span>Force de vente</span><span class="text-[#FFC629]">|</span>
                            <span>Formation</span><span class="text-[#FFC629]">|</span>
                            <span>Market Entry</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div x-show="current === 2" x-transition:enter="transition ease-out duration-700" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-500" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="absolute inset-0">
            <img src="<?php echo e(asset('images/lolison/WhatsApp Image 2026-10-23 at 13.14.37 (1).jpeg')); ?>" alt="LOLI'SON GLOBAL" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-[#031A35] via-[#031A35]/90 to-transparent"></div>
            <div class="absolute inset-0">
                <div class="max-w-7xl mx-auto px-4 h-full flex flex-col justify-center">
                    <div class="max-w-3xl">
                        <div class="flex items-center gap-3 mb-6">
                            <img src="<?php echo e(asset('images/lolison/logo.jpeg')); ?>" alt="LOLI'SON GLOBAL Logo" class="h-12 w-auto bg-white rounded px-2 py-1">
                            <div>
                                <div class="text-white font-bold text-lg leading-tight">LOLI'SON GLOBAL</div>
                                <div class="text-gray-300 text-xs">Représentation Commerciale & Développement de Marchés</div>
                            </div>
                        </div>
                        <h1 class="font-heading text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold leading-tight mb-4">
                            <span class="text-white">Ouvrir l'Afrique de l'Ouest<br></span>
                            <span class="text-[#FFC629]">à votre marque.</span>
                        </h1>
                        <div class="flex flex-wrap items-center gap-3 text-white text-sm md:text-base mb-6">
                            <span>Représentation</span><span class="text-[#FFC629]">|</span>
                            <span>Force de vente</span><span class="text-[#FFC629]">|</span>
                            <span>Formation</span><span class="text-[#FFC629]">|</span>
                            <span>Market Entry</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <button @click="current = (current - 1 + slides) % slides" class="absolute left-2 md:left-4 top-1/2 -translate-y-1/2 w-10 h-10 md:w-12 md:h-12 rounded-full bg-black/40 backdrop-blur text-white flex items-center justify-center hover:bg-[#FFC629] hover:text-[#031A35] transition-all z-10">
        <i class="fas fa-chevron-left"></i>
    </button>
    <button @click="current = (current + 1) % slides" class="absolute right-2 md:right-4 top-1/2 -translate-y-1/2 w-10 h-10 md:w-12 md:h-12 rounded-full bg-black/40 backdrop-blur text-white flex items-center justify-center hover:bg-[#FFC629] hover:text-[#031A35] transition-all z-10">
        <i class="fas fa-chevron-right"></i>
    </button>
    <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2 z-10">
        <button @click="current = 0" class="w-3 h-3 rounded-full transition-all" :class="current === 0 ? 'bg-[#FFC629] w-8' : 'bg-white/60 hover:bg-white'"></button>
        <button @click="current = 1" class="w-3 h-3 rounded-full transition-all" :class="current === 1 ? 'bg-[#FFC629] w-8' : 'bg-white/60 hover:bg-white'"></button>
        <button @click="current = 2" class="w-3 h-3 rounded-full transition-all" :class="current === 2 ? 'bg-[#FFC629] w-8' : 'bg-white/60 hover:bg-white'"></button>
    </div>
</section>

<section id="nos-solutions" class="py-12 md:py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-stretch">
            <div class="lg:col-span-4 bg-[#031A35] p-8 md:p-10 flex flex-col justify-center relative overflow-hidden">
                <div class="relative z-10">
                    <img src="<?php echo e(asset('images/lolison/logo.jpeg')); ?>" alt="LOLI'SON GLOBAL" class="h-14 w-auto bg-white rounded px-3 py-1 mb-6">
                    <h2 class="font-heading text-3xl md:text-4xl font-bold text-white mb-4 tracking-wide">NOS SOLUTIONS</h2>
                    <p class="text-gray-300 mb-6 leading-relaxed">Des solutions sur-mesure pour accélérer votre développement commercial en Afrique de l'Ouest et au-delà.</p>
                    <a href="<?php echo e(route('catalog')); ?>" class="inline-flex items-center px-6 py-3 bg-[#FFC629] text-[#031A35] font-semibold hover:bg-[#ffb700] transition-all">Découvrir nos solutions<i class="fas fa-arrow-right ml-2"></i></a>
                </div>
                <div class="absolute top-0 right-0 w-32 h-32 bg-[#FFC629]/10 -rotate-12 translate-x-8 -translate-y-8"></div>
            </div>
            <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-4 md:gap-6">
                <div class="group relative overflow-hidden h-64 md:h-72 shadow-lg hover:shadow-xl transition-all" style="clip-path: polygon(0 0, calc(100% - 20px) 0, 100% 20px, 100% 100%, 0 100%);">
                    <img src="<?php echo e(asset('images/lolison/WhatsApp Image 2026-10-23 at 00.49.57.jpeg')); ?>" alt="Représentation" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#031A35] via-[#031A35]/60 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-5">
                        <div class="flex items-center gap-2 mb-2">
                            <div class="w-10 h-10 rounded-full bg-[#FFC629] flex items-center justify-center"><i class="fas fa-handshake text-[#031A35]"></i></div>
                            <h3 class="font-heading text-xl font-bold text-white tracking-wide">REPRESENTATION</h3>
                        </div>
                        <p class="text-gray-200 text-sm">Représentation commerciale à votre image sur les marchés cibles</p>
                    </div>
                </div>
                <div class="group relative overflow-hidden h-64 md:h-72 shadow-lg hover:shadow-xl transition-all" style="clip-path: polygon(0 0, calc(100% - 20px) 0, 100% 20px, 100% 100%, 0 100%);">
                    <img src="<?php echo e(asset('images/lolison/WhatsApp Image 2026-10-23 at 13.14.36 (1).jpeg')); ?>" alt="Force de vente" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#031A35] via-[#031A35]/60 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-5">
                        <div class="flex items-center gap-2 mb-2">
                            <div class="w-10 h-10 rounded-full bg-[#FFC629] flex items-center justify-center"><i class="fas fa-users text-[#031A35]"></i></div>
                            <h3 class="font-heading text-xl font-bold text-white tracking-wide">SALES FORCE</h3>
                        </div>
                        <p class="text-gray-200 text-sm">Force de vente externalisée performante et opérationnelle</p>
                    </div>
                </div>
                <div class="group relative overflow-hidden h-64 md:h-72 shadow-lg hover:shadow-xl transition-all" style="clip-path: polygon(0 0, calc(100% - 20px) 0, 100% 20px, 100% 100%, 0 100%);">
                    <img src="<?php echo e(asset('images/lolison/WhatsApp Image 2026-10-23 at 13.14.37 (2).jpeg')); ?>" alt="Academy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#031A35] via-[#031A35]/60 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-5">
                        <div class="flex items-center gap-2 mb-2">
                            <div class="w-10 h-10 rounded-full bg-[#FFC629] flex items-center justify-center"><i class="fas fa-graduation-cap text-[#031A35]"></i></div>
                            <h3 class="font-heading text-xl font-bold text-white tracking-wide">ACADEMY</h3>
                        </div>
                        <p class="text-gray-200 text-sm">Formation et renforcement des capacités commerciales</p>
                    </div>
                </div>
                <div class="group relative overflow-hidden h-64 md:h-72 shadow-lg hover:shadow-xl transition-all" style="clip-path: polygon(0 0, calc(100% - 20px) 0, 100% 20px, 100% 100%, 0 100%);">
                    <img src="<?php echo e(asset('images/lolison/WhatsApp Image 2026-10-24 at 11.28.33.jpeg')); ?>" alt="Market Entry" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#031A35] via-[#031A35]/60 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-5">
                        <div class="flex items-center gap-2 mb-2">
                            <div class="w-10 h-10 rounded-full bg-[#FFC629] flex items-center justify-center"><i class="fas fa-globe-africa text-[#031A35]"></i></div>
                            <h3 class="font-heading text-xl font-bold text-white tracking-wide">MARKET ENTRY</h3>
                        </div>
                        <p class="text-gray-200 text-sm">Accès et développement des marchés en Afrique de l'Ouest</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="nos-secteurs" class="py-12 md:py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-stretch">
            <div class="lg:col-span-4 bg-[#00132B] p-8 md:p-10 flex flex-col justify-center relative overflow-hidden">
                <div class="relative z-10">
                    <img src="<?php echo e(asset('images/lolison/logo.jpeg')); ?>" alt="LOLI'SON GLOBAL" class="h-14 w-auto bg-white rounded px-3 py-1 mb-6">
                    <h2 class="font-heading text-3xl md:text-4xl font-bold text-white mb-4 tracking-wide">NOS SECTEURS PRIORITAIRES</h2>
                    <p class="text-gray-300 leading-relaxed">Des secteurs porteurs, pour un impact durable.</p>
                </div>
                <div class="absolute bottom-0 left-0 w-40 h-40 bg-[#FFC629]/10 rotate-45 -translate-x-16 translate-y-16"></div>
            </div>
            <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-4 md:gap-6">
                <div class="group relative overflow-hidden h-56 md:h-64 shadow-lg hover:shadow-xl transition-all" style="clip-path: polygon(0 0, calc(100% - 16px) 0, 100% 16px, 100% 100%, 0 100%);">
                    <img src="<?php echo e(asset('images/lolison/WhatsApp Image 2026-10-23 at 00.49.57 (1).jpeg')); ?>" alt="Cosmétique" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-purple-900/80 via-purple-900/40 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-5">
                        <div class="flex items-center justify-between">
                            <h3 class="font-heading text-xl font-bold text-white tracking-wide">COSMÉTIQUE</h3>
                            <div class="w-10 h-10 rounded-full bg-[#FFC629] flex items-center justify-center"><i class="fas fa-spray-can text-[#031A35]"></i></div>
                        </div>
                    </div>
                </div>
                <div class="group relative overflow-hidden h-56 md:h-64 shadow-lg hover:shadow-xl transition-all" style="clip-path: polygon(0 0, calc(100% - 16px) 0, 100% 16px, 100% 100%, 0 100%);">
                    <img src="<?php echo e(asset('images/lolison/WhatsApp Image 2026-10-23 at 13.14.37 (1).jpeg')); ?>" alt="Santé Médical" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-blue-900/80 via-blue-900/40 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-5">
                        <div class="flex items-center justify-between">
                            <h3 class="font-heading text-xl font-bold text-white tracking-wide">SANTÉ / MÉDICAL</h3>
                            <div class="w-10 h-10 rounded-full bg-[#FFC629] flex items-center justify-center"><i class="fas fa-medkit text-[#031A35]"></i></div>
                        </div>
                    </div>
                </div>
                <div class="group relative overflow-hidden h-56 md:h-64 shadow-lg hover:shadow-xl transition-all" style="clip-path: polygon(0 0, calc(100% - 16px) 0, 100% 16px, 100% 100%, 0 100%);">
                    <img src="<?php echo e(asset('images/lolison/WhatsApp Image 2026-10-23 at 13.14.36.jpeg')); ?>" alt="Agroalimentaire" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-green-900/80 via-green-900/40 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-5">
                        <div class="flex items-center justify-between">
                            <h3 class="font-heading text-xl font-bold text-white tracking-wide">AGROALIMENTAIRE</h3>
                            <div class="w-10 h-10 rounded-full bg-[#FFC629] flex items-center justify-center"><i class="fas fa-apple-alt text-[#031A35]"></i></div>
                        </div>
                    </div>
                </div>
                <div class="group relative overflow-hidden h-56 md:h-64 shadow-lg hover:shadow-xl transition-all" style="clip-path: polygon(0 0, calc(100% - 16px) 0, 100% 16px, 100% 100%, 0 100%);">
                    <img src="<?php echo e(asset('images/lolison/WhatsApp Image 2026-10-23 at 13.14.37.jpeg')); ?>" alt="Services B2B" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-orange-900/80 via-orange-900/40 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-5">
                        <div class="flex items-center justify-between">
                            <h3 class="font-heading text-xl font-bold text-white tracking-wide">SERVICES B2B</h3>
                            <div class="w-10 h-10 rounded-full bg-[#FFC629] flex items-center justify-center"><i class="fas fa-briefcase text-[#031A35]"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="relative overflow-hidden">
    <div class="grid grid-cols-1 lg:grid-cols-12">
        <div class="lg:col-span-5 bg-[#031A35] p-8 md:p-12 flex flex-col justify-center">
            <div class="mb-8">
                <img src="<?php echo e(asset('images/lolison/logo.jpeg')); ?>" alt="LOLI'SON GLOBAL" class="h-16 w-auto bg-white rounded px-3 py-1 mb-4">
                <p class="text-gray-300 text-sm">Représentation Commerciale | Force de Vente | Formation | Market Entry</p>
            </div>
            <ul class="space-y-4 mb-8">
                <li class="flex items-center gap-3"><div class="w-10 h-10 rounded-full bg-[#FFC629]/20 flex items-center justify-center flex-shrink-0"><i class="fas fa-eye text-[#FFC629]"></i></div><span class="text-white font-medium">Plus de visibilité</span></li>
                <li class="flex items-center gap-3"><div class="w-10 h-10 rounded-full bg-[#FFC629]/20 flex items-center justify-center flex-shrink-0"><i class="fas fa-handshake text-[#FFC629]"></i></div><span class="text-white font-medium">Plus de partenariats</span></li>
                <li class="flex items-center gap-3"><div class="w-10 h-10 rounded-full bg-[#FFC629]/20 flex items-center justify-center flex-shrink-0"><i class="fas fa-chart-line text-[#FFC629]"></i></div><span class="text-white font-medium">Plus de ventes</span></li>
                <li class="flex items-center gap-3"><div class="w-10 h-10 rounded-full bg-[#FFC629]/20 flex items-center justify-center flex-shrink-0"><i class="fas fa-trophy text-[#FFC629]"></i></div><span class="text-white font-medium">Plus de succès</span></li>
            </ul>
        </div>
        <div class="lg:col-span-3 bg-[#00132B] p-8 md:p-12 flex items-center justify-center">
            <div class="text-center">
                <h2 class="font-heading text-4xl md:text-5xl font-bold text-[#FFC629] mb-3">Ensemble, vers 2027</h2>
                <p class="text-white text-lg">Construisons votre succès ensemble</p>
            </div>
        </div>
        <div class="lg:col-span-4 relative min-h-[280px] md:min-h-[320px]">
            <img src="<?php echo e(asset('images/lolison/WhatsApp Image 2026-10-23 at 13.14.36.jpeg')); ?>" alt="LOLI'SON GLOBAL Contact" class="absolute inset-0 w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-l from-[#031A35]/80 to-transparent"></div>
            <div class="absolute inset-0 flex items-center justify-center">
                <a href="<?php echo e(route('catalog')); ?>" class="inline-flex items-center px-8 py-4 bg-[#FFC629] text-[#031A35] text-lg font-bold hover:bg-[#ffb700] transition-all shadow-xl hover:shadow-2xl transform hover:scale-105">
                    <i class="fas fa-envelope mr-3"></i>Contactez-nous<i class="fas fa-arrow-right ml-3"></i>
                </a>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('front.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\FLORE\Desktop\LOLI'SON Group\Online_shop\resources\views/front/pages/home.blade.php ENDPATH**/ ?>