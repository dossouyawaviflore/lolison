@extends('layouts.admin')

@section('title', 'Gestion des stocks')
@section('page_title', 'Stocks & alertes')

@section('content')
<div class="mb-6">
    <p class="text-gray-600">Suivi par produit, lots, seuils et alertes.</p>
</div>

<x-admin-card>
    <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-3 mb-4">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Nom, SKU ou N° lot" class="rounded-lg border-gray-300 text-sm">
        <select name="status" class="rounded-lg border-gray-300 text-sm">
            <option value="">Tous</option>
            <option value="low" @selected(request('status')=='low')>Stock faible</option>
            <option value="out" @selected(request('status')=='out')>Rupture</option>
            <option value="ok" @selected(request('status')=='ok')>Normal</option>
        </select>
        <div></div>
        <button class="px-4 py-2 bg-primary text-white rounded-lg text-sm"><i class="fas fa-filter mr-1"></i>Filtrer</button>
    </form>

    <x-admin-table :headers="['Produit', 'SKU', 'Catégorie', 'Seuil', 'Stock dispo', 'Réservé', 'Lots', 'État', 'Actions']">
        @forelse($products as $product)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 font-medium">{{ $product->name }}</td>
                <td class="px-4 py-3 text-sm text-gray-500">{{ $product->sku }}</td>
                <td class="px-4 py-3 text-sm">{{ $product->category?->name }}</td>
                <td class="px-4 py-3">{{ $product->min_stock }}</td>
                <td class="px-4 py-3 font-semibold">{{ $product->available_stock }}</td>
                <td class="px-4 py-3">{{ $product->reserved_stock }}</td>
                <td class="px-4 py-3">{{ $product->batches->count() }}</td>
                <td class="px-4 py-3">
                    @if(!$product->manage_stock)
                        <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-600">Non géré</span>
                    @elseif($product->is_out_of_stock)
                        <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-700">Rupture</span>
                    @elseif($product->is_low_stock)
                        <span class="px-2 py-1 text-xs rounded-full bg-amber-100 text-amber-700">Stock faible</span>
                    @else
                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">OK</span>
                    @endif
                </td>
                <td class="px-4 py-3 text-right">
                    <a href="{{ route('admin.stocks.show', $product) }}" class="p-2 rounded-lg text-gray-500 hover:text-blue-600 hover:bg-blue-50" title="Détail"><i class="fas fa-eye"></i></a>
                    <a href="{{ route('admin.batches.create') }}?product_id={{ $product->id }}" class="p-2 rounded-lg text-gray-500 hover:text-gold hover:bg-gold/10" title="Ajouter un lot"><i class="fas fa-plus"></i></a>
                </td>
            </tr>
        @empty
            <tr><td colspan="9" class="px-4 py-6 text-center text-gray-500">Aucun produit</td></tr>
        @endforelse
    </x-admin-table>
    <div class="mt-4">{{ $products->links() }}</div>
</x-admin-card>
@endsection
