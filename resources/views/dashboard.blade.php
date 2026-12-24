<x-app-layout>
    <x-slot name="header">
        <h2 class="font-heading text-xl font-bold text-[#101310]">Mon espace</h2>
    </x-slot>

    <div class="container-page py-10">
        <div class="card p-8 mb-6">
            <h1 class="font-heading text-2xl font-bold text-[#101310]">Bonjour {{ auth()->user()->name }} 👋</h1>
            <p class="text-[#667067] mt-1">Que souhaitez-vous faire aujourd'hui ?</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <a href="{{ route('orders.mine') }}" class="card card-hover p-6 flex flex-col gap-3">
                <div class="w-11 h-11 rounded-xl bg-[#e8f6eb] text-[#079b3a] flex items-center justify-center"><i class="fas fa-receipt"></i></div>
                <span class="font-semibold text-[#101310]">Mes commandes</span>
                <span class="text-sm text-[#667067]">Suivez l'état de vos achats.</span>
            </a>
            <a href="{{ route('profile.edit') }}" class="card card-hover p-6 flex flex-col gap-3">
                <div class="w-11 h-11 rounded-xl bg-[#e8f6eb] text-[#079b3a] flex items-center justify-center"><i class="fas fa-user-gear"></i></div>
                <span class="font-semibold text-[#101310]">Mon profil</span>
                <span class="text-sm text-[#667067]">Modifiez vos informations.</span>
            </a>
            <a href="{{ route('catalog') }}" class="card card-hover p-6 flex flex-col gap-3">
                <div class="w-11 h-11 rounded-xl bg-[#e8f6eb] text-[#079b3a] flex items-center justify-center"><i class="fas fa-store"></i></div>
                <span class="font-semibold text-[#101310]">Boutique</span>
                <span class="text-sm text-[#667067]">Découvrez nos produits.</span>
            </a>
        </div>
    </div>
</x-app-layout>
