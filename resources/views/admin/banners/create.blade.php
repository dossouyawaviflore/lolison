@extends('layouts.admin')

@section('title', 'Nouvelle bannière')
@section('page_title', 'Nouvelle bannière')

@section('content')
<div class="max-w-2xl">
    <x-admin-card>
        <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <x-admin-input label="Titre" name="title" value="{{ old('title') }}" required />
            <x-admin-input label="Sous-titre" name="subtitle" value="{{ old('subtitle') }}" />
            <x-admin-input label="Description" name="description" type="textarea" value="{{ old('description') }}" />

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-admin-input label="Texte du bouton" name="button_text" value="{{ old('button_text') }}" />
                <x-admin-input label="Lien du bouton" name="button_link" value="{{ old('button_link') }}" />
            </div>

            <x-admin-input label="Image" name="image" type="file" required />
            <p class="text-xs text-gray-500 -mt-3 mb-4">Format: JPEG, PNG, WebP. Max: 2 Mo. Taille recommandée: 1920x800px</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-admin-input label="Position" name="position" type="number" value="{{ old('position', 0) }}" />
            </div>

            <div class="mb-4">
                <label class="inline-flex items-center gap-2">
                    <input type="checkbox" name="active" value="1" checked class="rounded border-gray-300 text-gold focus:ring-gold">
                    <span class="text-sm text-gray-700">Actif</span>
                </label>
            </div>

            <div class="flex items-center gap-3">
                <x-admin-button type="submit" icon="fas fa-save">Enregistrer</x-admin-button>
                <x-admin-button href="{{ route('admin.banners.index') }}" variant="ghost">Annuler</x-admin-button>
            </div>
        </form>
    </x-admin-card>
</div>
@endsection
