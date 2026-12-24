@extends('layouts.admin')

@section('title', 'Stock - ' . $product->name)
@section('page_title', 'Détail du stock')

@section('content')
<div class="mb-4 flex flex-wrap items-center gap-2">
    <x-admin-button href="{{ route('admin.stocks.index') }}" variant="ghost" size="sm" icon="fas fa-arrow-left">
        Retour aux stocks
    </x-admin-button>
    <x-admin-button href="{{ route('admin.products.show', $product) }}" variant="ghost" size="sm" icon="fas fa-box">
        Voir le produit
    </x-admin-button>
</div>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <x-admin-card title="Lots du produit" icon="fas fa-layer-group">
            <x-admin-table :headers="['N° Lot', 'Réception', 'Expiration', 'Initial', 'Restant', 'État', 'Actions']">
                @forelse($product->batches as $batch)
                    <tr>
                        <td class="px-4 py-2 font-mono text-sm">{{ $batch->batch_number }}</td>
                        <td class="px-4 py-2 text-sm">{{ $batch->received_at?->format('d/m/Y') }}</td>
                        <td class="px-4 py-2 text-sm">{{ $batch->expiration_date?->format('d/m/Y') ?? '-' }}</td>
                        <td class="px-4 py-2">{{ $batch->quantity_initial }}</td>
                        <td class="px-4 py-2">{{ $batch->quantity_remaining }}</td>
                        <td class="px-4 py-2 text-sm">{{ $batch->expiration_level }}</td>
                        <td class="px-4 py-2 text-right">
                            <div class="flex items-center justify-end gap-1">
                                <a href="{{ route('admin.batches.show', $batch) }}" class="p-1.5 rounded-lg text-gray-500 hover:text-blue-600 hover:bg-blue-50" title="Voir"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('admin.batches.edit', $batch) }}" class="p-1.5 rounded-lg text-gray-500 hover:text-gold hover:bg-gold/10" title="Modifier"><i class="fas fa-edit"></i></a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-4 text-center text-gray-500">Aucun lot</td></tr>
                @endforelse
            </x-admin-table>
        </x-admin-card>

        <x-admin-card title="Historique des mouvements" icon="fas fa-history">
            <x-admin-table :headers="['Date', 'Lot', 'Type', 'Qté', 'Avant/Après', 'Raison', 'Utilisateur']" :actions="false">
                @forelse($product->stockMovements->take(50) as $m)
                    <tr>
                        <td class="px-4 py-2 text-sm">{{ $m->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-2 text-sm font-mono">{{ $m->batch?->batch_number ?? '-' }}</td>
                        <td class="px-4 py-2 text-sm">{{ $m->type_label }}</td>
                        <td class="px-4 py-2">{{ $m->quantity }}</td>
                        <td class="px-4 py-2 text-sm">{{ $m->quantity_before }} → {{ $m->quantity_after }}</td>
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
        <x-admin-card title="Correction de stock" icon="fas fa-sliders-h">
            <form action="{{ route('admin.stocks.adjust', $product) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Lot</label>
                    <select name="product_batch_id" required class="w-full rounded-lg border-gray-300 text-sm">
                        @foreach($product->batches as $batch)
                            <option value="{{ $batch->id }}">{{ $batch->batch_number }} (restant: {{ $batch->quantity_remaining }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Variation (+/-)</label>
                    <input type="number" name="delta" required class="w-full rounded-lg border-gray-300 text-sm" placeholder="Ex: +10 ou -5">
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Motif obligatoire</label>
                    <textarea name="reason" required class="w-full rounded-lg border-gray-300 text-sm" rows="3"></textarea>
                </div>
                <x-admin-button type="submit" class="w-full" icon="fas fa-check">Appliquer la correction</x-admin-button>
            </form>
        </x-admin-card>
    </div>
</div>
@endsection
