@extends('front.layouts.app')

@section('title', 'Mes commandes')

@section('content')
<section class="py-10">
    <div class="max-w-5xl mx-auto px-4">
        <h1 class="font-heading text-3xl font-bold text-primary mb-6">Mes commandes</h1>
        <div class="space-y-4">
            @forelse($orders as $order)
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                        <div>
                            <p class="font-heading text-lg font-semibold text-primary">{{ $order->order_number }}</p>
                            <p class="text-sm text-gray-500">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-sm">{{ __('status.' . $order->status) }}</span>
                        <a href="{{ route('orders.track', $order->order_number) }}" class="px-4 py-2 bg-gold text-primary rounded-lg text-sm font-medium">Suivre</a>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                        <div><p class="text-gray-500">Total</p><p class="font-medium">{{ number_format($order->total, 0, ',', ' ') }} FCFA</p></div>
                        <div><p class="text-gray-500">Articles</p><p class="font-medium">{{ $order->items->sum('quantity') }}</p></div>
                        <div><p class="text-gray-500">Paiement</p><p class="font-medium">{{ $order->payment ? __('payment.' . $order->payment->method) : '-' }}</p></div>
                        <div><p class="text-gray-500">Statut paiement</p><p class="font-medium">{{ $order->payment ? __('payment_status.' . $order->payment->status) : '-' }}</p></div>
                    </div>
                </div>
            @empty
                <div class="text-center py-10 bg-white rounded-xl border border-gray-200">
                    <p class="text-gray-500">Aucune commande pour le moment.</p>
                    <a href="{{ route('catalog') }}" class="inline-flex mt-4 px-4 py-2 bg-gold text-primary rounded-lg">Voir la boutique</a>
                </div>
            @endforelse
        </div>
        <div class="mt-6">{{ $orders->links() }}</div>
    </div>
</section>
@endsection
