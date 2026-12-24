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
</head>
<body class="font-sans antialiased text-[#101310]">
    <div class="min-h-screen grid lg:grid-cols-2">
        {{-- Brand panel --}}
        <div class="hidden lg:flex relative bg-[#101310] text-white p-12 flex-col justify-between overflow-hidden">
            <div class="absolute -top-24 -right-24 w-72 h-72 rounded-full bg-[#079b3a]/20 blur-2xl"></div>
            <div class="absolute bottom-0 left-0 w-64 h-64 rounded-full bg-[#7ce39b]/10 blur-2xl"></div>

            <a href="{{ route('home') }}" class="relative flex items-center gap-3">
                <img src="{{ asset('images/lolison/logo.jpeg') }}" alt="LOLI'SON GLOBAL" class="h-12 w-auto bg-white rounded-lg px-2 py-1">
                <span class="font-heading text-xl font-bold"><span class="text-[#7ce39b]">LOLI'SON</span> GLOBAL</span>
            </a>

            <div class="relative">
                <h2 class="font-heading text-4xl font-bold leading-tight mb-4">Votre santé,<br><span class="text-[#7ce39b]">notre engagement.</span></h2>
                <p class="text-gray-300 max-w-sm">Accédez à votre espace pour suivre vos commandes et profiter d'une expérience d'achat simple et sécurisée.</p>
                <ul class="mt-8 space-y-3 text-sm text-gray-200">
                    <li class="flex items-center gap-3"><i class="fas fa-circle-check text-[#7ce39b]"></i> Des produits fiables et vérifiés</li>
                    <li class="flex items-center gap-3"><i class="fas fa-circle-check text-[#7ce39b]"></i> Un suivi de commande transparent</li>
                    <li class="flex items-center gap-3"><i class="fas fa-circle-check text-[#7ce39b]"></i> Un service client réactif</li>
                </ul>
            </div>

            <p class="relative text-xs text-gray-400">© {{ date('Y') }} LOLI'SON GLOBAL. Tous droits réservés.</p>
        </div>

        {{-- Form panel --}}
        <div class="flex flex-col justify-center items-center p-6 sm:p-10 bg-white">
            <div class="w-full max-w-md">
                <a href="{{ route('home') }}" class="lg:hidden flex items-center gap-2 justify-center mb-8">
                    <img src="{{ asset('images/lolison/logo.jpeg') }}" alt="LOLI'SON GLOBAL" class="h-10 w-auto">
                    <span class="font-heading text-lg font-bold text-[#101310]"><span class="text-[#079b3a]">LOLI'SON</span> GLOBAL</span>
                </a>

                {{ $slot }}

                <p class="text-center text-xs text-[#667067] mt-10">
                    <a href="{{ route('home') }}" class="link-quiet"><i class="fas fa-arrow-left mr-1"></i>Retour à la boutique</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
