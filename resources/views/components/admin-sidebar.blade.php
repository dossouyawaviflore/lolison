<aside class="bg-[#101310] text-white w-64 flex-shrink-0 hidden lg:flex lg:flex-col">
    <div class="h-16 flex items-center px-5 border-b border-white/10">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 font-heading font-bold">
            <span class="w-9 h-9 rounded-lg bg-[#079b3a] text-white grid place-items-center">L</span>
            <span class="text-lg"><span class="text-[#7ce39b]">LOLI'SON</span> Admin</span>
        </a>
    </div>
    <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1 text-sm">
        @php
            $item = function($route, $pattern, $icon, $label) {
                $active = request()->routeIs($pattern);
                $classes = $active ? 'bg-white/10 text-[#7ce39b]' : 'text-gray-300 hover:bg-white/5 hover:text-white';
                return '<a href="'.route($route).'" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors '.$classes.'"><i class="fas '.$icon.' w-5 text-center"></i><span>'.$label.'</span></a>';
            };
        @endphp
        {!! $item('admin.dashboard','admin.dashboard*','fa-chart-pie','Tableau de bord') !!}
        {!! $item('admin.categories.index','admin.categories.*','fa-tags','Catégories') !!}
        {!! $item('admin.products.index','admin.products.*','fa-box','Produits') !!}
        {!! $item('admin.inventory.index','admin.inventory.*','fa-clipboard-list','Inventaire') !!}
        {!! $item('admin.stocks.index','admin.stocks.index','fa-warehouse','Stocks') !!}
        {!! $item('admin.batches.index','admin.batches.*','fa-layer-group','Lots & péremptions') !!}
        {!! $item('admin.stocks.movements','admin.stocks.movements','fa-history','Mouvements') !!}
        {!! $item('admin.orders.index','admin.orders.*','fa-shopping-cart','Commandes') !!}
        {!! $item('admin.users.index','admin.users.*','fa-users','Clients') !!}
        {!! $item('admin.banners.index','admin.banners.*','fa-images','Bannières') !!}
        <hr class="border-white/10 my-3">
        {!! $item('admin.settings.index','admin.settings.*','fa-cog','Paramètres') !!}
        <a href="{{ route('home') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-300 hover:bg-white/5 hover:text-white"><i class="fas fa-store w-5 text-center"></i><span>Voir la boutique</span></a>
    </nav>
</aside>
