<x-guest-layout>
    <div class="mb-6">
        <h1 class="font-heading text-2xl font-bold text-[#101310]">Mot de passe oublié</h1>
        <p class="text-sm text-[#667067] mt-1">Indiquez votre email, nous vous enverrons un lien de réinitialisation.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="email" value="Adresse email" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus placeholder="vous@exemple.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <button type="submit" class="btn-primary w-full btn-lg">
            <i class="fas fa-paper-plane"></i> Envoyer le lien
        </button>

        <p class="text-center text-sm text-[#667067]">
            <a href="{{ route('login') }}" class="font-semibold text-[#079b3a] hover:underline">Retour à la connexion</a>
        </p>
    </form>
</x-guest-layout>
