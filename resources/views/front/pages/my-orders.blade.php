@extends('front.layouts.app')

@section('title', 'Mes commandes')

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
        <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
            <div>
                <p class="section-eyebrow">Mon compte</p>
                <h1 class="section-title mt-2">Mes commandes</h1>
            </div>
            <a href="{{ route('profile.edit') }}" class="btn-outline"><i class="fas fa-user-gear"></i> Mon profil</a>
        </div>

        <div class="space-y-4">
            @forelse($orders as $order)
                <div class="card p-5 md:p-6">
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                        <div>
                            <p class="font-heading text-lg font-semibold text-[#101310]">{{ $order->order_number }}</p>
                            <p class="text-sm text-[#667067]">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                        <span class="badge {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-700' }} px-3 py-1.5 text-sm">
                            <i class="fas fa-circle text-[8px]"></i>{{ __('status.' . $order->status) }}
                        </span>
                        <a href="{{ route('orders.track', $order->order_number) }}" class="btn-primary btn-sm"><i class="fas fa-route"></i> Suivre</a>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm border-t border-[#e1e7e2] pt-4">
                        <div><p class="text-[#667067]">Total</p><p class="font-semibold text-[#101310]">{{ number_format($order->total, 0, ',', ' ') }} FCFA</p></div>
                        <div><p class="text-[#667067]">Articles</p><p class="font-semibold text-[#101310]">{{ $order->items->sum('quantity') }}</p></div>
                        <div><p class="text-[#667067]">Paiement</p><p class="font-semibold text-[#101310]">{{ $order->payment ? __('payment.' . $order->payment->method) : '—' }}</p></div>
                        <div><p class="text-[#667067]">Statut paiement</p><p class="font-semibold text-[#101310]">{{ $order->payment ? __('payment_status.' . $order->payment->status) : '—' }}</p></div>
                    </div>
                </div>
            @empty
                <div class="card p-12 text-center">
                    <div class="w-16 h-16 rounded-full bg-[#f5f8f5] flex items-center justify-center mx-auto mb-4"><i class="fas fa-receipt text-2xl text-[#9bd7aa]"></i></div>
                    <p class="text-[#667067] mb-5">Vous n'avez pas encore de commande.</p>
                    <a href="{{ route('catalog') }}" class="btn-primary"><i class="fas fa-store"></i> Voir la boutique</a>
                </div>
            @endforelse
        </div>

        @if($orders->hasPages())
            <div class="mt-8">{{ $orders->links() }}</div>
        @endif
    </div>
</section>
@endsection
