@extends('layouts.admin')

@section('title', 'Lot ' . $batch->batch_number)
@section('page_title', 'Détail du lot')

@section('content')
<div class="mb-4">
    <x-admin-button href="{{ route('admin.batches.index') }}" variant="ghost" size="sm" icon="fas fa-arrow-left">
        Retour à la liste des lots
    </x-admin-button>
</div>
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
            <x-admin-table :headers="['Date', 'Type', 'Quantité', 'Avant', 'Après', 'Raison', 'Utilisateur']" :actions="false">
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

        <x-admin-card title="Actions" icon="fas fa-cogs" class="mt-6">
            <div class="space-y-3">
                <x-admin-button href="{{ route('admin.batches.edit', $batch) }}" variant="primary" class="w-full" icon="fas fa-edit">Modifier le lot</x-admin-button>

                @if($batch->orderItemBatches->isEmpty() && (int) $batch->quantity_remaining <= 0)
                    <form action="{{ route('admin.batches.destroy', $batch) }}" method="POST" data-confirm="Supprimer le lot {{ $batch->batch_number }} ?">
                        @csrf
                        @method('DELETE')
                        <x-admin-button type="submit" variant="danger" class="w-full" icon="fas fa-trash">Supprimer le lot</x-admin-button>
                    </form>
                @else
                    <p class="text-xs text-gray-500">
                        Ce lot ne peut pas être supprimé tant qu'il a du stock restant ou qu'il est utilisé dans des commandes.
                    </p>
                @endif

                <x-admin-button href="{{ route('admin.stocks.show', $batch->product) }}" variant="ghost" class="w-full" icon="fas fa-sliders-h">Corriger le stock</x-admin-button>
            </div>
        </x-admin-card>
    </div>
</div>
@endsection
