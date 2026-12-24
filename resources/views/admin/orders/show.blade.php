@extends('layouts.admin')

@section('title', 'Commande ' . $order->order_number)
@section('page_title', 'Commande ' . $order->order_number)

@section('content')
<div class="mb-4">
    <x-admin-button href="{{ route('admin.orders.index') }}" variant="ghost" size="sm" icon="fas fa-arrow-left">
        Retour à la liste des commandes
    </x-admin-button>
</div>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <x-admin-card title="Articles commandés" icon="fas fa-box">
            @if($order->items->count() > 0)
                <x-admin-table :headers="['Produit', 'Prix', 'Quantité', 'Total']" :actions="false">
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
        <x-admin-card title="Compte client (traçabilité)" icon="fas fa-user-shield">
            @if($order->user)
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between gap-3">
                        <span class="text-gray-500">Nom du compte</span>
                        <span class="font-medium text-right">{{ $order->user->name }}</span>
                    </div>
                    <div class="flex justify-between gap-3">
                        <span class="text-gray-500">Email</span>
                        <span class="font-medium text-right break-all">{{ $order->user->email }}</span>
                    </div>
                    <div class="flex justify-between gap-3">
                        <span class="text-gray-500">Téléphone</span>
                        <span class="font-medium text-right">{{ $order->user->phone ?? '—' }}</span>
                    </div>
                    <div class="flex justify-between gap-3">
                        <span class="text-gray-500">Ville</span>
                        <span class="font-medium text-right">{{ $order->user->city ?? '—' }}</span>
                    </div>
                    <div class="flex justify-between gap-3">
                        <span class="text-gray-500">Membre depuis</span>
                        <span class="font-medium text-right">{{ $order->user->created_at->format('d/m/Y') }}</span>
                    </div>
                    <div class="flex justify-between gap-3">
                        <span class="text-gray-500">Commande passée le</span>
                        <span class="font-medium text-right">{{ $order->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <a href="{{ route('admin.users.edit', $order->user) }}" class="mt-2 inline-flex items-center gap-2 text-xs font-semibold text-gold hover:text-gold-hover">
                        <i class="fas fa-arrow-up-right-from-square"></i> Voir la fiche du client
                    </a>
                </div>
            @else
                <p class="text-gray-500 text-sm">Commande passée sans compte (invité).</p>
            @endif
        </x-admin-card>

        <x-admin-card title="Statut de la commande" icon="fas fa-truck">
            <div class="mb-4">
                <span class="px-3 py-1.5 rounded-full text-sm font-medium
                    @if($order->status === 'pending') bg-yellow-100 text-yellow-800
                    @elseif($order->status === 'confirmed') bg-blue-100 text-blue-800
                    @elseif($order->status === 'processing') bg-indigo-100 text-indigo-800
                    @elseif($order->status === 'preparation') bg-purple-100 text-purple-800
                    @elseif($order->status === 'shipped') bg-cyan-100 text-cyan-800
                    @elseif($order->status === 'delivered') bg-green-100 text-green-800
                    @elseif($order->status === 'cancelled') bg-red-100 text-red-800
                    @endif">
                    {{ __('status.' . $order->status) }}
                </span>
            </div>

            <form action="{{ route('admin.orders.status', $order) }}" method="POST" id="statusForm">
                @csrf
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nouveau statut</label>
                    <select name="status" id="statusSelect" class="w-full rounded-lg border-gray-300 text-sm">
                        @foreach(['pending','confirmed','processing','preparation','shipped','delivered','cancelled'] as $st)
                            <option value="{{ $st }}" @selected($st === $order->status)>{{ __('status.' . $st) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Note (facultative)</label>
                    <textarea name="note" rows="2" class="w-full rounded-lg border-gray-300 text-sm"></textarea>
                </div>
                <x-admin-button type="submit" class="w-full">Mettre à jour le statut</x-admin-button>
            </form>
            <p class="text-xs text-gray-500 mt-2">Le passage en <strong>En cours de traitement</strong> déduit automatiquement le stock et envoie un e-mail au client.</p>
        </x-admin-card>

        <x-admin-card title="Historique des statuts" icon="fas fa-history" class="mt-6">
            <div class="space-y-3">
                @forelse($order->statusHistories as $h)
                    <div class="border-l-2 border-gold pl-3">
                        <p class="text-sm font-medium">{{ __('status.' . $h->to_status) }} @if($h->from_status) <span class="text-gray-400">depuis {{ __('status.' . $h->from_status) }}</span> @endif</p>
                        <p class="text-xs text-gray-500">{{ $h->created_at->format('d/m/Y H:i') }} @if($h->user) • {{ $h->user->name }} @endif</p>
                        @if($h->note)<p class="text-xs text-gray-600">{{ $h->note }}</p>@endif
                    </div>
                @empty
                    <p class="text-gray-500 text-sm">Aucun historique</p>
                @endforelse
            </div>
        </x-admin-card>

        <x-admin-card title="Lots affectés" icon="fas fa-layer-group" class="mt-6">
            <div class="space-y-2 text-sm">
                @php $hasBatch = false; @endphp
                @foreach($order->items as $item)
                    @foreach($item->batches as $ab)
                        @php $hasBatch = true; @endphp
                        <div class="flex justify-between">
                            <span>{{ $item->product?->name }} - {{ $ab->batch?->batch_number }}</span>
                            <span>{{ $ab->quantity }}</span>
                        </div>
                    @endforeach
                @endforeach
                @if(!$hasBatch)
                    <p class="text-gray-500 text-sm">Aucun lot affecté (commande non déduite ou ancienne).</p>
                @endif
            </div>
        </x-admin-card>

        <x-admin-card title="Paiement" icon="fas fa-credit-card" class="mt-6">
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
