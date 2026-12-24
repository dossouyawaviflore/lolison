@extends('front.layouts.app')

@section('title', 'Suivi commande ' . $order->order_number)

@php
    $statusColors = [
        'pending' => 'bg-amber-100 text-amber-800',
        'confirmed' => 'bg-sky-100 text-sky-800',
        'processing' => 'bg-indigo-100 text-indigo-800',
        'preparation' => 'bg-indigo-100 text-indigo-800',
        'shipped' => 'bg-violet-100 text-violet-800',
        'delivered' => 'bg-emerald-100 text-emerald-800',
        'cancelled' => 'bg-red-100 text-red-700',
    ];
@endphp

@section('content')
<section class="py-8 md:py-12 bg-[#f5f8f5] min-h-screen">
    <div class="container-page">
        <nav class="flex items-center gap-2 text-sm text-[#667067] mb-6">
            <a href="{{ route('home') }}" class="link-quiet">Accueil</a>
            <i class="fas fa-chevron-right text-[10px]"></i>
            <span class="text-[#101310] font-semibold">Suivi de commande</span>
        </nav>

        <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="section-title">Suivi de commande</h1>
                <p class="text-[#667067] mt-1">{{ $order->order_number }} · {{ $order->created_at->format('d/m/Y H:i') }}</p>
            </div>
            <span class="badge {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-700' }} text-sm px-4 py-2">
                <i class="fas fa-circle text-[8px]"></i>{{ __('status.' . $order->status) }}
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <div class="card p-6">
                <h3 class="font-heading text-lg font-semibold text-[#101310] mb-4 flex items-center gap-2"><i class="fas fa-user text-[#079b3a]"></i> Client</h3>
                <p class="font-medium text-[#101310]">{{ $order->customer_name }}</p>
                <p class="text-sm text-[#667067]">{{ $order->customer_phone }}</p>
                @if($order->customer_email)<p class="text-sm text-[#667067]">{{ $order->customer_email }}</p>@endif
                <p class="text-sm text-[#667067] mt-2">{{ $order->customer_address }}, {{ $order->city }}</p>
            </div>
            <div class="card p-6 md:col-span-2">
                <h3 class="font-heading text-lg font-semibold text-[#101310] mb-4 flex items-center gap-2"><i class="fas fa-receipt text-[#079b3a]"></i> Récapitulatif</h3>
                <div class="flex justify-between text-sm mb-1"><span class="text-[#667067]">Sous-total</span><span>{{ number_format($order->subtotal, 0, ',', ' ') }} FCFA</span></div>
                <div class="flex justify-between text-sm mb-1"><span class="text-[#667067]">Livraison</span><span>{{ number_format($order->shipping, 0, ',', ' ') }} FCFA</span></div>
                <hr class="my-2 border-[#e1e7e2]">
                <div class="flex justify-between font-semibold text-[#101310]"><span>Total</span><span>{{ number_format($order->total, 0, ',', ' ') }} FCFA</span></div>
            </div>
        </div>

        <div class="card p-6">
            <h3 class="font-heading text-lg font-semibold text-[#101310] mb-5 flex items-center gap-2"><i class="fas fa-route text-[#079b3a]"></i> Historique du suivi</h3>
            <div class="space-y-1">
                @forelse($order->statusHistories as $history)
                    <div class="flex gap-4">
                        <div class="flex flex-col items-center">
                            <div class="w-3 h-3 rounded-full bg-[#079b3a] mt-1.5"></div>
                            @if(!$loop->last)<div class="w-px flex-1 bg-[#e1e7e2]"></div>@endif
                        </div>
                        <div class="pb-5">
                            <p class="font-semibold text-[#101310]">{{ __('status.' . $history->to_status) }}</p>
                            <p class="text-sm text-[#667067]">{{ $history->created_at->format('d/m/Y H:i') }} @if($history->user) · {{ $history->user->name }} @endif</p>
                            @if($history->note)<p class="text-sm text-[#101310] mt-1">{{ $history->note }}</p>@endif
                        </div>
                    </div>
                @empty
                    <p class="text-[#667067]">Aucun historique pour le moment.</p>
                @endforelse
            </div>
        </div>

        <div class="mt-6 flex flex-wrap gap-3">
            <a href="{{ route('catalog') }}" class="btn-outline"><i class="fas fa-store"></i> Retour à la boutique</a>
            @auth
                <a href="{{ route('orders.mine') }}" class="btn-ghost"><i class="fas fa-list"></i> Toutes mes commandes</a>
            @endauth
        </div>
    </div>
</section>
@endsection
