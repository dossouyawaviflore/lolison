@extends('layouts.admin')

@section('title', 'Lot ' . $batch->batch_number)
@section('page_title', 'Détail du lot')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <x-admin-card title="Informations du lot" icon="fas fa-layer-group">
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div><p class="text-gray-500">Produit</p><p class="font-medium">{{ $batch->product->name }}</p></div>
                <div><p class="text-gray-500">SKU</p><p class="font-medium">{{ $batch->product->sku }}</p></div>
                <div><p class="text-gray-500">N° Lot</p><p class="font-medium font-mono">{{ $batch->batch_number }}</p></div>
                <div><p class="text-gray-500">Réception</p><p class="font-medium">{{ $batch->received_at?->format('d/m/Y') ?? '-' }}</p></div>
                <div><p class="text-gray-500">Expiration</p><p class="font-medium">{{ $batch->expiration_date?->format('d/m/Y') ?? 'Non applicable' }}</p></div>
                <div><p class="text-gray-500">Fournisseur</p><p class="font-medium">{{ $batch->supplier ?? '-' }}</p></div>
                <div><p class="text-gray-500">Quantité initiale</p><p class="font-medium">{{ $batch->quantity_initial }}</p></div>
                <div><p class="text-gray-500">Quantité restante</p><p class="font-medium">{{ $batch->quantity_remaining }}</p></div>
            </div>
        </x-admin-card>

        <x-admin-card title="Mouvements liés au lot" icon="fas fa-exchange-alt">
            <x-admin-table :headers="['Date', 'Type', 'Quantité', 'Avant', 'Après', 'Raison', 'Utilisateur']">
                @forelse($batch->movements as $m)
                    <tr>
                        <td class="px-4 py-2 text-sm">{{ $m->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-2 text-sm">{{ $m->type_label }}</td>
                        <td class="px-4 py-2">{{ $m->quantity }}</td>
                        <td class="px-4 py-2">{{ $m->quantity_before }}</td>
                        <td class="px-4 py-2">{{ $m->quantity_after }}</td>
                        <td class="px-4 py-2 text-sm">{{ $m->reason }}</td>
                        <td class="px-4 py-2 text-sm">{{ $m->user?->name ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-4 text-center text-gray-500">Aucun mouvement</td></tr>
                @endforelse
            </x-admin-table>
        </x-admin-card>
    </div>
    <div>
        <x-admin-card title="Affectations aux commandes" icon="fas fa-shopping-cart">
            <div class="space-y-2 text-sm">
                @forelse($batch->orderItemBatches as $a)
                    <div class="p-3 bg-gray-50 rounded-lg">
                        <p class="font-medium">{{ $a->orderItem->order->order_number ?? '-' }}</p>
                        <p class="text-gray-500">Qté affectée: {{ $a->quantity }}</p>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-4">Aucune affectation</p>
                @endforelse
            </div>
        </x-admin-card>
    </div>
</div>
@endsection
