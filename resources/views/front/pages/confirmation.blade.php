@extends('front.layouts.app')

@section('title', 'Commande confirmée')

@section('content')
<section class="py-10 md:py-16 bg-[#f5f8f5] min-h-screen">
    <div class="container-page">
        <div class="max-w-2xl mx-auto">
            <div class="text-center mb-8 animate-fade-up">
                <div class="w-20 h-20 rounded-full bg-[#e8f6eb] flex items-center justify-center mx-auto mb-5">
                    <i class="fas fa-check-circle text-4xl text-[#079b3a]"></i>
                </div>
                <h1 class="font-heading text-3xl font-bold text-[#101310] mb-2">Commande confirmée !</h1>
                <p class="text-[#667067]">Merci pour votre commande. Nous vous contacterons bientôt pour confirmer les détails.</p>
            </div>

            <div class="card p-6 mb-6 animate-fade-up">
                <div class="grid grid-cols-2 gap-5 text-sm">
                    <div>
                        <p class="text-[#667067]">Numéro de commande</p>
                        <p class="font-heading font-bold text-[#101310] text-lg">{{ $order->order_number }}</p>
                    </div>
                    <div>
                        <p class="text-[#667067]">Statut</p>
                        <span class="badge bg-amber-100 text-amber-800 mt-1"><i class="fas fa-clock"></i>En attente</span>
                    </div>
                    <div>
                        <p class="text-[#667067]">Date</p>
                        <p class="font-medium text-[#101310]">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-[#667067]">Total</p>
                        <p class="font-heading font-bold text-[#101310] text-lg">{{ number_format($order->total, 0, ',', ' ') }} FCFA</p>
                    </div>
                </div>
            </div>

            @if($order->payment)
                <div class="card p-6 mb-6">
                    <h3 class="font-heading text-lg font-semibold text-[#101310] mb-4">Détails du paiement</h3>
                    <div class="grid grid-cols-2 gap-5 text-sm">
                        <div>
                            <p class="text-[#667067]">Méthode</p>
                            <p class="font-medium text-[#101310]">{{ __('payment.' . $order->payment->method) }}</p>
                        </div>
                        <div>
                            <p class="text-[#667067]">Référence</p>
                            <p class="font-medium text-[#101310]">{{ $order->payment->reference }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <div class="card p-6 mb-8">
                <h3 class="font-heading text-lg font-semibold text-[#101310] mb-4">Articles commandés</h3>
                <div class="space-y-3">
                    @foreach($order->items as $item)
                        <div class="flex items-center justify-between text-sm">
                            <div>
                                <p class="font-medium text-[#101310]">{{ $item->product?->name ?? 'Produit' }}</p>
                                <p class="text-[#667067]">x{{ $item->quantity }}</p>
                            </div>
                            <p class="font-medium whitespace-nowrap">{{ number_format($item->total, 0, ',', ' ') }} FCFA</p>
                        </div>
                    @endforeach
                </div>
                <hr class="my-4 border-[#e1e7e2]">
                <div class="flex justify-between text-sm"><span class="text-[#667067]">Sous-total</span><span>{{ number_format($order->subtotal, 0, ',', ' ') }} FCFA</span></div>
                <div class="flex justify-between text-sm mt-1"><span class="text-[#667067]">Livraison</span><span>{{ number_format($order->shipping, 0, ',', ' ') }} FCFA</span></div>
                <hr class="my-3 border-[#e1e7e2]">
                <div class="flex justify-between"><span class="font-semibold text-[#101310]">Total</span><span class="font-heading font-bold text-[#101310] text-lg">{{ number_format($order->total, 0, ',', ' ') }} FCFA</span></div>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                <a href="{{ route('orders.track', $order->order_number) }}" class="btn-dark w-full sm:w-auto"><i class="fas fa-route"></i> Suivre ma commande</a>
                <a href="{{ route('home') }}" class="btn-primary w-full sm:w-auto"><i class="fas fa-home"></i> Retour à l'accueil</a>
                <a href="{{ route('catalog') }}" class="btn-outline w-full sm:w-auto"><i class="fas fa-shopping-bag"></i> Boutique</a>
            </div>
        </div>
    </div>
</section>
@endsection
