@extends('layouts.admin')

@section('title', 'Modifier ' . $product->name)
@section('page_title', 'Modifier : ' . $product->name)

@section('content')
<div class="max-w-4xl">
    <x-admin-card>
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-admin-input label="Nom du produit" name="name" value="{{ old('name', $product->name) }}" required />
                <x-admin-input label="Code produit" name="code" value="{{ old('code', $product->code ?? $product->sku) }}" required />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-admin-input label="DCI (Dénomination Commune Internationale)" name="dci" value="{{ old('dci', $product->dci ?? $product->slug) }}" />
                <x-admin-input label="Marque / Laboratoire" name="brand" value="{{ old('brand', $product->brand) }}" />
            </div>

            <div class="mb-4">
                <label for="composition" class="block text-sm font-medium text-gray-700 mb-1">Composition (facultatif)</label>
                <textarea name="composition" id="composition" rows="3" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#079b3a] focus:ring-[#079b3a] text-sm">{{ old('composition', $product->composition) }}</textarea>
                @error('composition')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="mb-4">
                    <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">Catégorie <span class="text-red-500">*</span></label>
                    <select name="category_id" id="category_id" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#079b3a] focus:ring-[#079b3a] text-sm">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <x-admin-input label="Prix (FCFA)" name="price" type="number" value="{{ old('price', $product->price) }}" step="0.01" required />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-admin-input label="Prix promotionnel" name="sale_price" type="number" value="{{ old('sale_price', $product->sale_price) }}" step="0.01" />
                <x-admin-input label="Poids (g)" name="weight" type="number" value="{{ old('weight', $product->weight) }}" step="1" min="0" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-admin-input label="Début promotion" name="sale_starts_at" type="datetime-local" value="{{ old('sale_starts_at', $product->sale_starts_at?->format('Y-m-d\TH:i')) }}" />
                <x-admin-input label="Fin promotion" name="sale_ends_at" type="datetime-local" value="{{ old('sale_ends_at', $product->sale_ends_at?->format('Y-m-d\TH:i')) }}" />
            </div>

            <x-admin-input label="Brève description" name="short_description" value="{{ old('short_description', $product->short_description) }}" />
            <div class="mb-4">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description complète</label>
                <textarea name="description" id="description" rows="4" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#079b3a] focus:ring-[#079b3a] text-sm">{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Gestion du stock</label>
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="manage_stock" value="1" {{ old('manage_stock', $product->manage_stock) ? 'checked' : '' }} class="rounded border-gray-300 text-[#079b3a] focus:ring-[#079b3a]">
                        <span class="text-sm text-gray-700">Gérer le stock</span>
                    </label>
                </div>
                <x-admin-input label="Stock (global)" name="stock" type="number" value="{{ old('stock', $product->stock) }}" />
                <x-admin-input label="Seuil d'alerte (stock minimum)" name="min_stock" type="number" value="{{ old('min_stock', $product->min_stock ?? 5) }}" />
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Péremption</label>
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="has_expiration" value="1" {{ old('has_expiration', $product->has_expiration) ? 'checked' : '' }} class="rounded border-gray-300 text-[#079b3a] focus:ring-[#079b3a]">
                        <span class="text-sm text-gray-700">Ce produit possède une date de péremption (gérée par lot)</span>
                    </label>
                </div>
            </div>

            <div class="mb-4" x-data="{ items: {{ Js::from(old('barcodes', $product->barcodes->pluck('barcode')->values()->all() ?: [''])) }}, primary: {{ Js::from(old('primary_barcode', optional($product->barcodes->firstWhere('is_primary', true))->barcode ?? $product->barcodes->first()?->barcode)) }} }">
                <label class="block text-sm font-medium text-gray-700 mb-1">Codes-barres</label>
                <template x-for="(item, i) in items" :key="i">
                    <div class="flex gap-2 mb-2">
                        <input type="text" :name="'barcodes['+i+']'" x-model="items[i]" placeholder="Scanner ou saisir un code-barres" class="flex-1 rounded-lg border-gray-300 shadow-sm focus:border-[#079b3a] focus:ring-[#079b3a] text-sm">
                        <label class="inline-flex items-center gap-1 text-xs text-gray-600 px-2 border border-gray-200 rounded-lg">
                            <input type="radio" name="primary_barcode_selector" :checked="primary === items[i]" @change="primary = items[i]"> Principal
                        </label>
                        <button type="button" class="px-3 py-2 border border-gray-200 rounded-lg text-gray-500 hover:text-red-600" @click="items.splice(i,1)" x-show="items.length > 1"><i class="fas fa-times"></i></button>
                    </div>
                </template>
                <input type="hidden" name="primary_barcode" :value="primary">
                <button type="button" class="text-sm text-[#079b3a] font-medium" @click="items.push('')"><i class="fas fa-plus mr-1"></i>Ajouter un code-barres</button>
                @error('barcodes')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <input type="hidden" name="slug" value="{{ old('slug', $product->slug) }}">

            @if($product->images->count() > 0)
                <div class="mb-4">
                    <p class="block text-sm font-medium text-gray-700 mb-2">Images actuelles</p>
                    <div class="grid grid-cols-4 gap-3">
                        @foreach($product->images as $image)
                            <div class="relative group product-image-frame {{ $image->is_primary ? 'primary' : '' }}">
                                <img src="{{ asset('storage/' . $image->image) }}" class="w-full h-24 object-cover">
                                @if($image->is_primary)
                                    <span class="absolute top-1 left-1 px-1.5 py-0.5 bg-[#079b3a] text-white text-xs font-semibold rounded">Principale</span>
                                @else
                                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-2">
                                        <form action="{{ route('admin.products.image.primary', [$product, $image]) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="text-white text-xs bg-green-600 px-2 py-1 rounded hover:bg-green-700">Définir princ.</button>
                                        </form>
                                        <form action="{{ route('admin.products.image.delete', [$product, $image]) }}" method="POST" class="inline" data-confirm="Supprimer cette image ?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-white text-xs bg-red-600 px-2 py-1 rounded hover:bg-red-700"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Ajouter des images</label>
                <input type="file" name="images[]" multiple accept="image/*" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#079b3a] focus:ring-[#079b3a] text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-[#079b3a] file:text-white hover:file:bg-[#057b2d]">
            </div>

            <div class="flex items-center gap-4 mb-4">
                <label class="inline-flex items-center gap-2">
                    <input type="checkbox" name="featured" value="1" {{ old('featured', $product->featured) ? 'checked' : '' }} class="rounded border-gray-300 text-[#079b3a] focus:ring-[#079b3a]">
                    <span class="text-sm text-gray-700">Mis en avant</span>
                </label>
                <label class="inline-flex items-center gap-2">
                    <input type="checkbox" name="status" value="1" {{ old('status', $product->status) ? 'checked' : '' }} class="rounded border-gray-300 text-[#079b3a] focus:ring-[#079b3a]">
                    <span class="text-sm text-gray-700">Actif</span>
                </label>
            </div>

            <div class="flex items-center gap-3">
                <x-admin-button type="submit" icon="fas fa-save">Mettre à jour</x-admin-button>
                <x-admin-button href="{{ route('admin.products.index') }}" variant="ghost">Annuler</x-admin-button>
            </div>
        </form>
    </x-admin-card>
</div>
@endsection
