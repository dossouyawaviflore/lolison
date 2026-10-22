@extends('front.layouts.app')

@section('title', 'Commander')

@section('content')
<section class="py-10">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-8">
            <a href="{{ route('home') }}" class="hover:text-gold transition-colors">Accueil</a>
            <i class="fas fa-chevron-right text-xs"></i>
            <a href="{{ route('cart.index') }}" class="hover:text-gold transition-colors">Panier</a>
            <i class="fas fa-chevron-right text-xs"></i>
            <span class="text-gray-800 font-medium">Commander</span>
        </div>

        <h1 class="font-heading text-3xl font-bold text-primary mb-8">Finaliser la commande</h1>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2">
                <form action="{{ route('checkout.process') }}" method="POST" id="checkoutForm">
                    @csrf
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
                        <h3 class="font-heading text-lg font-semibold text-primary mb-4">Informations de livraison</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="mb-4">
                                <label for="customer_name" class="block text-sm font-medium text-gray-700 mb-1">Nom complet <span class="text-red-500">*</span></label>
                                <input type="text" name="customer_name" id="customer_name" value="{{ old('customer_name', auth()->user()->name ?? '') }}" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-gold focus:ring-gold text-sm">
                                @error('customer_name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="customer_email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                <input type="email" name="customer_email" id="customer_email" value="{{ old('customer_email', auth()->user()->email ?? '') }}" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-gold focus:ring-gold text-sm">
                                @error('customer_email')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="customer_phone" class="block text-sm font-medium text-gray-700 mb-1">Téléphone <span class="text-red-500">*</span></label>
                                <div class="flex rounded-lg shadow-sm">
                                    <span class="inline-flex items-center px-3 rounded-l-lg border border-r-0 border-gray-300 bg-gray-50 text-gray-600 text-sm font-medium select-none">+228</span>
                                    <input type="text" name="customer_phone" id="customer_phone" value="{{ old('customer_phone', auth()->user()->phone ?? '') }}" required maxlength="8" pattern="[0-9]{8}" oninput="this.value=this.value.replace(/\D/g,'').slice(0,8)" class="flex-1 rounded-r-lg border-gray-300 shadow-sm focus:border-gold focus:ring-gold text-sm" placeholder="00 00 00 00">
                                </div>
                                @error('customer_phone')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="city" class="block text-sm font-medium text-gray-700 mb-1">Ville <span class="text-red-500">*</span></label>
                                <input type="text" name="city" id="city" value="{{ old('city') }}" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-gold focus:ring-gold text-sm">
                                @error('city')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="customer_address" class="block text-sm font-medium text-gray-700 mb-1">Adresse complète <span class="text-red-500">*</span></label>
                            <textarea name="customer_address" id="customer_address" rows="3" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-gold focus:ring-gold text-sm">{{ old('customer_address') }}</textarea>
                            @error('customer_address')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Notes (optionnel)</label>
                            <textarea name="notes" id="notes" rows="2" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-gold focus:ring-gold text-sm">{{ old('notes') }}</textarea>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <h3 class="font-heading text-lg font-semibold text-primary mb-4">Mode de paiement</h3>

                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                            <label class="relative">
                                <input type="radio" name="payment_method" value="cash" checked class="peer sr-only">
                                <div class="flex flex-col items-center gap-2 p-4 rounded-lg border-2 border-gray-200 cursor-pointer peer-checked:border-gold peer-checked:bg-gold/5 transition-all">
                                    <i class="fas fa-money-bill-wave text-2xl text-gray-600 peer-checked:text-gold"></i>
                                    <span class="text-sm font-medium text-gray-700 peer-checked:text-gold">Espèces</span>
                                </div>
                            </label>
                            <label class="relative">
                                <input type="radio" name="payment_method" value="tmoney" class="peer sr-only">
                                <div class="flex flex-col items-center gap-2 p-4 rounded-lg border-2 border-gray-200 cursor-pointer peer-checked:border-gold peer-checked:bg-gold/5 transition-all">
                                    <i class="fas fa-mobile-alt text-2xl text-gray-600 peer-checked:text-gold"></i>
                                    <span class="text-sm font-medium text-gray-700 peer-checked:text-gold">Tmoney</span>
                                </div>
                            </label>
                            <label class="relative">
                                <input type="radio" name="payment_method" value="flooz" class="peer sr-only">
                                <div class="flex flex-col items-center gap-2 p-4 rounded-lg border-2 border-gray-200 cursor-pointer peer-checked:border-gold peer-checked:bg-gold/5 transition-all">
                                    <i class="fas fa-mobile-alt text-2xl text-gray-600 peer-checked:text-gold"></i>
                                    <span class="text-sm font-medium text-gray-700 peer-checked:text-gold">Flooz</span>
                                </div>
                            </label>
                            <label class="relative">
                                <input type="radio" name="payment_method" value="card" class="peer sr-only">
                                <div class="flex flex-col items-center gap-2 p-4 rounded-lg border-2 border-gray-200 cursor-pointer peer-checked:border-gold peer-checked:bg-gold/5 transition-all">
                                    <i class="fas fa-credit-card text-2xl text-gray-600 peer-checked:text-gold"></i>
                                    <span class="text-sm font-medium text-gray-700 peer-checked:text-gold">Carte</span>
                                </div>
                            </label>
                        </div>
                        @error('payment_method')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="w-full mt-6 px-6 py-3 bg-gold text-primary font-semibold rounded-lg hover:bg-gold-hover transition-all text-sm">
                        <i class="fas fa-check mr-2"></i>Confirmer la commande
                    </button>
                </form>
            </div>

            <div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 sticky top-24">
                    <h3 class="font-heading text-lg font-semibold text-primary mb-4">Récapitulatif</h3>
                    <div class="space-y-4">
                        @foreach($cartItems as $item)
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-xl overflow-hidden bg-gray-50 flex-shrink-0 product-image-frame">
                                    @if($item['image'])
                                        <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center">
                                            <i class="fas fa-box text-gray-300 text-sm"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0 text-sm">
                                    <p class="font-medium text-gray-800 truncate">{{ $item['name'] }}</p>
                                    <p class="text-gray-500">x{{ $item['quantity'] }}</p>
                                </div>
                                <p class="text-sm font-medium">{{ number_format($item['total'], 0, ',', ' ') }} FCFA</p>
                            </div>
                        @endforeach
                    </div>

                    <hr class="my-4 border-gray-100">

                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Sous-total</span>
                            <span class="font-medium">{{ number_format($subtotal, 0, ',', ' ') }} FCFA</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Livraison</span>
                            <span class="font-medium">@if($shipping > 0){{ number_format($shipping, 0, ',', ' ') }} FCFA @else Gratuite @endif</span>
                        </div>
                        <hr class="border-gray-100">
                        <div class="flex justify-between text-base">
                            <span class="font-semibold text-gray-800">Total</span>
                            <span class="font-heading font-bold text-primary text-lg">{{ number_format($total, 0, ',', ' ') }} FCFA</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
