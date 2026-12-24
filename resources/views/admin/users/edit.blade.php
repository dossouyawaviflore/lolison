@extends('layouts.admin')

@section('title', 'Modifier l\'utilisateur')
@section('page_title', 'Modifier : ' . $user->name)

@section('content')
<div class="max-w-2xl">
    <x-admin-card>
        <form action="{{ route('admin.users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')

            <x-admin-input label="Nom complet" name="name" value="{{ old('name', $user->name) }}" required />
            <x-admin-input label="Email" name="email" type="email" value="{{ old('email', $user->email) }}" required />
            <div class="mb-4">
                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                <div class="flex rounded-lg shadow-sm">
                    <span class="inline-flex items-center px-3 rounded-l-lg border border-r-0 border-gray-300 bg-gray-50 text-gray-600 text-sm font-medium select-none">+228</span>
                    <input type="text" name="phone" id="phone" value="{{ old('phone', $user->phone) }}" maxlength="8" pattern="[0-9]{8}" oninput="this.value=this.value.replace(/\D/g,'').slice(0,8)" class="flex-1 rounded-r-lg border-gray-300 shadow-sm focus:border-gold focus:ring-gold text-sm" placeholder="00 00 00 00">
                </div>
                @error('phone')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <x-admin-input label="Adresse" name="address" value="{{ old('address', $user->address) }}" />
            <x-admin-input label="Ville" name="city" value="{{ old('city', $user->city) }}" />

            <div class="mb-4">
                <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Rôle <span class="text-red-500">*</span></label>
                <select name="role" id="role" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-gold focus:ring-gold text-sm">
                    <option value="customer" {{ old('role', $user->role) === 'customer' ? 'selected' : '' }}>Client</option>
                    <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Administrateur</option>
                </select>
                @error('role')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <x-admin-input label="Nouveau mot de passe (laisser vide pour ne pas changer)" name="password" type="password" />
            <x-admin-input label="Confirmer le mot de passe" name="password_confirmation" type="password" />

            <div class="mb-4">
                <label class="inline-flex items-center gap-2">
                    <input type="checkbox" name="status" value="1" {{ $user->status ? 'checked' : '' }} class="rounded border-gray-300 text-gold focus:ring-gold">
                    <span class="text-sm text-gray-700">Actif</span>
                </label>
            </div>

            <div class="flex items-center gap-3">
                <x-admin-button type="submit" icon="fas fa-save">Mettre à jour</x-admin-button>
                <x-admin-button href="{{ route('admin.users.index') }}" variant="ghost">Annuler</x-admin-button>
            </div>
        </form>
    </x-admin-card>
</div>
@endsection
