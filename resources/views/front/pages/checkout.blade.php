@extends('front.layouts.app')

@section('title', 'Commander')

@section('content')
<section class="py-8 md:py-12 bg-[#f5f8f5] min-h-screen">
    <div class="container-page">
        <nav class="flex items-center gap-2 text-sm text-[#667067] mb-6">
            <a href="{{ route('home') }}" class="link-quiet">Accueil</a>
            <i class="fas fa-chevron-right text-[10px]"></i>
            <a href="{{ route('cart.index') }}" class="link-quiet">Panier</a>
            <i class="fas fa-chevron-right text-[10px]"></i>
            <span class="text-[#101310] font-semibold">Commander</span>
        </nav>

        <h1 class="section-title mb-8">Finaliser la commande</h1>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8">
            <div class="lg:col-span-2">
                <form action="{{ route('checkout.process') }}" method="POST" id="checkoutForm">
                    @csrf

                    @if($errors->any())
                        <div class="mb-5 rounded-xl bg-red-50 border border-red-200 text-red-700 px-4 py-3 text-sm">
                            <i class="fas fa-circle-exclamation mr-1"></i> Veuillez corriger les erreurs ci-dessous.
                        </div>
                    @endif

                    <div class="card card-pad mb-6">
                        <h3 class="font-heading text-lg font-semibold text-[#101310] mb-4 flex items-center gap-2"><i class="fas fa-truck text-[#079b3a]"></i> Informations de livraison</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="customer_name" class="label">Nom complet <span class="text-red-500">*</span></label>
                                <input type="text" name="customer_name" id="customer_name" value="{{ old('customer_name', auth()->user()->name ?? '') }}" required class="input">
                                @error('customer_name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label for="customer_email" class="label">Email</label>
                                <input type="email" name="customer_email" id="customer_email" value="{{ old('customer_email', auth()->user()->email ?? '') }}" class="input">
                                @error('customer_email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label for="customer_phone" class="label">Téléphone <span class="text-red-500">*</span></label>
                                <div class="flex">
                                    <span class="inline-flex items-center px-3 rounded-l-xl border border-r-0 border-[#e1e7e2] bg-[#f5f8f5] text-[#667067] text-sm font-semibold select-none">+228</span>
                                    <input type="text" name="customer_phone" id="customer_phone" value="{{ old('customer_phone', auth()->user()->phone ?? '') }}" required maxlength="8" pattern="[0-9]{8}" oninput="this.value=this.value.replace(/\D/g,'').slice(0,8)" class="input rounded-l-none" placeholder="00 00 00 00">
                                </div>
                                @error('customer_phone')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label for="city" class="label">Ville <span class="text-red-500">*</span></label>
                                <input type="text" name="city" id="city" value="{{ old('city', auth()->user()->city ?? '') }}" required class="input" placeholder="Lomé">
                                @error('city')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div class="mt-4">
                            <label for="customer_address" class="label">Adresse complète <span class="text-red-500">*</span></label>
                            <textarea name="customer_address" id="customer_address" rows="2" required class="input" placeholder="Quartier, rue, point de repère...">{{ old('customer_address', auth()->user()->address ?? '') }}</textarea>
                            @error('customer_address')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div class="mt-4">
                            <label for="notes" class="label">Notes (optionnel)</label>
                            <textarea name="notes" id="notes" rows="2" class="input" placeholder="Instructions de livraison...">{{ old('notes') }}</textarea>
                        </div>
                    </div>

                    <div class="card card-pad">
                        <h3 class="font-heading text-lg font-semibold text-[#101310] mb-4 flex items-center gap-2"><i class="fas fa-credit-card text-[#079b3a]"></i> Mode de paiement</h3>

                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                            @php
                                $methods = [
                                    'cash' => ['Espèces', 'fa-money-bill-wave'],
                                    'tmoney' => ['Tmoney', 'fa-mobile-screen'],
                                    'flooz' => ['Flooz', 'fa-mobile-screen-button'],
                                    'card' => ['Carte', 'fa-credit-card'],
                                ];
                            @endphp
                            @foreach($methods as $value => [$label, $icon])
                                <label class="relative cursor-pointer">
                                    <input type="radio" name="payment_method" value="{{ $value }}" {{ old('payment_method', 'cash') === $value ? 'checked' : '' }} class="peer sr-only">
                                    <div class="flex flex-col items-center gap-2 p-4 rounded-xl border-2 border-[#e1e7e2] transition-all peer-checked:border-[#079b3a] peer-checked:bg-[#e8f6eb] peer-focus-visible:ring-2 peer-focus-visible:ring-[#079b3a]">
                                        <i class="fas {{ $icon }} text-xl text-[#667067] peer-checked:text-[#079b3a]"></i>
                                        <span class="text-sm font-semibold text-[#667067]">{{ $label }}</span>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                        @error('payment_method')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <button type="submit" class="btn-primary w-full mt-6 btn-lg">
                        <i class="fas fa-check"></i> Confirmer la commande
                    </button>
                    <p class="text-xs text-[#667067] text-center mt-3"><i class="fas fa-shield-halved mr-1"></i>Vos informations restent confidentielles.</p>
                </form>
            </div>

            <div>
                <div class="card p-6 lg:sticky lg:top-24">
                    <h3 class="font-heading text-lg font-semibold text-[#101310] mb-4">Récapitulatif</h3>
                    <div class="space-y-3">
                        @foreach($cartItems as $item)
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-lg overflow-hidden bg-[#f5f8f5] flex-shrink-0">
                                    @if($item['image'])
                                        <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center"><i class="fas fa-box text-gray-300 text-sm"></i></div>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0 text-sm">
                                    <p class="font-medium text-[#101310] truncate">{{ $item['name'] }}</p>
                                    <p class="text-[#667067]">x{{ $item['quantity'] }}</p>
                                </div>
                                <p class="text-sm font-semibold whitespace-nowrap">{{ number_format($item['total'], 0, ',', ' ') }} FCFA</p>
                            </div>
                        @endforeach
                    </div>

                    <hr class="my-4 border-[#e1e7e2]">

                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-[#667067]">Sous-total</span>
                            <span class="font-medium">{{ number_format($subtotal, 0, ',', ' ') }} FCFA</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-[#667067]">Livraison</span>
                            <span class="font-medium">@if($shipping > 0){{ number_format($shipping, 0, ',', ' ') }} FCFA @else Gratuite @endif</span>
                        </div>
                        <hr class="border-[#e1e7e2]">
                        <div class="flex justify-between text-base">
                            <span class="font-semibold text-[#101310]">Total</span>
                            <span class="font-heading font-bold text-[#101310] text-xl">{{ number_format($total, 0, ',', ' ') }} FCFA</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
