<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'LOLI\'SON GLOBAL') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="font-sans antialiased bg-[#f5f8f5] text-[#101310]">
    @include('front.partials.header')

    <main class="min-h-screen">
        @isset($header)
            <div class="bg-white border-b border-[#e1e7e2]">
                <div class="container-page py-6">
                    {{ $header }}
                </div>
            </div>
        @endisset

        @if(session('success'))
            <div class="bg-[#e8f6eb] border-b border-[#cfe8d6]">
                <div class="max-w-7xl mx-auto px-4 py-3 flex items-center gap-2 text-[#057b2d]">
                    <i class="fas fa-check-circle"></i>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 border-b border-red-200">
                <div class="max-w-7xl mx-auto px-4 py-3 flex items-center gap-2 text-red-700">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif

        @if(session('warning'))
            <div class="bg-amber-50 border-b border-amber-200">
                <div class="max-w-7xl mx-auto px-4 py-3 flex items-center gap-2 text-amber-800">
                    <i class="fas fa-triangle-exclamation"></i>
                    <span>{{ session('warning') }}</span>
                </div>
            </div>
        @endif

        {{ $slot }}
    </main>

    @include('front.partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        window.csrfToken = '{{ csrf_token() }}';
        window.cartAddUrl = '{{ route("cart.add") }}';
        window.cartUpdateUrl = '{{ route("cart.update") }}';
        window.cartRemoveUrl = '{{ route("cart.remove") }}';
        window.cartCountUrl = '{{ route("cart.count") }}';
        window.loginUrl = '{{ route("login") }}';
        window.registerUrl = '{{ route("register") }}';
        window.isAuthenticated = {{ auth()->check() ? 'true' : 'false' }};
        window.currency = 'FCFA';
        window.lolisonRedirectToAuth = window.lolisonRedirectToAuth || function () {
            const target = window.location.pathname + window.location.search;
            window.location.href = window.loginUrl + '?redirect=' + encodeURIComponent(target);
        };
    </script>
    @stack('scripts')
</body>
</html>
