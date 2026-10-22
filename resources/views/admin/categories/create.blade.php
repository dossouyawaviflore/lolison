@extends('layouts.admin')

@section('title', 'Nouvelle catégorie')
@section('page_title', 'Nouvelle catégorie')

@section('content')
<div class="max-w-2xl">
    <x-admin-card>
        <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <x-admin-input label="Nom" name="name" value="{{ old('name') }}" placeholder="Nom de la catégorie" required />

            <x-admin-input label="Slug" name="slug" value="{{ old('slug') }}" placeholder="nom-de-la-categorie" required />

            <x-admin-input label="Image" name="image" type="file" />
            <p class="text-xs text-gray-500 -mt-3 mb-4">Format: JPEG, PNG, WebP. Max: 2 Mo</p>

            <x-admin-input label="Description" name="description" type="textarea" value="{{ old('description') }}" placeholder="Description de la catégorie" />

            <x-admin-input label="Position" name="position" type="number" value="{{ old('position', 0) }}" />

            <div class="mb-4">
                <label class="inline-flex items-center gap-2">
                    <input type="checkbox" name="status" value="1" checked class="rounded border-gray-300 text-gold focus:ring-gold">
                    <span class="text-sm text-gray-700">Actif</span>
                </label>
            </div>

            <div class="flex items-center gap-3">
                <x-admin-button type="submit" icon="fas fa-save">Enregistrer</x-admin-button>
                <x-admin-button href="{{ route('admin.categories.index') }}" variant="ghost">Annuler</x-admin-button>
            </div>
        </form>
    </x-admin-card>
</div>

@push('scripts')
<script>
    document.querySelector('[name="name"]').addEventListener('input', function() {
        const slug = this.value
            .toLowerCase()
            .replace(/[^\w\s-]/g, '')
            .replace(/[\s_]+/g, '-')
            .replace(/^-+|-+$/g, '');
        document.querySelector('[name="slug"]').value = slug;
    });
</script>
@endpush
@endsection
