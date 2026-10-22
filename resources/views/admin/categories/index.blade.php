@extends('layouts.admin')

@section('title', 'Catégories')
@section('page_title', 'Gestion des catégories')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <p class="text-gray-600">Gérez les catégories de produits de votre boutique.</p>
    <x-admin-button href="{{ route('admin.categories.create') }}" icon="fas fa-plus">
        Nouvelle catégorie
    </x-admin-button>
</div>

<x-admin-card>
    @if($categories->count() > 0)
        <x-admin-table :headers="['Image', 'Nom', 'Slug', 'Position', 'Statut']">
            @foreach($categories as $category)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 py-3">
                        @if($category->image)
                            <div class="category-image-frame w-10 h-10">
                                <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                            </div>
                        @else
                            <div class="w-10 h-10 rounded-xl bg-gray-100 border border-gray-200 flex items-center justify-center">
                                <i class="fas fa-image text-gray-400"></i>
                            </div>
                        @endif
                    </td>
                    <td class="px-4 py-3 font-medium">{{ $category->name }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $category->slug }}</td>
                    <td class="px-4 py-3">{{ $category->position }}</td>
                    <td class="px-4 py-3">
                        @if($category->status)
                            <span class="px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">Actif</span>
                        @else
                            <span class="px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">Inactif</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex items-center justify-end gap-1">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="p-2 rounded-lg text-gray-500 hover:text-gold hover:bg-gold/10 transition-all" title="Modifier">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" data-confirm="Supprimer la catégorie {{ $category->name }} ?">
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
            {{ $categories->links() }}
        </div>
    @else
        <div class="text-center py-8">
            <i class="fas fa-tags text-4xl text-gray-300 mb-3"></i>
            <p class="text-gray-500">Aucune catégorie trouvée.</p>
            <x-admin-button href="{{ route('admin.categories.create') }}" variant="primary" class="mt-4">
                Créer une catégorie
            </x-admin-button>
        </div>
    @endif
</x-admin-card>
@endsection
