@extends('layouts.admin')

@section('title', 'Nouvelle réception')
@section('page_title', 'Enregistrer un lot / réception')

@section('content')
<div class="max-w-3xl">
    <x-admin-card>
        <form action="{{ route('admin.batches.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Produit <span class="text-red-500">*</span></label>
                    <select name="product_id" required class="w-full rounded-lg border-gray-300 text-sm">
                        <option value="">Sélectionner</option>
                        @foreach($products as $p)
                            <option value="{{ $p->id }}" @selected(old('product_id')==$p->id)>{{ $p->name }} ({{ $p->sku }})</option>
                        @endforeach
                    </select>
                    @error('product_id')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>
                <x-admin-input label="N° de lot" name="batch_number" value="{{ old('batch_number') }}" required />
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <x-admin-input label="Date de réception" name="received_at" type="date" value="{{ old('received_at', date('Y-m-d')) }}" />
                <x-admin-input label="Date de péremption" name="expiration_date" type="date" value="{{ old('expiration_date') }}" />
                <x-admin-input label="Quantité reçue" name="quantity" type="number" value="{{ old('quantity') }}" required />
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-admin-input label="Coût unitaire d'achat" name="purchase_cost" type="number" step="0.01" value="{{ old('purchase_cost') }}" />
                <x-admin-input label="Fournisseur" name="supplier" value="{{ old('supplier') }}" />
            </div>
            <x-admin-input label="Motif" name="reason" value="{{ old('reason', 'Reception de marchandises') }}" />
            <x-admin-input label="Note" name="note" type="textarea" value="{{ old('note') }}" />
            <div class="flex gap-3">
                <x-admin-button type="submit" icon="fas fa-save">Enregistrer</x-admin-button>
                <x-admin-button href="{{ route('admin.batches.index') }}" variant="ghost">Annuler</x-admin-button>
            </div>
        </form>
    </x-admin-card>
</div>
@endsection
