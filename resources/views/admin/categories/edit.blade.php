@extends('layouts.admin')

@section('title', 'Modifier la catégorie')
@section('page_title', 'Modifier la catégorie')

@section('content')
<div class="max-w-2xl">
    <x-admin-card>
        <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <x-admin-input label="Nom" name="name" value="{{ old('name', $category->name) }}" required />

            <x-admin-input label="Slug" name="slug" value="{{ old('slug', $category->slug) }}" required />

            @if($category->image)
                <div class="mb-4">
                    <p class="text-sm font-medium text-gray-700 mb-1">Image actuelle</p>
                    <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="w-32 h-32 rounded-lg object-cover">
                </div>
            @endif

            <x-admin-input label="Nouvelle image" name="image" type="file" />
            <p class="text-xs text-gray-500 -mt-3 mb-4">Format: JPEG, PNG, WebP. Max: 2 Mo</p>

            <x-admin-input label="Description" name="description" type="textarea" value="{{ old('description', $category->description) }}" />

            <x-admin-input label="Position" name="position" type="number" value="{{ old('position', $category->position) }}" />

            <div class="mb-4">
                <label class="inline-flex items-center gap-2">
                    <input type="checkbox" name="status" value="1" {{ $category->status ? 'checked' : '' }} class="rounded border-gray-300 text-gold focus:ring-gold">
                    <span class="text-sm text-gray-700">Actif</span>
                </label>
            </div>

            <div class="flex items-center gap-3">
                <x-admin-button type="submit" icon="fas fa-save">Mettre à jour</x-admin-button>
                <x-admin-button href="{{ route('admin.categories.index') }}" variant="ghost">Annuler</x-admin-button>
            </div>
        </form>
    </x-admin-card>
</div>
@endsection
