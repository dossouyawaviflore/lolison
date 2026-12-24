<x-app-layout>
    <x-slot name="header">
        <h2 class="font-heading text-xl font-bold text-[#101310]">Mon profil</h2>
    </x-slot>

    <div class="container-page py-10">
        <div class="max-w-3xl mx-auto space-y-6">
            <div class="card card-pad">
                @include('profile.partials.update-profile-information-form')
            </div>

            <div class="card card-pad">
                @include('profile.partials.update-password-form')
            </div>

            <div class="card card-pad">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
