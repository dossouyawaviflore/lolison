@extends('layouts.admin')

@section('title', 'Modifier le lot ' . $batch->batch_number)
@section('page_title', 'Modifier le lot')

@section('content')
<div class="max-w-3xl">
    <div class="mb-4">
        <x-admin-button href="{{ route('admin.batches.show', $batch) }}" variant="ghost" size="sm" icon="fas fa-arrow-left">
            Retour au lot
        </x-admin-button>
    </div>

    <x-admin-card title="Lot {{ $batch->batch_number }}" icon="fas fa-layer-group">
        <div class="mb-4 rounded-lg border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-800">
            <i class="fas fa-circle-info mr-2"></i>
            Les quantités ne se modifient pas ici. Utilisez la correction de stock pour ajuster le stock restant.
        </div>

        <form action="{{ route('admin.batches.update', $batch) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Produit</label>
                    <input type="text" value="{{ $batch->product->name }} ({{ $batch->product->sku }})" disabled class="w-full rounded-lg border-gray-300 bg-gray-100 text-sm">
                </div>
                <x-admin-input label="N° de lot" name="batch_number" value="{{ old('batch_number', $batch->batch_number) }}" required />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-admin-input label="Date de réception" name="received_at" type="date" value="{{ old('received_at', $batch->received_at?->format('Y-m-d')) }}" />
                <x-admin-input label="Date de péremption" name="expiration_date" type="date" value="{{ old('expiration_date', $batch->expiration_date?->format('Y-m-d')) }}" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-admin-input label="Coût unitaire d'achat" name="purchase_cost" type="number" step="0.01" value="{{ old('purchase_cost', $batch->purchase_cost) }}" />
                <x-admin-input label="Fournisseur" name="supplier" value="{{ old('supplier', $batch->supplier) }}" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-500">Quantité initiale</p>
                    <p class="font-medium">{{ $batch->quantity_initial }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Quantité restante</p>
                    <p class="font-medium">{{ $batch->quantity_remaining }}</p>
                </div>
            </div>

            <div class="flex items-center gap-3 mt-4">
                <x-admin-button type="submit" icon="fas fa-save">Mettre à jour</x-admin-button>
                <x-admin-button href="{{ route('admin.batches.index') }}" variant="ghost">Retour à la liste</x-admin-button>
            </div>
        </form>
    </x-admin-card>
</div>
@endsection
