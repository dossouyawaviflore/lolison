@extends('layouts.admin')

@section('title', $product->name)
@section('page_title', $product->name)

@section('content')
<div class="mb-4">
    <x-admin-button href="{{ route('admin.products.index') }}" variant="ghost" size="sm" icon="fas fa-arrow-left">
        Retour à la liste des produits
    </x-admin-button>
</div>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2">
        <x-admin-card title="Informations du produit" icon="fas fa-info-circle">
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div><p class="text-gray-500">Code produit</p><p class="font-medium">{{ $product->code ?? $product->sku }}</p></div>
                <div><p class="text-gray-500">DCI</p><p class="font-medium">{{ $product->dci ?? '—' }}</p></div>
                <div><p class="text-gray-500">Marque</p><p class="font-medium">{{ $product->brand ?? '—' }}</p></div>
                <div><p class="text-gray-500">Catégorie</p><p class="font-medium">{{ $product->category?->name ?? '—' }}</p></div>
                <div><p class="text-gray-500">Prix</p><p class="font-medium">{{ number_format($product->price, 0, ',', ' ') }} FCFA</p></div>
                @if($product->is_on_sale)
                <div><p class="text-gray-500">Prix promo</p><p class="font-medium text-red-600">{{ number_format($product->sale_price, 0, ',', ' ') }} FCFA</p></div>
                @endif
                <div><p class="text-gray-500">Stock disponible</p><p class="font-medium">{{ $product->manage_stock ? $product->available_stock : 'Non géré' }}</p></div>
                <div><p class="text-gray-500">Seuil minimum</p><p class="font-medium">{{ $product->manage_stock ? $product->min_stock : '—' }}</p></div>
                <div><p class="text-gray-500">Poids</p><p class="font-medium">{{ $product->weight !== null ? rtrim(rtrim(number_format((float)$product->weight, 2, ',', ' '), '0'), ',') . ' g' : '—' }}</p></div>
                <div><p class="text-gray-500">Vues</p><p class="font-medium">{{ $product->views }}</p></div>
                <div><p class="text-gray-500">Statut</p><p class="font-medium">@if($product->status)<span class="px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">Actif</span>@else<span class="px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">Inactif</span>@endif</p></div>
                <div><p class="text-gray-500">Mis en avant</p><p class="font-medium">@if($product->featured)<span class="px-2 py-1 rounded-full text-xs font-medium bg-[#079b3a]/10 text-[#079b3a]">Oui</span>@else<span class="px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-500">Non</span>@endif</p></div>
            </div>

            @if($product->composition)
                <div class="mt-4">
                    <p class="text-gray-500 text-sm">Composition</p>
                    <div class="text-gray-700">{!! nl2br(e($product->composition)) !!}</div>
                </div>
            @endif

            @if($product->short_description)
                <div class="mt-4">
                    <p class="text-gray-500 text-sm">Brève description</p>
                    <p class="text-gray-700">{{ $product->short_description }}</p>
                </div>
            @endif

            @if($product->description)
                <div class="mt-4">
                    <p class="text-gray-500 text-sm">Description</p>
                    <div class="text-gray-700 prose prose-sm max-w-none">{!! nl2br(e($product->description)) !!}</div>
                </div>
            @endif

            <div class="mt-4">
                <p class="text-gray-500 text-sm">Codes-barres</p>
                <div class="flex flex-wrap gap-2 mt-1">
                    @forelse($product->barcodes as $barcode)
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs {{ $barcode->is_primary ? 'bg-[#079b3a]/10 text-[#079b3a] border border-[#079b3a]/20' : 'bg-gray-100 text-gray-700' }}">
                            {{ $barcode->barcode }} @if($barcode->is_primary) (principal) @endif
                        </span>
                    @empty
                        <span class="text-gray-500 text-sm">Aucun code-barres associé.</span>
                    @endforelse
                </div>
            </div>
        </x-admin-card>
    </div>

    <div>
        <x-admin-card title="Images" icon="fas fa-images">
            @if($product->images->count() > 0)
                <div class="space-y-3">
                    @foreach($product->images as $image)
                        <div class="relative group product-image-frame {{ $image->is_primary ? 'primary' : '' }}">
                            <img src="{{ asset('storage/' . $image->image) }}" alt="{{ $product->name }}" class="w-full h-32 object-cover">
                            @if($image->is_primary)
                                <span class="absolute top-2 left-2 px-2 py-1 bg-[#079b3a] text-white text-xs font-semibold rounded">Principale</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-4">Aucune image</p>
            @endif
        </x-admin-card>

        <x-admin-card title="Actions" icon="fas fa-cogs" class="mt-6">
            <div class="space-y-3">
                <x-admin-button href="{{ route('admin.products.edit', $product) }}" variant="primary" class="w-full" icon="fas fa-edit">Modifier le produit</x-admin-button>
                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" data-confirm="Supprimer {{ $product->name }} ?">
                    @csrf
                    @method('DELETE')
                    <x-admin-button type="submit" variant="danger" class="w-full" icon="fas fa-trash">Supprimer</x-admin-button>
                </form>
            </div>
        </x-admin-card>
    </div>
</div>
@endsection
