<x-guest-layout>
    <div class="mb-6">
        <h1 class="font-heading text-2xl font-bold text-[#101310]">Créer un compte</h1>
        <p class="text-sm text-[#667067] mt-1">Rejoignez la communauté LOLI'SON GLOBAL.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        @if(request('redirect'))
            <input type="hidden" name="redirect" value="{{ request('redirect') }}">
        @endif

        <div>
            <x-input-label for="name" value="Nom complet" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Jean Dupont" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="email" value="Adresse email" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="vous@exemple.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="phone" value="Téléphone" />
            <div class="flex mt-1">
                <span class="inline-flex items-center px-3 rounded-l-xl border border-r-0 border-[#e1e7e2] bg-[#f5f8f5] text-[#667067] text-sm font-semibold select-none">+228</span>
                <input id="phone" type="text" name="phone" value="{{ old('phone') }}" required maxlength="8" pattern="[0-9]{8}" oninput="this.value=this.value.replace(/\D/g,'').slice(0,8)" autocomplete="tel" placeholder="00 00 00 00" class="block w-full rounded-r-xl border-[#e1e7e2] bg-white text-sm shadow-sm focus:border-[#079b3a] focus:ring-[#079b3a]">
            </div>
            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="address" value="Adresse de livraison" />
            <x-text-input id="address" class="block mt-1 w-full" type="text" name="address" :value="old('address')" required autocomplete="street-address" placeholder="Quartier, rue, point de repère..." />
            <x-input-error :messages="$errors->get('address')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="city" value="Ville" />
            <x-text-input id="city" class="block mt-1 w-full" type="text" name="city" :value="old('city', 'Lomé')" required autocomplete="address-level2" placeholder="Lomé" />
            <x-input-error :messages="$errors->get('city')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" value="Mot de passe" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password_confirmation" value="Confirmer le mot de passe" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <button type="submit" class="btn-primary w-full btn-lg">
            <i class="fas fa-user-plus"></i> Créer mon compte
        </button>

        <p class="text-center text-sm text-[#667067]">
            Déjà inscrit ?
            <a href="{{ route('login', request('redirect') ? ['redirect' => request('redirect')] : []) }}" class="font-semibold text-[#079b3a] hover:underline">Se connecter</a>
        </p>
    </form>
</x-guest-layout>
