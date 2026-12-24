@extends('layouts.admin')

@section('title', 'Lots de produits')
@section('page_title', 'Gestion des lots')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <p class="text-gray-600">Gérez les lots, dates de péremption et réceptions de marchandises.</p>
    <div class="flex gap-2">
        <a href="{{ route('admin.batches.create') }}" class="inline-flex items-center px-4 py-2 bg-gold text-primary font-medium rounded-lg hover:bg-gold-hover transition-all text-sm">
            <i class="fas fa-plus mr-2"></i>Nouvelle réception
        </a>
    </div>
</div>

<x-admin-card>
    <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-3 mb-4">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Lot, produit ou SKU" class="rounded-lg border-gray-300 text-sm">
        <select name="product_id" class="rounded-lg border-gray-300 text-sm">
            <option value="">Tous les produits</option>
            @foreach($products as $p)
                <option value="{{ $p->id }}" @selected(request('product_id') == $p->id)>{{ $p->name }}</option>
            @endforeach
        </select>
        <select name="status" class="rounded-lg border-gray-300 text-sm">
            <option value="">Tous les statuts</option>
            <option value="expiring" @selected(request('status')=='expiring')>Expire dans 30 jours</option>
            <option value="expired" @selected(request('status')=='expired')>Expiré</option>
            <option value="ok" @selected(request('status')=='ok')>Valide</option>
            <option value="empty" @selected(request('status')=='empty')>Épuisé</option>
        </select>
        <button class="px-4 py-2 bg-primary text-white rounded-lg text-sm"><i class="fas fa-filter mr-1"></i>Filtrer</button>
    </form>

    <x-admin-table :headers="['Produit', 'N° Lot', 'Réception', 'Expiration', 'Initial', 'Restant', 'Fournisseur', 'Actions']">
        @forelse($batches as $batch)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3">
                    <a href="{{ route('admin.products.show', $batch->product) }}" class="font-medium text-primary">{{ $batch->product->name }}</a>
                    <p class="text-xs text-gray-500">{{ $batch->product->sku }}</p>
                </td>
                <td class="px-4 py-3 font-mono text-sm">{{ $batch->batch_number }}</td>
                <td class="px-4 py-3 text-sm">{{ $batch->received_at?->format('d/m/Y') ?? '-' }}</td>
                <td class="px-4 py-3 text-sm">
                    @if($batch->expiration_date)
                        <span class="@if($batch->expiration_level === 'expired') text-red-600 font-semibold @elseif($batch->expiration_level === 'critical') text-orange-600 @elseif($batch->expiration_level === 'warning') text-amber-600 @endif">
                            {{ $batch->expiration_date->format('d/m/Y') }}
                            @if($batch->days_until_expiration !== null)
                                ({{ $batch->days_until_expiration < 0 ? abs($batch->days_until_expiration).'j expiré' : $batch->days_until_expiration.'j restants' }})
                            @endif
                        </span>
                    @else
                        <span class="text-gray-400">Non applicable</span>
                    @endif
                </td>
                <td class="px-4 py-3">{{ $batch->quantity_initial }}</td>
                <td class="px-4 py-3 @if($batch->quantity_remaining <= 0) text-red-600 font-semibold @endif">{{ $batch->quantity_remaining }}</td>
                <td class="px-4 py-3 text-sm">{{ $batch->supplier ?? '-' }}</td>
                <td class="px-4 py-3 text-right">
                    <div class="flex items-center justify-end gap-1">
                        <a href="{{ route('admin.batches.show', $batch) }}" class="p-2 rounded-lg text-gray-500 hover:text-blue-600 hover:bg-blue-50 transition-all" title="Voir"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('admin.batches.edit', $batch) }}" class="p-2 rounded-lg text-gray-500 hover:text-gold hover:bg-gold/10 transition-all" title="Modifier"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.batches.destroy', $batch) }}" method="POST" data-confirm="Supprimer le lot {{ $batch->batch_number }} ?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 rounded-lg text-gray-500 hover:text-red-600 hover:bg-red-50 transition-all" title="Supprimer"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="8" class="px-4 py-6 text-center text-gray-500">Aucun lot trouvé.</td></tr>
        @endforelse
    </x-admin-table>
    <div class="mt-4">{{ $batches->links() }}</div>
</x-admin-card>
@endsection
