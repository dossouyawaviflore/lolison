@extends('layouts.admin')

@section('title', 'Tableau de bord')
@section('page_title', 'Tableau de bord')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
    <x-admin-card class="border-l-4 border-gold">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Produits</p>
                <p class="text-3xl font-heading font-bold text-primary mt-1">{{ $totalProducts }}</p>
            </div>
            <div class="w-12 h-12 bg-gold/10 rounded-lg flex items-center justify-center">
                <i class="fas fa-box text-gold text-xl"></i>
            </div>
        </div>
    </x-admin-card>

    <x-admin-card class="border-l-4 border-primary">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Catégories</p>
                <p class="text-3xl font-heading font-bold text-primary mt-1">{{ $totalCategories }}</p>
            </div>
            <div class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center">
                <i class="fas fa-tags text-primary text-xl"></i>
            </div>
        </div>
    </x-admin-card>

    <x-admin-card class="border-l-4 border-green-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Commandes</p>
                <p class="text-3xl font-heading font-bold text-primary mt-1">{{ $totalOrders }}</p>
            </div>
            <div class="w-12 h-12 bg-green-50 rounded-lg flex items-center justify-center">
                <i class="fas fa-shopping-cart text-green-600 text-xl"></i>
            </div>
        </div>
    </x-admin-card>

    <x-admin-card class="border-l-4 border-blue-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Utilisateurs</p>
                <p class="text-3xl font-heading font-bold text-primary mt-1">{{ $totalUsers }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center">
                <i class="fas fa-users text-blue-600 text-xl"></i>
            </div>
        </div>
    </x-admin-card>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2">
        <x-admin-card title="Dernières commandes" icon="fas fa-clock">
            @if($latestOrders->count() > 0)
                <x-admin-table :headers="['N° Commande', 'Client', 'Total', 'Statut', 'Date']">
                    @foreach($latestOrders as $order)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.orders.show', $order) }}" class="text-gold hover:text-gold-hover font-medium">
                                    {{ $order->order_number }}
                                </a>
                            </td>
                            <td class="px-4 py-3">{{ $order->customer_name }}</td>
                            <td class="px-4 py-3">{{ number_format($order->total, 0, ',', ' ') }} FCFA</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 rounded-full text-xs font-medium
                                    @if($order->status === 'pending') bg-yellow-100 text-yellow-800
                                    @elseif($order->status === 'confirmed') bg-blue-100 text-blue-800
                                    @elseif($order->status === 'processing') bg-indigo-100 text-indigo-800
                                    @elseif($order->status === 'shipped') bg-purple-100 text-purple-800
                                    @elseif($order->status === 'delivered') bg-green-100 text-green-800
                                    @elseif($order->status === 'cancelled') bg-red-100 text-red-800
                                    @endif">
                                    @lang('status.' . $order->status)
                                </span>
                            </td>
                            <td class="px-4 py-3 text-gray-500 text-sm">{{ $order->created_at->format('d/m/Y') }}</td>
                        </tr>
                    @endforeach
                </x-admin-table>
                <div class="mt-4 text-right">
                    <x-admin-button href="{{ route('admin.orders.index') }}" variant="ghost" size="sm" icon="fas fa-arrow-right">
                        Voir toutes les commandes
                    </x-admin-button>
                </div>
            @else
                <p class="text-gray-500 text-center py-4">Aucune commande pour le moment.</p>
            @endif
        </x-admin-card>
    </div>

    <div>
        <x-admin-card title="Stock faible" icon="fas fa-exclamation-triangle">
            @if($lowStockProducts->count() > 0)
                <div class="space-y-3">
                    @foreach($lowStockProducts as $product)
                        <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg">
                            <div>
                                <p class="text-sm font-medium text-gray-800">{{ $product->name }}</p>
                                <p class="text-xs text-gray-500">Stock: {{ $product->stock }}</p>
                            </div>
                            <a href="{{ route('admin.products.edit', $product) }}" class="text-gold hover:text-gold-hover text-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-4">Aucun produit en stock faible.</p>
            @endif
        </x-admin-card>

        <x-admin-card title="Derniers utilisateurs" icon="fas fa-user-plus" class="mt-6">
            @if($recentUsers->count() > 0)
                <div class="space-y-3">
                    @foreach($recentUsers as $user)
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center text-sm font-semibold">
                                {{ substr($user->name, 0, 1) }}
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-800">{{ $user->name }}</p>
                                <p class="text-xs text-gray-500">{{ $user->email }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-4">Aucun utilisateur.</p>
            @endif
        </x-admin-card>
    </div>
</div>
@endsection
