@extends('layouts.admin')

@section('title', 'Mouvements de stock')
@section('page_title', 'Historique des mouvements')

@section('content')
<x-admin-card>
    <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-3 mb-4">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Produit, lot, raison" class="rounded-lg border-gray-300 text-sm">
        <select name="product_id" class="rounded-lg border-gray-300 text-sm">
            <option value="">Tous les produits</option>
            @foreach($products as $p)
                <option value="{{ $p->id }}" @selected(request('product_id')==$p->id)>{{ $p->name }}</option>
            @endforeach
        </select>
        <select name="type" class="rounded-lg border-gray-300 text-sm">
            <option value="">Tous les types</option>
            <option value="in" @selected(request('type')=='in')>Entrée</option>
            <option value="out" @selected(request('type')=='out')>Sortie</option>
            <option value="adjustment" @selected(request('type')=='adjustment')>Correction</option>
            <option value="reservation" @selected(request('type')=='reservation')>Réservation</option>
            <option value="release" @selected(request('type')=='release')>Libération</option>
            <option value="return" @selected(request('type')=='return')>Retour</option>
        </select>
        <div></div>
        <button class="px-4 py-2 bg-primary text-white rounded-lg text-sm"><i class="fas fa-filter mr-1"></i>Filtrer</button>
    </form>
    <x-admin-table :headers="['Date', 'Produit', 'Lot', 'Type', 'Qté', 'Avant/Après', 'Commande', 'Raison', 'Utilisateur']" :actions="false">
        @forelse($movements as $m)
            <tr>
                <td class="px-4 py-2 text-sm">{{ $m->created_at->format('d/m/Y H:i') }}</td>
                <td class="px-4 py-2">{{ $m->product?->name }}</td>
                <td class="px-4 py-2 font-mono text-sm">{{ $m->batch?->batch_number ?? '-' }}</td>
                <td class="px-4 py-2 text-sm">{{ $m->type_label }}</td>
                <td class="px-4 py-2">{{ $m->quantity }}</td>
                <td class="px-4 py-2 text-sm">{{ $m->quantity_before }} → {{ $m->quantity_after }}</td>
                <td class="px-4 py-2 text-sm">{{ $m->order?->order_number ?? '-' }}</td>
                <td class="px-4 py-2 text-sm">{{ $m->reason }}</td>
                <td class="px-4 py-2 text-sm">{{ $m->user?->name ?? '-' }}</td>
            </tr>
        @empty
            <tr><td colspan="9" class="px-4 py-6 text-center text-gray-500">Aucun mouvement</td></tr>
        @endforelse
    </x-admin-table>
    <div class="mt-4">{{ $movements->links() }}</div>
</x-admin-card>
@endsection
