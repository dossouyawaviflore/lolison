@extends('layouts.admin')

@section('title', 'Paramètres')
@section('page_title', 'Paramètres du site')

@section('content')
<div class="max-w-4xl">
    <x-admin-card>
        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <h4 class="font-heading font-semibold text-primary mb-4 border-b pb-2">Informations générales</h4>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-admin-input label="Nom du site" name="site_name" value="{{ old('site_name', $settings->site_name) }}" required />
                <x-admin-input label="Devise" name="currency" value="{{ old('currency', $settings->currency) }}" required />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Logo</label>
                    @if($settings->logo)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $settings->logo) }}" class="h-12 object-contain">
                        </div>
                    @endif
                    <input type="file" name="logo" accept="image/*" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-gold focus:ring-gold text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-gold file:text-primary hover:file:bg-gold-hover">
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Favicon</label>
                    @if($settings->favicon)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $settings->favicon) }}" class="h-8">
                        </div>
                    @endif
                    <input type="file" name="favicon" accept="image/*" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-gold focus:ring-gold text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-gold file:text-primary hover:file:bg-gold-hover">
                </div>
            </div>

            <h4 class="font-heading font-semibold text-primary mb-4 mt-6 border-b pb-2">Contact</h4>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-admin-input label="Email" name="email" type="email" value="{{ old('email', $settings->email) }}" />
                <x-admin-input label="Téléphone" name="phone" value="{{ old('phone', $settings->phone) }}" />
                <x-admin-input label="WhatsApp" name="whatsapp" value="{{ old('whatsapp', $settings->whatsapp) }}" />
                <x-admin-input label="Adresse" name="address" value="{{ old('address', $settings->address) }}" />
            </div>

            <h4 class="font-heading font-semibold text-primary mb-4 mt-6 border-b pb-2">Réseaux sociaux</h4>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <x-admin-input label="Facebook" name="facebook" value="{{ old('facebook', $settings->facebook) }}" />
                <x-admin-input label="Instagram" name="instagram" value="{{ old('instagram', $settings->instagram) }}" />
                <x-admin-input label="LinkedIn" name="linkedin" value="{{ old('linkedin', $settings->linkedin) }}" />
            </div>

            <h4 class="font-heading font-semibold text-primary mb-4 mt-6 border-b pb-2">Livraison</h4>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-admin-input label="Frais de livraison" name="shipping_fee" type="number" value="{{ old('shipping_fee', $settings->shipping_fee) }}" step="0.01" />
            </div>

            <h4 class="font-heading font-semibold text-primary mb-4 mt-6 border-b pb-2">Maintenance</h4>

            <div class="mb-4">
                <label class="inline-flex items-center gap-2">
                    <input type="checkbox" name="maintenance" value="1" {{ $settings->maintenance ? 'checked' : '' }} class="rounded border-gray-300 text-gold focus:ring-gold">
                    <span class="text-sm text-gray-700">Activer le mode maintenance</span>
                </label>
            </div>

            <div class="flex items-center gap-3 mt-6">
                <x-admin-button type="submit" icon="fas fa-save">Enregistrer les paramètres</x-admin-button>
            </div>
        </form>
    </x-admin-card>
</div>
@endsection
