@extends('layouts.admin')

@section('title', 'Nouveau produit')
@section('page_title', 'Nouveau produit')

@section('content')
<div class="max-w-4xl">
    <x-admin-card>
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-admin-input label="Nom du produit" name="name" value="{{ old('name') }}" required />
                <x-admin-input label="Code produit" name="code" value="{{ old('code') }}" required />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-admin-input label="DCI (Dénomination Commune Internationale)" name="dci" value="{{ old('dci') }}" />
                <x-admin-input label="Marque / Laboratoire" name="brand" value="{{ old('brand') }}" />
            </div>

            <div class="mb-4">
                <label for="composition" class="block text-sm font-medium text-gray-700 mb-1">Composition (facultatif)</label>
                <textarea name="composition" id="composition" rows="3" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#079b3a] focus:ring-[#079b3a] text-sm">{{ old('composition') }}</textarea>
                @error('composition')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="mb-4">
                    <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">Catégorie <span class="text-red-500">*</span></label>
                    <select name="category_id" id="category_id" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#079b3a] focus:ring-[#079b3a] text-sm">
                        <option value="">Sélectionner une catégorie</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <x-admin-input label="Prix (FCFA)" name="price" type="number" value="{{ old('price') }}" step="0.01" required />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-admin-input label="Prix promotionnel" name="sale_price" type="number" value="{{ old('sale_price') }}" step="0.01" />
                <x-admin-input label="Poids (g)" name="weight" type="number" value="{{ old('weight') }}" step="1" min="0" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-admin-input label="Début promotion" name="sale_starts_at" type="datetime-local" value="{{ old('sale_starts_at') }}" />
                <x-admin-input label="Fin promotion" name="sale_ends_at" type="datetime-local" value="{{ old('sale_ends_at') }}" />
            </div>

            <x-admin-input label="Brève description" name="short_description" value="{{ old('short_description') }}" />
            <x-admin-input label="Description complète" name="description" type="textarea" value="{{ old('description') }}" />

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Gestion du stock</label>
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="manage_stock" value="1" checked class="rounded border-gray-300 text-[#079b3a] focus:ring-[#079b3a]">
                        <span class="text-sm text-gray-700">Gérer le stock</span>
                    </label>
                </div>
                <x-admin-input label="Stock initial (unités)" name="stock" type="number" value="{{ old('stock', 0) }}" />
                <x-admin-input label="Seuil d'alerte (stock minimum)" name="min_stock" type="number" value="{{ old('min_stock', 5) }}" />
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Péremption</label>
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="has_expiration" value="1" class="rounded border-gray-300 text-[#079b3a] focus:ring-[#079b3a]">
                        <span class="text-sm text-gray-700">Ce produit possède une date de péremption (gérée par lot)</span>
                    </label>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Code-barres (optionnel)</label>
                <input type="text" name="barcodes[]" value="{{ old('barcodes.0') }}" placeholder="Scanner ou saisir un code-barres" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#079b3a] focus:ring-[#079b3a] text-sm">
                <p class="text-xs text-gray-500 mt-1">Vous pourrez ajouter d'autres codes-barres après création.</p>
                @error('barcodes')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Images du produit</label>
                <input type="file" name="images[]" multiple accept="image/*" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#079b3a] focus:ring-[#079b3a] text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-[#079b3a] file:text-white hover:file:bg-[#057b2d]">
                <p class="text-xs text-gray-500 mt-1">Formats: JPEG, PNG, WebP. Max: 2 Mo par image. La première image sera définie comme principale.</p>
            </div>

            <div class="flex items-center gap-4 mb-4">
                <label class="inline-flex items-center gap-2">
                    <input type="checkbox" name="featured" value="1" class="rounded border-gray-300 text-[#079b3a] focus:ring-[#079b3a]">
                    <span class="text-sm text-gray-700">Mis en avant</span>
                </label>
                <label class="inline-flex items-center gap-2">
                    <input type="checkbox" name="status" value="1" checked class="rounded border-gray-300 text-[#079b3a] focus:ring-[#079b3a]">
                    <span class="text-sm text-gray-700">Actif</span>
                </label>
            </div>

            <input type="hidden" name="slug" value="{{ old('slug') }}">

            <div class="flex items-center gap-3">
                <x-admin-button type="submit" icon="fas fa-save">Enregistrer</x-admin-button>
                <x-admin-button href="{{ route('admin.products.index') }}" variant="ghost">Annuler</x-admin-button>
            </div>
        </form>
    </x-admin-card>
</div>

@push('scripts')
<script>
    const nameInput = document.querySelector('[name="name"]');
    const slugInput = document.querySelector('[name="slug"]');
    const dciInput = document.querySelector('[name="dci"]');
    if (nameInput && slugInput) {
        nameInput.addEventListener('input', function() {
            const slug = this.value.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'').replace(/[^\w\s-]/g, '').replace(/[\s_]+/g, '-').replace(/^-+|-+$/g, '');
            if (!slugInput.dataset.touched) slugInput.value = slug;
            if (dciInput && !dciInput.dataset.touched) dciInput.value = this.value;
        });
        slugInput.addEventListener('input', () => slugInput.dataset.touched = '1');
        if (dciInput) dciInput.addEventListener('input', () => dciInput.dataset.touched = '1');
    }
</script>
@endpush
@endsection
