<section>
    <header class="mb-6">
        <h2 class="font-heading text-lg font-semibold text-[#101310]">Informations du profil</h2>
        <p class="mt-1 text-sm text-[#667067]">Ces informations (téléphone, adresse et ville) sont obligatoires pour ajouter un produit au panier et commander.</p>
    </header>

    @unless($user->hasCompleteProfile())
        <div class="mb-5 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 px-4 py-3 text-sm flex items-start gap-2">
            <i class="fas fa-triangle-exclamation mt-0.5"></i>
            <span>Complétez votre téléphone, votre adresse et votre ville pour pouvoir utiliser votre panier.</span>
        </div>
    @endunless

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-5">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" value="Nom complet" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" value="Adresse email" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-2">
                    <p class="text-sm text-[#667067]">
                        Votre adresse email n'est pas vérifiée.
                        <button form="send-verification" class="underline font-semibold text-[#079b3a] hover:text-[#057b2d]">
                            Cliquez ici pour renvoyer l'email de vérification.
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-[#057b2d]">Un nouveau lien de vérification a été envoyé à votre adresse email.</p>
                    @endif
                </div>
            @endif
        </div>

        <div>
            <x-input-label for="phone" value="Téléphone" />
            <div class="flex mt-1">
                <span class="inline-flex items-center px-3 rounded-l-xl border border-r-0 border-[#e1e7e2] bg-[#f5f8f5] text-[#667067] text-sm font-semibold select-none">+228</span>
                <input id="phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}" required maxlength="8" pattern="[0-9]{8}" oninput="this.value=this.value.replace(/\D/g,'').slice(0,8)" autocomplete="tel" placeholder="00 00 00 00" class="block w-full rounded-r-xl border-[#e1e7e2] bg-white text-sm shadow-sm focus:border-[#079b3a] focus:ring-[#079b3a]">
            </div>
            <x-input-error class="mt-2" :messages="$errors->get('phone')" />
        </div>

        <div>
            <x-input-label for="address" value="Adresse de livraison" />
            <x-text-input id="address" name="address" type="text" class="mt-1 block w-full" :value="old('address', $user->address)" required autocomplete="street-address" placeholder="Quartier, rue, point de repère..." />
            <x-input-error class="mt-2" :messages="$errors->get('address')" />
        </div>

        <div>
            <x-input-label for="city" value="Ville" />
            <x-text-input id="city" name="city" type="text" class="mt-1 block w-full" :value="old('city', $user->city ?? 'Lomé')" required autocomplete="address-level2" placeholder="Lomé" />
            <x-input-error class="mt-2" :messages="$errors->get('city')" />
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="btn-primary"><i class="fas fa-floppy-disk"></i> Enregistrer</button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm font-semibold text-[#057b2d]">
                    Enregistré.
                </p>
            @endif
        </div>
    </form>
</section>
