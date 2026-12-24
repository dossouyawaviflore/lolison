<x-guest-layout>
    <div class="mb-6">
        <h1 class="font-heading text-2xl font-bold text-[#101310]">Connexion</h1>
        <p class="text-sm text-[#667067] mt-1">Ravi de vous revoir sur LOLI'SON GLOBAL.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        @if(request('redirect'))
            <input type="hidden" name="redirect" value="{{ request('redirect') }}">
        @endif

        <div>
            <x-input-label for="email" value="Adresse email" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="vous@exemple.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" value="Mot de passe" />
            <div class="relative mt-1" x-data="{ show: false }">
                <input id="password" x-bind:type="show ? 'text' : 'password'" type="password"
                    name="password" required autocomplete="current-password" placeholder="••••••••"
                    class="block w-full pr-10 rounded-xl border-[#e1e7e2] bg-white text-sm shadow-sm focus:border-[#079b3a] focus:ring-[#079b3a]" />
                <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-[#079b3a] transition-colors">
                    <i class="fas" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-[#667067]">
                <input id="remember_me" type="checkbox" class="rounded border-[#e1e7e2] text-[#079b3a] shadow-sm focus:ring-[#079b3a]" name="remember">
                Se souvenir de moi
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm font-semibold text-[#079b3a] hover:underline" href="{{ route('password.request') }}">
                    Mot de passe oublié ?
                </a>
            @endif
        </div>

        <button type="submit" class="btn-primary w-full btn-lg">
            <i class="fas fa-arrow-right-to-bracket"></i> Se connecter
        </button>

        <p class="text-center text-sm text-[#667067]">
            Pas encore de compte ?
            <a href="{{ route('register', request('redirect') ? ['redirect' => request('redirect')] : []) }}" class="font-semibold text-[#079b3a] hover:underline">Créer un compte</a>
        </p>
    </form>
</x-guest-layout>
