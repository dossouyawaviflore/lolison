@php
    $settings = \App\Models\Setting::first();
@endphp

<footer class="bg-[#101310] text-white mt-12">
    <div class="container-page py-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <img src="{{ asset('images/lolison/logo.jpeg') }}" alt="LOLI'SON GLOBAL" class="h-11 w-auto bg-white rounded-lg px-1.5 py-1">
                    <div>
                        <p class="font-heading text-xl font-bold"><span class="text-[#7ce39b]">LOLI'SON</span> GLOBAL</p>
                        <p class="text-xs text-gray-400">Santé, bien-être & parapharmacie</p>
                    </div>
                </div>
                <p class="text-gray-400 text-sm leading-relaxed">Votre boutique en ligne pour des produits fiables, avec un suivi de commande clair et un service client réactif.</p>
                <div class="flex gap-3 mt-5">
                    @if($settings?->facebook)<a href="{{ $settings->facebook }}" target="_blank" class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center hover:bg-[#079b3a] transition-colors" aria-label="Facebook"><i class="fab fa-facebook-f text-sm"></i></a>@endif
                    @if($settings?->instagram)<a href="{{ $settings->instagram }}" target="_blank" class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center hover:bg-[#079b3a] transition-colors" aria-label="Instagram"><i class="fab fa-instagram text-sm"></i></a>@endif
                    @if($settings?->linkedin)<a href="{{ $settings->linkedin }}" target="_blank" class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center hover:bg-[#079b3a] transition-colors" aria-label="LinkedIn"><i class="fab fa-linkedin-in text-sm"></i></a>@endif
                    @if($settings?->whatsapp)<a href="https://wa.me/{{ preg_replace('/\D+/', '', $settings->whatsapp) }}" target="_blank" class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center hover:bg-[#079b3a] transition-colors" aria-label="WhatsApp"><i class="fab fa-whatsapp text-sm"></i></a>@endif
                </div>
            </div>

            <div>
                <h4 class="font-heading text-lg font-semibold mb-4">Navigation</h4>
                <ul class="space-y-2 text-sm text-gray-300">
                    <li><a href="{{ route('home') }}" class="hover:text-[#7ce39b]">Accueil</a></li>
                    <li><a href="{{ route('home') }}#nos-solutions" class="hover:text-[#7ce39b]">Nos solutions</a></li>
                    <li><a href="{{ route('home') }}#nos-secteurs" class="hover:text-[#7ce39b]">Secteurs</a></li>
                    <li><a href="{{ route('home') }}#contact" class="hover:text-[#7ce39b]">Contact</a></li>
                    @auth
                        <li><a href="{{ route('orders.mine') }}" class="hover:text-[#7ce39b]">Mes commandes</a></li>
                    @endauth
                </ul>
                <a href="{{ route('catalog') }}" class="inline-flex items-center mt-4 px-4 py-2 rounded-lg bg-[#079b3a] text-white text-sm font-semibold hover:bg-[#057b2d]">
                    <i class="fas fa-store mr-2"></i>Boutique
                </a>
            </div>

            <div>
                <h4 class="font-heading text-lg font-semibold mb-4">Contact</h4>
                <ul class="space-y-2 text-sm text-gray-300">
                    @if($settings?->phone)<li class="flex gap-2"><i class="fas fa-phone text-[#7ce39b] mt-1"></i><span>{{ $settings->phone }}</span></li>@endif
                    @if($settings?->email)<li class="flex gap-2"><i class="fas fa-envelope text-[#7ce39b] mt-1"></i><span class="break-all">{{ $settings->email }}</span></li>@endif
                    @if($settings?->address)<li class="flex gap-2"><i class="fas fa-map-marker-alt text-[#7ce39b] mt-1"></i><span>{{ $settings->address }}</span></li>@endif
                </ul>
            </div>

            <div>
                <h4 class="font-heading text-lg font-semibold mb-4">Suivre ma commande</h4>
                <p class="text-sm text-gray-400 mb-3">Entrez votre numéro de commande pour suivre son état.</p>
                <form onsubmit="window.location='{{ url('suivi-commande') }}/' + encodeURIComponent(this.order.value.trim()); return false;" class="flex gap-2">
                    <input type="text" name="order" placeholder="CMD-XXXXXXXX" class="w-full rounded-lg bg-white/10 border border-white/15 text-white placeholder:text-gray-500 px-3 py-2.5 text-sm focus:border-[#7ce39b] focus:ring-[#7ce39b]">
                    <button type="submit" class="px-3 py-2.5 rounded-lg bg-[#079b3a] hover:bg-[#057b2d] text-white" aria-label="Suivre"><i class="fas fa-arrow-right"></i></button>
                </form>
            </div>
        </div>

        <div class="border-t border-white/10 mt-8 pt-6 text-sm text-gray-400 flex flex-col sm:flex-row gap-2 justify-between">
            <p>&copy; {{ date('Y') }} {{ $settings->site_name ?? "LOLI'SON GLOBAL" }}. Tous droits réservés.</p>
            <p>Paiement à la livraison / Mobile Money selon disponibilité.</p>
        </div>
    </div>
</footer>
