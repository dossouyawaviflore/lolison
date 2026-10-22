@extends('layouts.admin')

@section('title', 'Produits')
@section('page_title', 'Gestion des produits')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <p class="text-gray-600">Gérez votre catalogue de produits.</p>
    <div class="flex gap-2">
        <a href="{{ route('admin.products.create') }}" class="inline-flex items-center px-4 py-2 bg-gold text-primary font-medium rounded-lg hover:bg-gold-hover transition-all text-sm">
            <i class="fas fa-plus mr-2"></i>Nouveau produit
        </a>
    </div>
</div>

<x-admin-card>
    @if($products->count() > 0)
        <x-admin-table :headers="['Image', 'Nom', 'SKU', 'Catégorie', 'Prix', 'Stock', 'Statut']">
            @foreach($products as $product)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 py-3">
                        @if($product->primaryImage)
                            <div class="product-image-frame w-10 h-10">
                                <img src="{{ asset('storage/' . $product->primaryImage->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                            </div>
                        @else
                            <div class="w-10 h-10 rounded-xl bg-gray-100 border border-gray-200 flex items-center justify-center">
                                <i class="fas fa-box text-gray-400"></i>
                            </div>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <a href="{{ route('admin.products.show', $product) }}" class="font-medium text-primary hover:text-gold transition-colors">
                            {{ $product->name }}
                        </a>
                    </td>
                    <td class="px-4 py-3 text-gray-500 text-sm">{{ $product->sku }}</td>
                    <td class="px-4 py-3 text-sm">{{ $product->category?->name ?? '—' }}</td>
                    <td class="px-4 py-3 font-medium">{{ number_format($product->current_price, 0, ',', ' ') }} FCFA</td>
                    <td class="px-4 py-3">
                        @if($product->manage_stock)
                            @if($product->stock <= 5)
                                <span class="px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">{{ $product->stock }}</span>
                            @else
                                <span class="text-sm">{{ $product->stock }}</span>
                            @endif
                        @else
                            <span class="text-sm text-gray-400">—</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        @if($product->status)
                            <span class="px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">Actif</span>
                        @else
                            <span class="px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">Inactif</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex items-center justify-end gap-1">
                            <a href="{{ route('admin.products.show', $product) }}" class="p-2 rounded-lg text-gray-500 hover:text-blue-600 hover:bg-blue-50 transition-all" title="Voir">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.products.edit', $product) }}" class="p-2 rounded-lg text-gray-500 hover:text-gold hover:bg-gold/10 transition-all" title="Modifier">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" data-confirm="Supprimer le produit {{ $product->name }} ?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 rounded-lg text-gray-500 hover:text-red-600 hover:bg-red-50 transition-all" title="Supprimer">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-admin-table>
        <div class="mt-4">
            {{ $products->links() }}
        </div>
    @else
        <div class="text-center py-8">
            <i class="fas fa-box text-4xl text-gray-300 mb-3"></i>
            <p class="text-gray-500">Aucun produit trouvé.</p>
            <a href="{{ route('admin.products.create') }}" class="inline-flex items-center px-4 py-2 bg-gold text-primary font-medium rounded-lg hover:bg-gold-hover transition-all mt-4 text-sm">
                <i class="fas fa-plus mr-2"></i>Créer un produit
            </a>
        </div>
    @endif
</x-admin-card>
@endsection
