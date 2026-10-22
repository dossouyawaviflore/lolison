<header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-6">
    <div>
        <h1 class="text-lg font-semibold text-gray-800">@yield('page_title', 'Administration')</h1>
    </div>
    <div class="flex items-center gap-4">
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" class="relative text-gray-500 hover:text-gold transition-colors">
                <i class="fas fa-bell text-lg"></i>
                @if($unreadCount > 0)
                    <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center">{{ $unreadCount > 9 ? '9+' : $unreadCount }}</span>
                @endif
            </button>
            <div x-show="open" @click.outside="open = false" class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-lg border border-gray-200 py-2 z-50">
                <div class="px-4 py-2 border-b border-gray-100">
                    <p class="text-sm font-semibold text-gray-700">Notifications</p>
                </div>
                <div class="max-h-64 overflow-y-auto">
                    @forelse($unreadNotifications as $notification)
                        <a href="{{ $notification->link }}" class="block px-4 py-3 hover:bg-gray-50 transition-colors border-b border-gray-50 last:border-0">
                            <p class="text-sm text-gray-800">{{ $notification->message }}</p>
                            <p class="text-xs text-gray-400 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                        </a>
                    @empty
                        <p class="text-sm text-gray-500 text-center py-6">Aucune notification</p>
                    @endforelse
                </div>
                @if($unreadCount > 0)
                    <div class="border-t border-gray-100 px-4 py-2">
                        <form action="{{ route('admin.notifications.read') }}" method="POST">
                            @csrf
                            <button type="submit" class="text-xs text-gold hover:text-gold-hover font-medium">Marquer tout comme lu</button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
        <a href="{{ route('home') }}" target="_blank" class="text-gray-500 hover:text-gold transition-colors" title="Voir la boutique">
            <i class="fas fa-external-link-alt"></i>
        </a>
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" class="flex items-center gap-2 text-gray-700 hover:text-primary transition-colors">
                <div class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center text-sm font-semibold">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
                <span class="hidden sm:block text-sm">{{ auth()->user()->name }}</span>
                <i class="fas fa-chevron-down text-xs"></i>
            </button>
            <div x-show="open" @click.outside="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-1 z-50">
                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                    <i class="fas fa-user mr-2"></i>Mon profil
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                        <i class="fas fa-sign-out-alt mr-2"></i>Déconnexion
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
