@php
    $settings = \App\Models\Setting::first();
    $cartCount = app(\App\Services\CartService::class)->count();
@endphp

<header class="bg-white/95 backdrop-blur border-b border-[#e1e7e2] sticky top-0 z-50">
    <div class="container-page">
        <div class="min-h-[76px] py-3 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3 font-heading font-bold text-[#101310] leading-tight">
                <img src="{{ asset('images/lolison/logo.jpeg') }}" alt="LOLI'SON GLOBAL" class="h-11 w-auto rounded-lg">
                <span class="hidden sm:block">
                    <span class="block text-lg tracking-tight"><span class="text-[#079b3a]">LOLI'SON</span> GLOBAL</span>
                    <span class="block text-[10px] tracking-[2px] text-[#667067] font-sans font-semibold uppercase">Boutique santé & bien-être</span>
                </span>
            </a>

            <nav class="hidden lg:flex items-center gap-6 text-sm font-semibold">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-[#079b3a]' : 'text-[#101310] hover:text-[#079b3a]' }}">Accueil</a>
                <a href="{{ route('home') }}#nos-solutions" class="text-[#101310] hover:text-[#079b3a]">Nos solutions</a>
                <a href="{{ route('home') }}#nos-secteurs" class="text-[#101310] hover:text-[#079b3a]">Secteurs</a>
                <a href="{{ route('catalog') }}" class="{{ request()->routeIs('catalog','category.products','product.show','search') ? 'text-[#079b3a]' : 'text-[#101310] hover:text-[#079b3a]' }}">Boutique</a>
                <a href="{{ route('home') }}#contact" class="text-[#101310] hover:text-[#079b3a]">Contact</a>
            </nav>

            <div class="flex items-center gap-2 sm:gap-3">
                <form action="{{ route('search') }}" method="GET" class="hidden md:flex items-center bg-[#f5f8f5] border border-[#e1e7e2] rounded-xl overflow-hidden focus-within:border-[#079b3a]">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Rechercher un produit..." class="w-48 lg:w-64 bg-transparent px-3 py-2 text-sm focus:outline-none">
                    <button type="submit" class="px-3 py-2 text-[#667067] hover:text-[#079b3a]" aria-label="Rechercher"><i class="fas fa-search"></i></button>
                </form>

                <a href="{{ route('cart.index') }}" class="relative inline-flex items-center justify-center w-10 h-10 rounded-xl border border-[#e1e7e2] text-[#101310] hover:border-[#079b3a] hover:text-[#079b3a] transition-colors" title="Panier">
                    <i class="fas fa-shopping-bag"></i>
                    <span class="absolute -top-2 -right-2 bg-[#079b3a] text-white text-[11px] font-bold rounded-full min-w-5 h-5 px-1 flex items-center justify-center" id="cartCount">{{ $cartCount }}</span>
                </a>

                @auth
                    <div class="hidden sm:block relative" x-data="{ open: false }" @click.away="open = false">
                        <button type="button" @click="open = !open" class="inline-flex items-center gap-2 pl-1 pr-2 py-1 rounded-xl border border-[#e1e7e2] hover:border-[#079b3a] transition-colors">
                            <span class="w-8 h-8 rounded-lg bg-[#079b3a] text-white grid place-items-center text-sm font-bold">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                            <span class="text-sm font-semibold max-w-[8rem] truncate">{{ auth()->user()->name }}</span>
                            <i class="fas fa-chevron-down text-[10px] text-[#667067]"></i>
                        </button>
                        <div x-show="open" x-transition x-cloak class="absolute right-0 mt-2 w-56 bg-white border border-[#e1e7e2] rounded-xl shadow-lg py-2 text-sm">
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-2.5 hover:bg-[#f5f8f5]"><i class="fas fa-user w-4 text-[#667067]"></i>Mon compte</a>
                            <a href="{{ route('orders.mine') }}" class="flex items-center gap-3 px-4 py-2.5 hover:bg-[#f5f8f5]"><i class="fas fa-receipt w-4 text-[#667067]"></i>Mes commandes</a>
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 hover:bg-[#f5f8f5]"><i class="fas fa-gauge w-4 text-[#667067]"></i>Administration</a>
                            @endif
                            <hr class="my-1 border-[#e1e7e2]">
                            <form method="POST" action="{{ route('logout') }}">@csrf
                                <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 text-red-600 hover:bg-red-50"><i class="fas fa-right-from-bracket w-4"></i>Déconnexion</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center px-3 py-2 rounded-xl text-sm font-semibold text-[#101310] hover:text-[#079b3a]">Connexion</a>
                    <a href="{{ route('register') }}" class="hidden sm:inline-flex items-center px-4 py-2 rounded-xl bg-[#e8f6eb] text-[#057b2d] text-sm font-semibold hover:bg-[#d6efe0]">Créer un compte</a>
                @endauth

                <button type="button" class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-xl border border-[#e1e7e2]" onclick="document.getElementById('mobileMenu').classList.toggle('hidden')" aria-label="Menu">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>

        <div class="md:hidden pb-3">
            <form action="{{ route('search') }}" method="GET" class="flex items-center bg-[#f5f8f5] border border-[#e1e7e2] rounded-xl overflow-hidden">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Rechercher un produit..." class="flex-1 bg-transparent px-3 py-2 text-sm focus:outline-none">
                <button type="submit" class="px-3 py-2 text-[#667067]" aria-label="Rechercher"><i class="fas fa-search"></i></button>
            </form>
        </div>
    </div>

    <div id="mobileMenu" class="hidden lg:hidden border-t border-[#e1e7e2] bg-white">
        <div class="container-page py-4 space-y-1 text-sm font-medium">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg hover:bg-[#f5f8f5] hover:text-[#079b3a]">Accueil</a>
            <a href="{{ route('home') }}#nos-solutions" class="block px-3 py-2 rounded-lg hover:bg-[#f5f8f5] hover:text-[#079b3a]">Nos solutions</a>
            <a href="{{ route('home') }}#nos-secteurs" class="block px-3 py-2 rounded-lg hover:bg-[#f5f8f5] hover:text-[#079b3a]">Secteurs</a>
            <a href="{{ route('catalog') }}" class="block px-3 py-2 rounded-lg hover:bg-[#f5f8f5] hover:text-[#079b3a]">Boutique</a>
            <a href="{{ route('home') }}#contact" class="block px-3 py-2 rounded-lg hover:bg-[#f5f8f5] hover:text-[#079b3a]">Contact</a>
            <hr class="my-2 border-[#e1e7e2]">
            @auth
                <a href="{{ route('profile.edit') }}" class="block px-3 py-2 rounded-lg hover:bg-[#f5f8f5] hover:text-[#079b3a]">Mon compte</a>
                <a href="{{ route('orders.mine') }}" class="block px-3 py-2 rounded-lg hover:bg-[#f5f8f5] hover:text-[#079b3a]">Mes commandes</a>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg hover:bg-[#f5f8f5] hover:text-[#079b3a]">Administration</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="w-full text-left px-3 py-2 rounded-lg text-red-600 hover:bg-red-50">Déconnexion</button></form>
            @else
                <a href="{{ route('login') }}" class="block px-3 py-2 rounded-lg hover:bg-[#f5f8f5] hover:text-[#079b3a]">Connexion</a>
                <a href="{{ route('register') }}" class="block px-3 py-2 rounded-lg hover:bg-[#f5f8f5] hover:text-[#079b3a]">Créer un compte</a>
            @endauth
        </div>
    </div>
</header>
