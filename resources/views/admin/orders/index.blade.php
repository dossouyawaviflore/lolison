@extends('layouts.admin')

@section('title', 'Commandes')
@section('page_title', 'Gestion des commandes')

@section('content')
<x-admin-card class="mb-5">
    <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="N° commande, client, email, téléphone..." class="md:col-span-2 rounded-lg border-gray-300 text-sm">
        <select name="status" class="rounded-lg border-gray-300 text-sm">
            <option value="">Tous les statuts</option>
            @foreach(['pending','confirmed','processing','preparation','shipped','delivered','cancelled'] as $st)
                <option value="{{ $st }}" @selected(request('status') === $st)>{{ __('status.' . $st) }}</option>
            @endforeach
        </select>
        <input type="date" name="date_from" value="{{ request('date_from') }}" class="rounded-lg border-gray-300 text-sm" title="Date de début">
        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-4 py-2 bg-primary text-white rounded-lg text-sm">
                <i class="fas fa-filter mr-1"></i>Filtrer
            </button>
            <a href="{{ route('admin.orders.index') }}" class="px-3 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm" title="Réinitialiser">
                <i class="fas fa-rotate-left"></i>
            </a>
        </div>
    </form>
</x-admin-card>

<x-admin-card>
    @if($orders->count() > 0)
        <x-admin-table :headers="['N° Commande', 'Client', 'Compte', 'Téléphone', 'Total', 'Statut', 'Date']">
            @foreach($orders as $order)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 py-3">
                        <a href="{{ route('admin.orders.show', $order) }}" class="text-gold hover:text-gold-hover font-medium">
                            {{ $order->order_number }}
                        </a>
                    </td>
                    <td class="px-4 py-3">{{ $order->customer_name }}</td>
                    <td class="px-4 py-3 text-sm">
                        @if($order->user)
                            <a href="{{ route('admin.users.edit', $order->user) }}" class="font-medium text-gray-800 hover:text-gold" title="Compte client">
                                {{ $order->user->name }}
                            </a>
                            <span class="block text-xs text-gray-500">{{ $order->user->email }}</span>
                        @else
                            <span class="text-xs text-gray-400">Invité</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-sm">{{ $order->customer_phone }}</td>
                    <td class="px-4 py-3 font-medium">{{ number_format($order->total, 0, ',', ' ') }} FCFA</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded-full text-xs font-medium
                            @if($order->status === 'pending') bg-yellow-100 text-yellow-800
                            @elseif($order->status === 'confirmed') bg-blue-100 text-blue-800
                            @elseif($order->status === 'processing') bg-indigo-100 text-indigo-800
                            @elseif($order->status === 'preparation') bg-purple-100 text-purple-800
                            @elseif($order->status === 'shipped') bg-cyan-100 text-cyan-800
                            @elseif($order->status === 'delivered') bg-green-100 text-green-800
                            @elseif($order->status === 'cancelled') bg-red-100 text-red-800
                            @endif">
                            {{ __('status.' . $order->status) }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-gray-500 text-sm">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex items-center justify-end gap-1">
                            <a href="{{ route('admin.orders.show', $order) }}" class="p-2 rounded-lg text-gray-500 hover:text-blue-600 hover:bg-blue-50 transition-all" title="Voir">
                                <i class="fas fa-eye"></i>
                            </a>
                            <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" data-confirm="Supprimer la commande {{ $order->order_number }} ?">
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
            {{ $orders->links() }}
        </div>
    @else
        <div class="text-center py-8">
            <i class="fas fa-shopping-cart text-4xl text-gray-300 mb-3"></i>
            <p class="text-gray-500">Aucune commande trouvée.</p>
        </div>
    @endif
</x-admin-card>
@endsection
