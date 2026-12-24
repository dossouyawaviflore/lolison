<x-guest-layout>
    <div class="mb-6">
        <h1 class="font-heading text-2xl font-bold text-[#101310]">Zone sécurisée</h1>
        <p class="text-sm text-[#667067] mt-1">Veuillez confirmer votre mot de passe avant de continuer.</p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="password" value="Mot de passe" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <button type="submit" class="btn-primary w-full btn-lg">
            <i class="fas fa-shield-halved"></i> Confirmer
        </button>
    </form>
</x-guest-layout>
