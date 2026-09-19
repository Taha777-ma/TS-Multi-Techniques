<x-guest-layout>
    <div>
        <p class="font-jost text-xs font-bold uppercase tracking-[0.18em] text-[#D15031] mb-3">Espace admin</p>
        <h1 class="font-jost text-3xl font-bold tracking-tight text-[#111827]">Bienvenue</h1>
        <p class="mt-2 text-sm leading-relaxed text-[#212B52]/58">
            Connectez-vous pour gérer les projets, services et demandes clients de TS Multi-Techniques.
        </p>
    </div>

    <x-auth-session-status class="mt-6 rounded-xl bg-[#D15031]/10 px-4 py-3 text-sm text-[#D15031]" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="mt-7 space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-semibold text-[#111827] mb-2">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   placeholder="votre@email.com"
                   class="w-full rounded-xl border border-[#212B52]/12 bg-white px-4 py-2.5 text-sm text-[#111827] outline-none transition focus:border-[#D15031] focus:ring-4 focus:ring-[#D15031]/10">
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-600" />
        </div>

        <div>
            <label for="password" class="block text-sm font-semibold text-[#111827] mb-2">Mot de passe</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                   placeholder="Votre mot de passe"
                   class="w-full rounded-xl border border-[#212B52]/12 bg-white px-4 py-2.5 text-sm text-[#111827] outline-none transition focus:border-[#D15031] focus:ring-4 focus:ring-[#D15031]/10">
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-red-600" />
        </div>

        <div class="flex items-center justify-between gap-4">
            <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-[#212B52]/58">
                <input id="remember_me" type="checkbox" name="remember"
                       class="rounded border-[#212B52]/20 text-[#D15031] shadow-sm focus:ring-[#D15031]">
                Se souvenir de moi
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm font-medium text-[#212B52]/58 hover:text-[#D15031] transition-colors" href="{{ route('password.request') }}">
                    Mot de passe oublié ?
                </a>
            @endif
        </div>

        <button type="submit" class="w-full rounded-full bg-[#111827] px-6 py-3 text-sm font-bold text-white transition-colors hover:bg-[#D15031]">
            Se connecter
        </button>

    </form>
</x-guest-layout>
