@extends('layouts.admin')

@section('title', 'Modifier la bannière')
@section('page_title', 'Modifier : ' . $banner->title)

@section('content')
<div class="max-w-2xl">
    <x-admin-card>
        <form action="{{ route('admin.banners.update', $banner) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <x-admin-input label="Titre" name="title" value="{{ old('title', $banner->title) }}" required />
            <x-admin-input label="Sous-titre" name="subtitle" value="{{ old('subtitle', $banner->subtitle) }}" />
            <x-admin-input label="Description" name="description" type="textarea">{{ old('description', $banner->description) }}</x-admin-input>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-admin-input label="Texte du bouton" name="button_text" value="{{ old('button_text', $banner->button_text) }}" />
                <x-admin-input label="Lien du bouton" name="button_link" value="{{ old('button_link', $banner->button_link) }}" />
            </div>

            @if($banner->image)
                <div class="mb-4">
                    <p class="text-sm font-medium text-gray-700 mb-1">Image actuelle</p>
                    <img src="{{ asset('storage/' . $banner->image) }}" alt="{{ $banner->title }}" class="w-full h-32 object-cover rounded-lg">
                </div>
            @endif

            <x-admin-input label="Nouvelle image" name="image" type="file" />
            <p class="text-xs text-gray-500 -mt-3 mb-4">Format: JPEG, PNG, WebP. Max: 2 Mo. Taille recommandée: 1920x800px</p>

            <x-admin-input label="Position" name="position" type="number" value="{{ old('position', $banner->position) }}" />

            <div class="mb-4">
                <label class="inline-flex items-center gap-2">
                    <input type="checkbox" name="active" value="1" {{ $banner->active ? 'checked' : '' }} class="rounded border-gray-300 text-gold focus:ring-gold">
                    <span class="text-sm text-gray-700">Actif</span>
                </label>
            </div>

            <div class="flex items-center gap-3">
                <x-admin-button type="submit" icon="fas fa-save">Mettre à jour</x-admin-button>
                <x-admin-button href="{{ route('admin.banners.index') }}" variant="ghost">Annuler</x-admin-button>
            </div>
        </form>
    </x-admin-card>
</div>
@endsection
