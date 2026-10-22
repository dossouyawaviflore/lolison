<aside x-data="{ open: true }" class="bg-primary text-white w-64 flex-shrink-0 hidden lg:flex flex-col">
    <div class="h-16 flex items-center justify-center border-b border-white/10">
        <a href="{{ route('admin.dashboard') }}" class="text-xl font-heading font-bold text-gold">
            {{ config('app.name') }}
        </a>
    </div>
    <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-white/10 text-gold' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
            <i class="fas fa-chart-pie w-5 text-center"></i>
            <span>Tableau de bord</span>
        </a>
        <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors duration-200 {{ request()->routeIs('admin.categories.*') ? 'bg-white/10 text-gold' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
            <i class="fas fa-tags w-5 text-center"></i>
            <span>Catégories</span>
        </a>
        <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors duration-200 {{ request()->routeIs('admin.products.*') ? 'bg-white/10 text-gold' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
            <i class="fas fa-box w-5 text-center"></i>
            <span>Produits</span>
        </a>
        <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors duration-200 {{ request()->routeIs('admin.orders.*') ? 'bg-white/10 text-gold' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
            <i class="fas fa-shopping-cart w-5 text-center"></i>
            <span>Commandes</span>
        </a>
        <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors duration-200 {{ request()->routeIs('admin.users.*') ? 'bg-white/10 text-gold' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
            <i class="fas fa-users w-5 text-center"></i>
            <span>Utilisateurs</span>
        </a>
        <a href="{{ route('admin.banners.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors duration-200 {{ request()->routeIs('admin.banners.*') ? 'bg-white/10 text-gold' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
            <i class="fas fa-images w-5 text-center"></i>
            <span>Bannières</span>
        </a>
        <hr class="border-white/10 my-4">
        <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors duration-200 {{ request()->routeIs('admin.settings.*') ? 'bg-white/10 text-gold' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
            <i class="fas fa-cog w-5 text-center"></i>
            <span>Paramètres</span>
        </a>
    </nav>
</aside>
