@extends('front.layouts.app')

@section('title', 'Accueil - LOLI\'SON GLOBAL')

@section('content')
{{-- SECTION 1: HERO BANNER AVEC CARROUSEL --}}
<section class="relative overflow-hidden" x-data="{ current: 0, slides: 3 }" x-init="setInterval(() => { current = (current + 1) % slides }, 6000)">
    <div class="relative h-[320px] sm:h-[380px] md:h-[420px] lg:h-[460px]">
        <div x-show="current === 0" x-transition:enter="transition ease-out duration-700" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-500" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="absolute inset-0">
            <img src="{{ asset('images/lolison/WhatsApp Image 2026-10-23 at 13.14.36.jpeg') }}" alt="LOLI'SON GLOBAL" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-[#101310] via-[#101310]/90 to-transparent"></div>
            <div class="absolute inset-0">
                <div class="max-w-7xl mx-auto px-4 h-full flex flex-col justify-center">
                    <div class="max-w-3xl">
                        <div class="flex items-center gap-3 mb-6">
                            <img src="{{ asset('images/lolison/logo.jpeg') }}" alt="LOLI'SON GLOBAL Logo" class="h-12 w-auto bg-white rounded px-2 py-1">
                            <div>
                                <div class="text-white font-bold text-lg leading-tight">LOLI'SON GLOBAL</div>
                                <div class="text-gray-300 text-xs">Représentation Commerciale & Développement de Marchés</div>
                            </div>
                        </div>
                        <h1 class="font-heading text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold leading-tight mb-4">
                            <span class="text-white">Vous avez le produit.<br></span>
                            <span class="text-[#7ce39b]">Nous construisons le marché.</span>
                        </h1>
                        <div class="flex flex-wrap items-center gap-3 text-white text-sm md:text-base mb-6">
                            <span>Représentation</span><span class="text-[#7ce39b]">|</span>
                            <span>Force de vente</span><span class="text-[#7ce39b]">|</span>
                            <span>Formation</span><span class="text-[#7ce39b]">|</span>
                            <span>Market Entry</span>
                        </div>
                        <p class="hidden md:block absolute top-8 right-8 text-white/90 italic text-sm">« Ensemble, ouvrons de nouveaux horizons ! »</p>
                    </div>
                </div>
            </div>
        </div>
        <div x-show="current === 1" x-transition:enter="transition ease-out duration-700" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-500" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="absolute inset-0">
            <img src="{{ asset('images/lolison/WhatsApp Image 2026-10-23 at 13.14.37.jpeg') }}" alt="LOLI'SON GLOBAL" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-[#101310] via-[#101310]/90 to-transparent"></div>
            <div class="absolute inset-0">
                <div class="max-w-7xl mx-auto px-4 h-full flex flex-col justify-center">
                    <div class="max-w-3xl">
                        <div class="flex items-center gap-3 mb-6">
                            <img src="{{ asset('images/lolison/logo.jpeg') }}" alt="LOLI'SON GLOBAL Logo" class="h-12 w-auto bg-white rounded px-2 py-1">
                            <div>
                                <div class="text-white font-bold text-lg leading-tight">LOLI'SON GLOBAL</div>
                                <div class="text-gray-300 text-xs">Représentation Commerciale & Développement de Marchés</div>
                            </div>
                        </div>
                        <h1 class="font-heading text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold leading-tight mb-4">
                            <span class="text-white">Force de vente externalisée.<br></span>
                            <span class="text-[#7ce39b]">Résultats garantis.</span>
                        </h1>
                        <div class="flex flex-wrap items-center gap-3 text-white text-sm md:text-base mb-6">
                            <span>Représentation</span><span class="text-[#7ce39b]">|</span>
                            <span>Force de vente</span><span class="text-[#7ce39b]">|</span>
                            <span>Formation</span><span class="text-[#7ce39b]">|</span>
                            <span>Market Entry</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div x-show="current === 2" x-transition:enter="transition ease-out duration-700" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-500" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="absolute inset-0">
            <img src="{{ asset('images/lolison/WhatsApp Image 2026-10-23 at 13.14.37 (1).jpeg') }}" alt="LOLI'SON GLOBAL" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-[#101310] via-[#101310]/90 to-transparent"></div>
            <div class="absolute inset-0">
                <div class="max-w-7xl mx-auto px-4 h-full flex flex-col justify-center">
                    <div class="max-w-3xl">
                        <div class="flex items-center gap-3 mb-6">
                            <img src="{{ asset('images/lolison/logo.jpeg') }}" alt="LOLI'SON GLOBAL Logo" class="h-12 w-auto bg-white rounded px-2 py-1">
                            <div>
                                <div class="text-white font-bold text-lg leading-tight">LOLI'SON GLOBAL</div>
                                <div class="text-gray-300 text-xs">Représentation Commerciale & Développement de Marchés</div>
                            </div>
                        </div>
                        <h1 class="font-heading text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold leading-tight mb-4">
                            <span class="text-white">Ouvrir l'Afrique de l'Ouest<br></span>
                            <span class="text-[#7ce39b]">à votre marque.</span>
                        </h1>
                        <div class="flex flex-wrap items-center gap-3 text-white text-sm md:text-base mb-6">
                            <span>Représentation</span><span class="text-[#7ce39b]">|</span>
                            <span>Force de vente</span><span class="text-[#7ce39b]">|</span>
                            <span>Formation</span><span class="text-[#7ce39b]">|</span>
                            <span>Market Entry</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <button @click="current = (current - 1 + slides) % slides" class="absolute left-2 md:left-4 top-1/2 -translate-y-1/2 w-10 h-10 md:w-12 md:h-12 rounded-full bg-black/40 backdrop-blur text-white flex items-center justify-center hover:bg-[#079b3a] hover:text-white transition-all z-10">
        <i class="fas fa-chevron-left"></i>
    </button>
    <button @click="current = (current + 1) % slides" class="absolute right-2 md:right-4 top-1/2 -translate-y-1/2 w-10 h-10 md:w-12 md:h-12 rounded-full bg-black/40 backdrop-blur text-white flex items-center justify-center hover:bg-[#079b3a] hover:text-white transition-all z-10">
        <i class="fas fa-chevron-right"></i>
    </button>
    <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2 z-10">
        <button @click="current = 0" class="w-3 h-3 rounded-full transition-all" :class="current === 0 ? 'bg-[#079b3a] w-8' : 'bg-white/60 hover:bg-white'"></button>
        <button @click="current = 1" class="w-3 h-3 rounded-full transition-all" :class="current === 1 ? 'bg-[#079b3a] w-8' : 'bg-white/60 hover:bg-white'"></button>
        <button @click="current = 2" class="w-3 h-3 rounded-full transition-all" :class="current === 2 ? 'bg-[#079b3a] w-8' : 'bg-white/60 hover:bg-white'"></button>
    </div>
</section>

<section id="nos-solutions" class="py-12 md:py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-stretch">
            <div class="lg:col-span-4 bg-[#101310] p-8 md:p-10 flex flex-col justify-center relative overflow-hidden">
                <div class="relative z-10">
                    <img src="{{ asset('images/lolison/logo.jpeg') }}" alt="LOLI'SON GLOBAL" class="h-14 w-auto bg-white rounded px-3 py-1 mb-6">
                    <h2 class="font-heading text-3xl md:text-4xl font-bold text-white mb-4 tracking-wide">NOS SOLUTIONS</h2>
                    <p class="text-gray-300 mb-6 leading-relaxed">Des solutions sur-mesure pour accélérer votre développement commercial en Afrique de l'Ouest et au-delà.</p>
                    <a href="{{ route('catalog') }}" class="inline-flex items-center px-6 py-3 bg-[#079b3a] text-white font-semibold hover:bg-[#057b2d] transition-all">Découvrir nos solutions<i class="fas fa-arrow-right ml-2"></i></a>
                </div>
                <div class="absolute top-0 right-0 w-32 h-32 bg-[#079b3a]/10 -rotate-12 translate-x-8 -translate-y-8"></div>
            </div>
            <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-4 md:gap-6">
                <div class="group relative overflow-hidden h-64 md:h-72 shadow-lg hover:shadow-xl transition-all" style="clip-path: polygon(0 0, calc(100% - 20px) 0, 100% 20px, 100% 100%, 0 100%);">
                    <img src="{{ asset('images/lolison/WhatsApp Image 2026-10-23 at 00.49.57.jpeg') }}" alt="Représentation" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#101310] via-[#101310]/60 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-5">
                        <div class="flex items-center gap-2 mb-2">
                            <div class="w-10 h-10 rounded-full bg-[#079b3a] flex items-center justify-center"><i class="fas fa-handshake text-white"></i></div>
                            <h3 class="font-heading text-xl font-bold text-white tracking-wide">REPRESENTATION</h3>
                        </div>
                        <p class="text-gray-200 text-sm">Représentation commerciale à votre image sur les marchés cibles</p>
                    </div>
                </div>
                <div class="group relative overflow-hidden h-64 md:h-72 shadow-lg hover:shadow-xl transition-all" style="clip-path: polygon(0 0, calc(100% - 20px) 0, 100% 20px, 100% 100%, 0 100%);">
                    <img src="{{ asset('images/lolison/WhatsApp Image 2026-10-23 at 13.14.36 (1).jpeg') }}" alt="Force de vente" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#101310] via-[#101310]/60 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-5">
                        <div class="flex items-center gap-2 mb-2">
                            <div class="w-10 h-10 rounded-full bg-[#079b3a] flex items-center justify-center"><i class="fas fa-users text-white"></i></div>
                            <h3 class="font-heading text-xl font-bold text-white tracking-wide">SALES FORCE</h3>
                        </div>
                        <p class="text-gray-200 text-sm">Force de vente externalisée performante et opérationnelle</p>
                    </div>
                </div>
                <div class="group relative overflow-hidden h-64 md:h-72 shadow-lg hover:shadow-xl transition-all" style="clip-path: polygon(0 0, calc(100% - 20px) 0, 100% 20px, 100% 100%, 0 100%);">
                    <img src="{{ asset('images/lolison/WhatsApp Image 2026-10-23 at 13.14.37 (2).jpeg') }}" alt="Academy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#101310] via-[#101310]/60 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-5">
                        <div class="flex items-center gap-2 mb-2">
                            <div class="w-10 h-10 rounded-full bg-[#079b3a] flex items-center justify-center"><i class="fas fa-graduation-cap text-white"></i></div>
                            <h3 class="font-heading text-xl font-bold text-white tracking-wide">ACADEMY</h3>
                        </div>
                        <p class="text-gray-200 text-sm">Formation et renforcement des capacités commerciales</p>
                    </div>
                </div>
                <div class="group relative overflow-hidden h-64 md:h-72 shadow-lg hover:shadow-xl transition-all" style="clip-path: polygon(0 0, calc(100% - 20px) 0, 100% 20px, 100% 100%, 0 100%);">
                    <img src="{{ asset('images/lolison/WhatsApp Image 2026-10-24 at 11.28.33.jpeg') }}" alt="Market Entry" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#101310] via-[#101310]/60 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-5">
                        <div class="flex items-center gap-2 mb-2">
                            <div class="w-10 h-10 rounded-full bg-[#079b3a] flex items-center justify-center"><i class="fas fa-globe-africa text-white"></i></div>
                            <h3 class="font-heading text-xl font-bold text-white tracking-wide">MARKET ENTRY</h3>
                        </div>
                        <p class="text-gray-200 text-sm">Accès et développement des marchés en Afrique de l'Ouest</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="nos-secteurs" class="py-12 md:py-16 bg-[#f5f8f5]">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-stretch">
            <div class="lg:col-span-4 bg-[#101310] p-8 md:p-10 flex flex-col justify-center relative overflow-hidden">
                <div class="relative z-10">
                    <img src="{{ asset('images/lolison/logo.jpeg') }}" alt="LOLI'SON GLOBAL" class="h-14 w-auto bg-white rounded px-3 py-1 mb-6">
                    <h2 class="font-heading text-3xl md:text-4xl font-bold text-white mb-4 tracking-wide">NOS SECTEURS PRIORITAIRES</h2>
                    <p class="text-gray-300 leading-relaxed">Des secteurs porteurs, pour un impact durable.</p>
                </div>
                <div class="absolute bottom-0 left-0 w-40 h-40 bg-[#079b3a]/10 rotate-45 -translate-x-16 translate-y-16"></div>
            </div>
            <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-4 md:gap-6">
                <div class="group relative overflow-hidden h-56 md:h-64 shadow-lg hover:shadow-xl transition-all" style="clip-path: polygon(0 0, calc(100% - 16px) 0, 100% 16px, 100% 100%, 0 100%);">
                    <img src="{{ asset('images/lolison/WhatsApp Image 2026-10-23 at 00.49.57 (1).jpeg') }}" alt="Cosmétique" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#101310]/90 via-[#101310]/50 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-5">
                        <div class="flex items-center justify-between">
                            <h3 class="font-heading text-xl font-bold text-white tracking-wide">COSMÉTIQUE</h3>
                            <div class="w-10 h-10 rounded-full bg-[#079b3a] flex items-center justify-center"><i class="fas fa-spray-can text-white"></i></div>
                        </div>
                    </div>
                </div>
                <div class="group relative overflow-hidden h-56 md:h-64 shadow-lg hover:shadow-xl transition-all" style="clip-path: polygon(0 0, calc(100% - 16px) 0, 100% 16px, 100% 100%, 0 100%);">
                    <img src="{{ asset('images/lolison/WhatsApp Image 2026-10-23 at 13.14.37 (1).jpeg') }}" alt="Santé Médical" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#101310]/90 via-[#101310]/50 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-5">
                        <div class="flex items-center justify-between">
                            <h3 class="font-heading text-xl font-bold text-white tracking-wide">SANTÉ / MÉDICAL</h3>
                            <div class="w-10 h-10 rounded-full bg-[#079b3a] flex items-center justify-center"><i class="fas fa-medkit text-white"></i></div>
                        </div>
                    </div>
                </div>
                <div class="group relative overflow-hidden h-56 md:h-64 shadow-lg hover:shadow-xl transition-all" style="clip-path: polygon(0 0, calc(100% - 16px) 0, 100% 16px, 100% 100%, 0 100%);">
                    <img src="{{ asset('images/lolison/WhatsApp Image 2026-10-23 at 13.14.36.jpeg') }}" alt="Agroalimentaire" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#101310]/90 via-[#101310]/50 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-5">
                        <div class="flex items-center justify-between">
                            <h3 class="font-heading text-xl font-bold text-white tracking-wide">AGROALIMENTAIRE</h3>
                            <div class="w-10 h-10 rounded-full bg-[#079b3a] flex items-center justify-center"><i class="fas fa-apple-alt text-white"></i></div>
                        </div>
                    </div>
                </div>
                <div class="group relative overflow-hidden h-56 md:h-64 shadow-lg hover:shadow-xl transition-all" style="clip-path: polygon(0 0, calc(100% - 16px) 0, 100% 16px, 100% 100%, 0 100%);">
                    <img src="{{ asset('images/lolison/WhatsApp Image 2026-10-23 at 13.14.37.jpeg') }}" alt="Services B2B" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#101310]/90 via-[#101310]/50 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-5">
                        <div class="flex items-center justify-between">
                            <h3 class="font-heading text-xl font-bold text-white tracking-wide">SERVICES B2B</h3>
                            <div class="w-10 h-10 rounded-full bg-[#079b3a] flex items-center justify-center"><i class="fas fa-briefcase text-white"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="relative overflow-hidden">
    <div class="grid grid-cols-1 lg:grid-cols-12">
        <div class="lg:col-span-5 bg-[#101310] p-8 md:p-12 flex flex-col justify-center">
            <div class="mb-8">
                <img src="{{ asset('images/lolison/logo.jpeg') }}" alt="LOLI'SON GLOBAL" class="h-16 w-auto bg-white rounded px-3 py-1 mb-4">
                <p class="text-gray-300 text-sm">Représentation Commerciale | Force de Vente | Formation | Market Entry</p>
            </div>
            <ul class="space-y-4 mb-8">
                <li class="flex items-center gap-3"><div class="w-10 h-10 rounded-full bg-[#079b3a]/20 flex items-center justify-center flex-shrink-0"><i class="fas fa-eye text-[#7ce39b]"></i></div><span class="text-white font-medium">Plus de visibilité</span></li>
                <li class="flex items-center gap-3"><div class="w-10 h-10 rounded-full bg-[#079b3a]/20 flex items-center justify-center flex-shrink-0"><i class="fas fa-handshake text-[#7ce39b]"></i></div><span class="text-white font-medium">Plus de partenariats</span></li>
                <li class="flex items-center gap-3"><div class="w-10 h-10 rounded-full bg-[#079b3a]/20 flex items-center justify-center flex-shrink-0"><i class="fas fa-chart-line text-[#7ce39b]"></i></div><span class="text-white font-medium">Plus de ventes</span></li>
                <li class="flex items-center gap-3"><div class="w-10 h-10 rounded-full bg-[#079b3a]/20 flex items-center justify-center flex-shrink-0"><i class="fas fa-trophy text-[#7ce39b]"></i></div><span class="text-white font-medium">Plus de succès</span></li>
            </ul>
        </div>
        <div class="lg:col-span-3 bg-[#0b0e0b] p-8 md:p-12 flex items-center justify-center">
            <div class="text-center">
                <h2 class="font-heading text-4xl md:text-5xl font-bold text-[#7ce39b] mb-3">Ensemble, vers 2027</h2>
                <p class="text-white text-lg">Construisons votre succès ensemble</p>
            </div>
        </div>
        <div class="lg:col-span-4 relative min-h-[280px] md:min-h-[320px]">
            <img src="{{ asset('images/lolison/WhatsApp Image 2026-10-23 at 13.14.36.jpeg') }}" alt="LOLI'SON GLOBAL Contact" class="absolute inset-0 w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-l from-[#101310]/80 to-transparent"></div>
            <div class="absolute inset-0 flex items-center justify-center">
                <a href="#contact" class="inline-flex items-center px-8 py-4 bg-[#079b3a] text-white text-lg font-bold hover:bg-[#057b2d] transition-all shadow-xl hover:shadow-2xl transform hover:scale-105">
                    <i class="fas fa-envelope mr-3"></i>Contactez-nous<i class="fas fa-arrow-right ml-3"></i>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- SECTION BOUTIQUE : simple bouton vers la boutique --}}
<section id="boutique" class="py-14 bg-[#f5f8f5] border-y border-[#e1e7e2]">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <p class="text-[#079b3a] text-xs font-extrabold tracking-[2px] uppercase">Notre boutique en ligne</p>
        <h2 class="font-heading text-3xl md:text-4xl font-bold text-[#101310] mt-3">Vous souhaitez découvrir nos produits ?</h2>
        <p class="text-[#667067] max-w-2xl mx-auto mt-3">Retrouvez les produits disponibles, consultez leurs informations et découvrez les possibilités de commande directement sur notre boutique virtuelle.</p>
        <a href="{{ route('catalog') }}" class="inline-flex items-center mt-8 px-8 py-4 bg-[#079b3a] text-white text-lg font-bold rounded-lg hover:bg-[#057b2d] transition-all shadow-lg hover:shadow-xl transform hover:scale-105">
            <i class="fas fa-store mr-3"></i>Accéder à la boutique<i class="fas fa-arrow-right ml-3"></i>
        </a>
    </div>
</section>

{{-- SECTION CONTACT : formulaire rapide --}}
<section id="contact" class="py-14 bg-[#101310] text-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <p class="text-[#7ce39b] text-xs font-extrabold tracking-[2px] uppercase">Contact</p>
            <h2 class="font-heading text-3xl md:text-4xl font-bold text-white mt-3">Envoyez-nous un message rapide.</h2>
            <p class="text-gray-300 mt-3">Une question ? Écrivez-nous, nous vous répondrons rapidement.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-1 space-y-4">
                @if($settings?->phone)
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-full bg-[#079b3a]/20 flex items-center justify-center flex-shrink-0"><i class="fas fa-phone text-[#7ce39b]"></i></div>
                        <div><p class="text-xs uppercase tracking-wider text-[#7ce39b] font-bold">Téléphone</p><p class="text-white">{{ $settings->phone }}</p></div>
                    </div>
                @endif
                @if($settings?->email)
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-full bg-[#079b3a]/20 flex items-center justify-center flex-shrink-0"><i class="fas fa-envelope text-[#7ce39b]"></i></div>
                        <div><p class="text-xs uppercase tracking-wider text-[#7ce39b] font-bold">Email</p><p class="text-white break-all">{{ $settings->email }}</p></div>
                    </div>
                @endif
                @if($settings?->whatsapp)
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-full bg-[#079b3a]/20 flex items-center justify-center flex-shrink-0"><i class="fab fa-whatsapp text-[#7ce39b]"></i></div>
                        <div><p class="text-xs uppercase tracking-wider text-[#7ce39b] font-bold">WhatsApp</p><a href="https://wa.me/{{ preg_replace('/\D+/', '', $settings->whatsapp) }}" target="_blank" class="text-white hover:text-[#7ce39b]">{{ $settings->whatsapp }}</a></div>
                    </div>
                @endif
                @if($settings?->address)
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-full bg-[#079b3a]/20 flex items-center justify-center flex-shrink-0"><i class="fas fa-map-marker-alt text-[#7ce39b]"></i></div>
                        <div><p class="text-xs uppercase tracking-wider text-[#7ce39b] font-bold">Adresse</p><p class="text-white">{{ $settings->address }}</p></div>
                    </div>
                @endif
            </div>

            <div class="lg:col-span-2">
                <form action="{{ route('contact.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-bold mb-1">Votre nom</label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="Ex. : Jean Dupont" class="w-full rounded-lg bg-[#1a1e1a] border border-[#353a35] text-white px-4 py-3 text-sm focus:border-[#079b3a] focus:ring-[#079b3a]">
                        @error('name')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-1">Votre email</label>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="vous@exemple.com" class="w-full rounded-lg bg-[#1a1e1a] border border-[#353a35] text-white px-4 py-3 text-sm focus:border-[#079b3a] focus:ring-[#079b3a]">
                        @error('email')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-bold mb-1">Votre message</label>
                        <textarea name="message" rows="5" required placeholder="Expliquez-nous votre besoin..." class="w-full rounded-lg bg-[#1a1e1a] border border-[#353a35] text-white px-4 py-3 text-sm focus:border-[#079b3a] focus:ring-[#079b3a] resize-y">{{ old('message') }}</textarea>
                        @error('message')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <button type="submit" class="inline-flex items-center px-8 py-3 bg-[#079b3a] text-white font-bold rounded-lg hover:bg-[#057b2d] transition-all">
                            <i class="fas fa-paper-plane mr-2"></i>Envoyer le message
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
