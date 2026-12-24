@extends('layouts.admin')

@section('title', 'Utilisateurs')
@section('page_title', 'Gestion des utilisateurs')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <p class="text-gray-600">Gérez les utilisateurs de la plateforme.</p>
    <x-admin-button href="{{ route('admin.users.create') }}" icon="fas fa-plus">
        Nouvel utilisateur
    </x-admin-button>
</div>

<x-admin-card>
    @if($users->count() > 0)
        <x-admin-table :headers="['Avatar', 'Nom', 'Email', 'Téléphone', 'Rôle', 'Commandes', 'Statut', 'Date']">
            @foreach($users as $user)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 py-3">
                        <div class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center text-sm font-semibold">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                    </td>
                    <td class="px-4 py-3 font-medium">{{ $user->name }}</td>
                    <td class="px-4 py-3 text-sm">{{ $user->email }}</td>
                    <td class="px-4 py-3 text-sm">{{ $user->phone ?? '—' }}</td>
                    <td class="px-4 py-3">
                        @if($user->role === 'admin')
                            <span class="px-2 py-1 rounded-full text-xs font-medium bg-gold/20 text-gold">Admin</span>
                        @else
                            <span class="px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">Client</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-sm">
                        @if($user->orders_count > 0)
                            <a href="{{ route('admin.orders.index', ['search' => $user->email]) }}" class="inline-flex items-center gap-1 font-semibold text-gold hover:text-gold-hover" title="Voir les commandes de ce client">
                                <i class="fas fa-receipt text-xs"></i>{{ $user->orders_count }}
                            </a>
                        @else
                            <span class="text-gray-400">0</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        @if($user->status)
                            <span class="px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">Actif</span>
                        @else
                            <span class="px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">Inactif</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-gray-500 text-sm">{{ $user->created_at->format('d/m/Y') }}</td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex items-center justify-end gap-1">
                            <a href="{{ route('admin.users.edit', $user) }}" class="p-2 rounded-lg text-gray-500 hover:text-gold hover:bg-gold/10 transition-all" title="Modifier">
                                <i class="fas fa-edit"></i>
                            </a>
                            @if($user->id !== auth()->id())
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" data-confirm="Supprimer l'utilisateur {{ $user->name }} ?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 rounded-lg text-gray-500 hover:text-red-600 hover:bg-red-50 transition-all" title="Supprimer">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-admin-table>
        <div class="mt-4">
            {{ $users->links() }}
        </div>
    @else
        <div class="text-center py-8">
            <i class="fas fa-users text-4xl text-gray-300 mb-3"></i>
            <p class="text-gray-500">Aucun utilisateur trouvé.</p>
        </div>
    @endif
</x-admin-card>
@endsection
