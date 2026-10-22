@extends('layouts.admin')

@section('title', 'Commande ' . $order->order_number)
@section('page_title', 'Commande ' . $order->order_number)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <x-admin-card title="Articles commandés" icon="fas fa-box">
            @if($order->items->count() > 0)
                <x-admin-table :headers="['Produit', 'Prix', 'Quantité', 'Total']">
                    @foreach($order->items as $item)
                        <tr>
                            <td class="px-4 py-3">
                                @if($item->product)
                                    <a href="{{ route('admin.products.show', $item->product) }}" class="text-gold hover:text-gold-hover">
                                        {{ $item->product->name }}
                                    </a>
                                @else
                                    <span class="text-gray-500">Produit supprimé</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">{{ number_format($item->price, 0, ',', ' ') }} FCFA</td>
                            <td class="px-4 py-3">{{ $item->quantity }}</td>
                            <td class="px-4 py-3 font-medium">{{ number_format($item->total, 0, ',', ' ') }} FCFA</td>
                        </tr>
                    @endforeach
                </x-admin-table>
            @endif

            <div class="border-t border-gray-100 mt-4 pt-4 text-right space-y-1">
                <p class="text-sm text-gray-500">Sous-total: <span class="font-medium text-gray-800">{{ number_format($order->subtotal, 0, ',', ' ') }} FCFA</span></p>
                <p class="text-sm text-gray-500">Livraison: <span class="font-medium text-gray-800">{{ number_format($order->shipping, 0, ',', ' ') }} FCFA</span></p>
                <p class="text-lg font-heading font-bold text-primary">Total: {{ number_format($order->total, 0, ',', ' ') }} FCFA</p>
            </div>
        </x-admin-card>

        <x-admin-card title="Informations client" icon="fas fa-user">
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-gray-500">Nom</p>
                    <p class="font-medium">{{ $order->customer_name }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Email</p>
                    <p class="font-medium">{{ $order->customer_email ?? '—' }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Téléphone</p>
                    <p class="font-medium">{{ $order->customer_phone }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Ville</p>
                    <p class="font-medium">{{ $order->city }}</p>
                </div>
                <div class="col-span-2">
                    <p class="text-gray-500">Adresse</p>
                    <p class="font-medium">{{ $order->customer_address }}</p>
                </div>
                @if($order->notes)
                <div class="col-span-2">
                    <p class="text-gray-500">Notes</p>
                    <p class="font-medium">{{ $order->notes }}</p>
                </div>
                @endif
            </div>
        </x-admin-card>
    </div>

    <div class="space-y-6">
        <x-admin-card title="Statut de la commande" icon="fas fa-truck">
            <div class="mb-4">
                <span class="px-3 py-1.5 rounded-full text-sm font-medium
                    @if($order->status === 'pending') bg-yellow-100 text-yellow-800
                    @elseif($order->status === 'confirmed') bg-blue-100 text-blue-800
                    @elseif($order->status === 'processing') bg-indigo-100 text-indigo-800
                    @elseif($order->status === 'shipped') bg-purple-100 text-purple-800
                    @elseif($order->status === 'delivered') bg-green-100 text-green-800
                    @elseif($order->status === 'cancelled') bg-red-100 text-red-800
                    @endif">
                    {{ __('status.' . $order->status) }}
                </span>
            </div>

            <div class="space-y-2">
                <p class="text-sm font-medium text-gray-700 mb-2">Changer le statut :</p>
                @foreach(['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'] as $status)
                    <form action="{{ route('admin.orders.status', [$order, $status]) }}" method="POST" class="inline-block w-full">
                        @csrf
                        <button type="submit" class="w-full text-left px-3 py-2 text-sm rounded-lg transition-colors
                            {{ $order->status === $status ? 'bg-gold/10 text-gold font-semibold' : 'hover:bg-gray-50 text-gray-700' }}">
                            {{ __('status.' . $status) }}
                        </button>
                    </form>
                @endforeach
            </div>
        </x-admin-card>

        <x-admin-card title="Paiement" icon="fas fa-credit-card">
            @if($order->payment)
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Méthode</span>
                        <span class="font-medium">{{ __('payment.' . $order->payment->method) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Référence</span>
                        <span class="font-medium">{{ $order->payment->reference }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Montant</span>
                        <span class="font-medium">{{ number_format($order->payment->amount, 0, ',', ' ') }} FCFA</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Statut</span>
                        <span class="font-medium">{{ __('payment_status.' . $order->payment->status) }}</span>
                    </div>
                </div>
            @else
                <p class="text-gray-500 text-sm">Aucun paiement enregistré.</p>
            @endif
        </x-admin-card>
    </div>
</div>
@endsection
