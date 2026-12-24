@extends('layouts.admin')

@section('title', 'Inventaire')
@section('page_title', 'Inventaire')

@section('content')
<div class="mb-5">
    <p class="text-gray-600">Journal d'inventaire : achats, ventes, chiffre d'affaires, marge et stock final par opération.</p>
</div>

<x-admin-card>
    <form method="GET" class="grid grid-cols-1 md:grid-cols-6 gap-3 mb-5">
        <input type="text" name="search" value="{{ $search }}" placeholder="Produit, facture, observation" class="md:col-span-2 rounded-lg border-gray-300 text-sm">
        <select name="product_id" class="rounded-lg border-gray-300 text-sm">
            <option value="">Tous les produits</option>
            @foreach($products as $product)
                <option value="{{ $product->id }}" @selected($productId == $product->id)>{{ $product->name }}</option>
            @endforeach
        </select>
        <input type="date" name="date_from" value="{{ $dateFrom }}" class="rounded-lg border-gray-300 text-sm" title="Date de début">
        <input type="date" name="date_to" value="{{ $dateTo }}" class="rounded-lg border-gray-300 text-sm" title="Date de fin">
        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-4 py-2 bg-primary text-white rounded-lg text-sm">
                <i class="fas fa-filter mr-1"></i>Filtrer
            </button>
            <a href="{{ route('admin.inventory.index') }}" class="px-3 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm" title="Réinitialiser">
                <i class="fas fa-rotate-left"></i>
            </a>
        </div>
    </form>

    @unless($hasCostData)
        <div class="mb-4 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
            <i class="fas fa-circle-info mr-2"></i>
            Les coûts d'achat ne sont pas renseignés pour les lots historiques. Les colonnes de coût et de marge se rempliront lors des prochaines entrées de stock avec un coût unitaire.
        </div>
    @endunless

    <div class="overflow-x-auto rounded-lg border border-gray-200">
        <table class="min-w-full text-sm">
            <thead>
                <tr style="background-color:#2E7D32;color:#ffffff;">
                    <th class="px-3 py-3 text-left font-semibold whitespace-nowrap border-r border-white/20">Date</th>
                    <th class="px-3 py-3 text-left font-semibold whitespace-nowrap border-r border-white/20">Num fact</th>
                    <th class="px-3 py-3 text-left font-semibold whitespace-nowrap border-r border-white/20">Désignation</th>
                    <th class="px-3 py-3 text-right font-semibold whitespace-nowrap border-r border-white/20">Stock initial</th>
                    <th class="px-3 py-3 text-right font-semibold whitespace-nowrap border-r border-white/20">Qté achetée</th>
                    <th class="px-3 py-3 text-right font-semibold whitespace-nowrap border-r border-white/20">Stock de base</th>
                    <th class="px-3 py-3 text-right font-semibold whitespace-nowrap border-r border-white/20">Coût d'achat Unitaire</th>
                    <th class="px-3 py-3 text-right font-semibold whitespace-nowrap border-r border-white/20">Coût total Achat</th>
                    <th class="px-3 py-3 text-right font-semibold whitespace-nowrap border-r border-white/20">Prix de vente unitaire</th>
                    <th class="px-3 py-3 text-right font-semibold whitespace-nowrap border-r border-white/20">Qté vendue</th>
                    <th class="px-3 py-3 text-right font-semibold whitespace-nowrap border-r border-white/20">Chiffre d'affaires</th>
                    <th class="px-3 py-3 text-right font-semibold whitespace-nowrap border-r border-white/20">Marge réalisée</th>
                    <th class="px-3 py-3 text-right font-semibold whitespace-nowrap border-r border-white/20">Stock final</th>
                    <th class="px-3 py-3 text-left font-semibold whitespace-nowrap">Obs.</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 bg-white">
                @forelse($rows as $row)
                    <tr class="hover:bg-gray-50">
                        <td class="px-3 py-2 whitespace-nowrap text-gray-700">{{ $row['date']->format('d/m/Y') }}</td>
                        <td class="px-3 py-2 whitespace-nowrap font-mono text-xs text-gray-700">{{ $row['reference'] }}</td>
                        <td class="px-3 py-2 whitespace-nowrap">
                            <span class="font-medium text-gray-900">{{ $row['product'] }}</span>
                            @if($row['sku'])
                                <span class="block text-xs text-gray-400">{{ $row['sku'] }}</span>
                            @endif
                        </td>
                        <td class="px-3 py-2 text-right text-gray-700">{{ number_format($row['stock_initial'], 0, ',', ' ') }}</td>
                        <td class="px-3 py-2 text-right text-gray-700">{{ number_format($row['purchased'], 0, ',', ' ') }}</td>
                        <td class="px-3 py-2 text-right text-gray-700">{{ number_format($row['stock_base'], 0, ',', ' ') }}</td>
                        <td class="px-3 py-2 text-right whitespace-nowrap text-gray-700">
                            {{ $row['unit_cost'] !== null ? number_format($row['unit_cost'], 0, ',', ' ') . ' FCFA' : '—' }}
                        </td>
                        <td class="px-3 py-2 text-right whitespace-nowrap text-gray-700">
                            {{ $row['total_cost'] !== null ? number_format($row['total_cost'], 0, ',', ' ') . ' FCFA' : '—' }}
                        </td>
                        <td class="px-3 py-2 text-right whitespace-nowrap text-gray-700">
                            {{ $row['unit_price'] !== null ? number_format($row['unit_price'], 0, ',', ' ') . ' FCFA' : '—' }}
                        </td>
                        <td class="px-3 py-2 text-right text-gray-700">{{ number_format($row['sold'], 0, ',', ' ') }}</td>
                        <td class="px-3 py-2 text-right whitespace-nowrap text-gray-700">
                            {{ $row['revenue'] !== null ? number_format($row['revenue'], 0, ',', ' ') . ' FCFA' : '—' }}
                        </td>
                        <td class="px-3 py-2 text-right whitespace-nowrap {{ $row['margin'] !== null && $row['margin'] < 0 ? 'text-red-600' : 'text-gray-700' }}">
                            {{ $row['margin'] !== null ? number_format($row['margin'], 0, ',', ' ') . ' FCFA' : '—' }}
                        </td>
                        <td class="px-3 py-2 text-right font-semibold text-gray-900">{{ number_format($row['stock_final'], 0, ',', ' ') }}</td>
                        <td class="px-3 py-2 text-xs text-gray-600 min-w-[220px]">{{ $row['observation'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="14" class="px-4 py-10 text-center text-gray-500">Aucune opération d'inventaire trouvée.</td>
                    </tr>
                @endforelse
            </tbody>
            @if($rows->count() > 0)
                <tfoot>
                    <tr class="bg-gray-100 font-semibold text-gray-800">
                        <td colspan="3" class="px-3 py-3 text-right">Totaux</td>
                        <td class="px-3 py-3"></td>
                        <td class="px-3 py-3 text-right">{{ number_format($totals['purchased'], 0, ',', ' ') }}</td>
                        <td class="px-3 py-3"></td>
                        <td class="px-3 py-3"></td>
                        <td class="px-3 py-3 text-right whitespace-nowrap">
                            {{ $hasCostData ? number_format($totals['total_cost'], 0, ',', ' ') . ' FCFA' : '—' }}
                        </td>
                        <td class="px-3 py-3"></td>
                        <td class="px-3 py-3 text-right">{{ number_format($totals['sold'], 0, ',', ' ') }}</td>
                        <td class="px-3 py-3 text-right whitespace-nowrap">{{ number_format($totals['revenue'], 0, ',', ' ') . ' FCFA' }}</td>
                        <td class="px-3 py-3 text-right whitespace-nowrap">
                            {{ $hasCostData ? number_format($totals['margin'], 0, ',', ' ') . ' FCFA' : '—' }}
                        </td>
                        <td class="px-3 py-3"></td>
                        <td class="px-3 py-3"></td>
                    </tr>
                </tfoot>
            @endif
        </table>
    </div>

    <div class="mt-4">{{ $rows->links() }}</div>
</x-admin-card>
@endsection
