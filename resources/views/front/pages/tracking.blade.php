@extends('front.layouts.app')

@section('title', 'Suivi commande ' . $order->order_number)

@section('content')
<section class="py-10">
    <div class="max-w-4xl mx-auto px-4">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="font-heading text-3xl font-bold text-primary">Suivi de commande</h1>
                <p class="text-gray-500">Commande {{ $order->order_number }} • {{ $order->created_at->format('d/m/Y H:i') }}</p>
            </div>
            <span class="px-3 py-1 rounded-full bg-gold/10 text-primary">{{ __('status.' . $order->status) }}</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <x-admin-card title="Client" class="md:col-span-1">
                <p class="font-medium">{{ $order->customer_name }}</p>
                <p class="text-sm text-gray-500">{{ $order->customer_phone }}</p>
                <p class="text-sm text-gray-500">{{ $order->customer_email }}</p>
                <p class="text-sm text-gray-500 mt-2">{{ $order->customer_address }}, {{ $order->city }}</p>
            </x-admin-card>
            <x-admin-card title="Récapitulatif" class="md:col-span-2">
                <div class="flex justify-between text-sm mb-1"><span>Sous-total</span><span>{{ number_format($order->subtotal, 0, ',', ' ') }} FCFA</span></div>
                <div class="flex justify-between text-sm mb-1"><span>Livraison</span><span>{{ number_format($order->shipping, 0, ',', ' ') }} FCFA</span></div>
                <div class="flex justify-between font-semibold"><span>Total</span><span>{{ number_format($order->total, 0, ',', ' ') }} FCFA</span></div>
            </x-admin-card>
        </div>

        <x-admin-card title="Historique du suivi" icon="fas fa-route">
            <div class="space-y-4">
                @forelse($order->statusHistories as $history)
                    <div class="flex gap-4">
                        <div class="flex flex-col items-center">
                            <div class="w-3 h-3 rounded-full bg-gold"></div>
                            <div class="w-px flex-1 bg-gray-200"></div>
                        </div>
                        <div class="pb-4">
                            <p class="font-medium">{{ __('status.' . $history->to_status) }}</p>
                            <p class="text-sm text-gray-500">{{ $history->created_at->format('d/m/Y H:i') }} @if($history->user) • {{ $history->user->name }} @endif</p>
                            @if($history->note)<p class="text-sm text-gray-600 mt-1">{{ $history->note }}</p>@endif
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500">Aucun historique pour le moment.</p>
                @endforelse
            </div>
        </x-admin-card>
    </div>
</section>
@endsection
