<x-guest-layout>
    <div class="mb-6">
        <h1 class="font-heading text-2xl font-bold text-[#101310]">Vérifiez votre email</h1>
        <p class="text-sm text-[#667067] mt-1">Merci pour votre inscription ! Avant de commencer, vérifiez votre adresse email en cliquant sur le lien que nous venons de vous envoyer. Si vous ne l'avez pas reçu, nous pouvons vous en renvoyer un.</p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-medium text-sm text-[#057b2d] bg-[#e8f6eb] border border-[#cfe8d6] rounded-xl px-4 py-3">
            Un nouveau lien de vérification a été envoyé à l'adresse fournie lors de l'inscription.
        </div>
    @endif

    <div class="mt-4 flex flex-col sm:flex-row items-center justify-between gap-4">
        <form method="POST" action="{{ route('verification.send') }}" class="w-full sm:w-auto">
            @csrf
            <button type="submit" class="btn-primary w-full sm:w-auto">
                <i class="fas fa-paper-plane"></i> Renvoyer l'email
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm font-semibold text-[#667067] hover:text-red-600 transition-colors">
                Se déconnecter
            </button>
        </form>
    </div>
</x-guest-layout>
