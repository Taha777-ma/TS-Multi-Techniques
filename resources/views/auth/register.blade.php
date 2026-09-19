<x-guest-layout>
    <div>
        <p class="font-jost text-xs font-bold uppercase tracking-[0.18em] text-[#D15031] mb-3">Création de compte</p>
        <h1 class="font-jost text-3xl font-bold tracking-tight text-[#111827]">Créer un accès</h1>
        <p class="mt-2 text-sm leading-relaxed text-[#212B52]/58">
            Créez un compte administrateur pour accéder au tableau de bord TS Multi-Techniques.
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="mt-7 space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-sm font-semibold text-[#111827] mb-2">Nom complet</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                   placeholder="Votre nom"
                   class="w-full rounded-xl border border-[#212B52]/12 bg-white px-4 py-2.5 text-sm text-[#111827] outline-none transition focus:border-[#D15031] focus:ring-4 focus:ring-[#D15031]/10">
            <x-input-error :messages="$errors->get('name')" class="mt-2 text-sm text-red-600" />
        </div>

        <div>
            <label for="email" class="block text-sm font-semibold text-[#111827] mb-2">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                   placeholder="votre@email.com"
                   class="w-full rounded-xl border border-[#212B52]/12 bg-white px-4 py-2.5 text-sm text-[#111827] outline-none transition focus:border-[#D15031] focus:ring-4 focus:ring-[#D15031]/10">
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-600" />
        </div>

        <div>
            <label for="password" class="block text-sm font-semibold text-[#111827] mb-2">Mot de passe</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                   placeholder="Choisir un mot de passe"
                   class="w-full rounded-xl border border-[#212B52]/12 bg-white px-4 py-2.5 text-sm text-[#111827] outline-none transition focus:border-[#D15031] focus:ring-4 focus:ring-[#D15031]/10">
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-red-600" />
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-semibold text-[#111827] mb-2">Confirmer le mot de passe</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                   placeholder="Confirmer le mot de passe"
                   class="w-full rounded-xl border border-[#212B52]/12 bg-white px-4 py-2.5 text-sm text-[#111827] outline-none transition focus:border-[#D15031] focus:ring-4 focus:ring-[#D15031]/10">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-sm text-red-600" />
        </div>

        <button type="submit" class="w-full rounded-full bg-[#111827] px-6 py-3 text-sm font-bold text-white transition-colors hover:bg-[#D15031]">
            Créer le compte
        </button>

        <p class="text-center text-sm text-[#212B52]/58">
            Déjà inscrit ?
            <a href="{{ route('login') }}" class="font-semibold text-[#111827] hover:text-[#D15031] transition-colors">Se connecter</a>
        </p>
    </form>
</x-guest-layout>
