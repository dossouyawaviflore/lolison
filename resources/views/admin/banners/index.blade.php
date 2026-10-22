@extends('layouts.admin')

@section('title', 'Bannières')
@section('page_title', 'Gestion des bannières')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <p class="text-gray-600">Gérez les bannières de la page d'accueil.</p>
    <x-admin-button href="{{ route('admin.banners.create') }}" icon="fas fa-plus">
        Nouvelle bannière
    </x-admin-button>
</div>

<x-admin-card>
    @if($banners->count() > 0)
        <x-admin-table :headers="['Image', 'Titre', 'Sous-titre', 'Position', 'Actif']">
            @foreach($banners as $banner)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 py-3">
                        @if($banner->image)
                            <div class="category-image-frame w-24 h-16">
                                <img src="{{ asset('storage/' . $banner->image) }}" alt="{{ $banner->title }}" class="w-full h-full object-cover">
                            </div>
                        @else
                            <div class="w-24 h-16 rounded-xl bg-gray-100 border border-gray-200 flex items-center justify-center">
                                <i class="fas fa-image text-gray-400"></i>
                            </div>
                        @endif
                    </td>
                    <td class="px-4 py-3 font-medium">{{ $banner->title }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $banner->subtitle ?? '—' }}</td>
                    <td class="px-4 py-3">{{ $banner->position }}</td>
                    <td class="px-4 py-3">
                        @if($banner->active)
                            <span class="px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">Actif</span>
                        @else
                            <span class="px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">Inactif</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex items-center justify-end gap-1">
                            <a href="{{ route('admin.banners.edit', $banner) }}" class="p-2 rounded-lg text-gray-500 hover:text-gold hover:bg-gold/10 transition-all" title="Modifier">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST" data-confirm="Supprimer la bannière {{ $banner->title }} ?">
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
            {{ $banners->links() }}
        </div>
    @else
        <div class="text-center py-8">
            <i class="fas fa-images text-4xl text-gray-300 mb-3"></i>
            <p class="text-gray-500">Aucune bannière trouvée.</p>
            <x-admin-button href="{{ route('admin.banners.create') }}" class="mt-4">
                Créer une bannière
            </x-admin-button>
        </div>
    @endif
</x-admin-card>
@endsection
