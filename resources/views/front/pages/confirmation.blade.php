@extends('front.layouts.app')

@section('title', 'Commande confirmée')

@section('content')
<section class="py-16">
    <div class="max-w-2xl mx-auto px-4 text-center">
        <div class="w-20 h-20 rounded-full bg-green-100 flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-check-circle text-4xl text-green-600"></i>
        </div>

        <h1 class="font-heading text-3xl font-bold text-primary mb-2">Commande confirmée !</h1>
        <p class="text-gray-500 mb-8">Merci pour votre commande. Nous vous contacterons bientôt pour confirmer les détails.</p>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 text-left mb-8">
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-gray-500">Numéro de commande</p>
                    <p class="font-heading font-bold text-primary text-lg">{{ $order->order_number }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Statut</p>
                    <span class="px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">En attente</span>
                </div>
                <div>
                    <p class="text-gray-500">Date</p>
                    <p class="font-medium">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Total</p>
                    <p class="font-heading font-bold text-primary">{{ number_format($order->total, 0, ',', ' ') }} FCFA</p>
                </div>
            </div>
        </div>

        @if($order->payment)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 text-left mb-8">
                <h3 class="font-heading text-lg font-semibold text-primary mb-4">Détails du paiement</h3>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-gray-500">Méthode</p>
                        <p class="font-medium">{{ __('payment.' . $order->payment->method) }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Référence</p>
                        <p class="font-medium">{{ $order->payment->reference }}</p>
                    </div>
                </div>
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 text-left mb-8">
            <h3 class="font-heading text-lg font-semibold text-primary mb-4">Articles commandés</h3>
            <div class="space-y-3">
                @foreach($order->items as $item)
                    <div class="flex items-center justify-between text-sm">
                        <div>
                            <p class="font-medium text-gray-800">{{ $item->product?->name ?? 'Produit' }}</p>
                            <p class="text-gray-500">x{{ $item->quantity }}</p>
                        </div>
                        <p class="font-medium">{{ number_format($item->total, 0, ',', ' ') }} FCFA</p>
                    </div>
                @endforeach
            </div>
            <hr class="my-3 border-gray-100">
            <div class="flex justify-between text-sm">
                <span class="text-gray-600">Sous-total</span>
                <span>{{ number_format($order->subtotal, 0, ',', ' ') }} FCFA</span>
            </div>
            <div class="flex justify-between text-sm mt-1">
                <span class="text-gray-600">Livraison</span>
                <span>{{ number_format($order->shipping, 0, ',', ' ') }} FCFA</span>
            </div>
            <hr class="my-3 border-gray-100">
            <div class="flex justify-between">
                <span class="font-semibold text-gray-800">Total</span>
                <span class="font-heading font-bold text-primary text-lg">{{ number_format($order->total, 0, ',', ' ') }} FCFA</span>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ route('home') }}" class="px-6 py-3 bg-gold text-primary font-semibold rounded-lg hover:bg-gold-hover transition-all text-sm">
                <i class="fas fa-home mr-2"></i>Retour à l'accueil
            </a>
            <a href="{{ route('catalog') }}" class="px-6 py-3 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-all text-sm">
                <i class="fas fa-shopping-bag mr-2"></i>Continuer mes achats
            </a>
        </div>
    </div>
</section>
@endsection
