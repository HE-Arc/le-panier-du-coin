@extends("layout.app")
@section('title', "Se connecter")
@section("content")
    <div class="mx-auto max-w-md px-4 py-12 sm:py-16">
        <!-- Logo + retour (page centrée) -->
        <div class="mb-8 text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2">
                <span class="grid h-11 w-11 place-items-center rounded-2xl bg-terracotta-100 text-terracotta-600" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6">
                        <path d="M3 8h18l-1.6 9.2a2 2 0 0 1-2 1.8H6.6a2 2 0 0 1-2-1.8L3 8Z"/>
                        <path d="M8 8 10 3M16 8 14 3"/>
                        <path d="M9.5 12v3M14.5 12v3"/>
                    </svg>
                </span>
                <span class="font-display text-xl font-bold tracking-tight text-ink">Le Panier du <span class="text-terracotta-600">coin</span></span>
            </a>
            <p class="mt-4 text-sm">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 font-semibold text-ink/60 hover:text-terracotta-600">
                    <span aria-hidden="true">←</span> Retour à l'accueil
                </a>
            </p>
        </div>

        <!-- Carte de connexion -->
        <x-ui.auth-card>
            <h1 class="font-display text-2xl font-bold tracking-tight text-ink sm:text-3xl">Se connecter</h1>
            <p class="mt-2 text-sm leading-relaxed text-ink/65">Heureux de te revoir&nbsp;! Retrouve tes annonces, tes demandes et tes messages.</p>

            @if (session('status'))
                <x-ui.alert class="mt-4">
                    {{ session('status') }}
                </x-ui.alert>
            @endif

            <x-form-errors />

            <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-5">
                @csrf
                <x-ui.field for="email" label="Adresse e-mail" size="sm">
                    <x-ui.input id="email" name="email" type="email" required autocomplete="email" placeholder="camille@exemple.fr" value="{{ old('email') }}" class="mt-1.5" />
                    @error('email')
                        <p class="mt-1 text-xs text-terracotta-600">{{ $message }}</p>
                    @enderror
                </x-ui.field>

                <x-ui.field for="mot-de-passe" label="Mot de passe" size="sm">
                    <div class="relative">
                        <x-ui.input id="mot-de-passe" name="password" type="password" required autocomplete="current-password" placeholder="Ton mot de passe" class="mt-1.5 pr-12" />
                        <button type="button" data-toggle-password="mot-de-passe" aria-pressed="false" class="absolute inset-y-0 right-0 grid w-12 place-items-center rounded-r-xl text-ink/50 hover:text-ink"
                                aria-label="Afficher le mot de passe">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5" aria-hidden="true">
                                <path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                </x-ui.field>

                <div class="flex items-center justify-between gap-3">
                    <x-ui.checkbox id="rester-connecte" name="remember" value="1" label="Rester connecté" :checked="old('remember')" />
                    <a href="{{ route('password.request') }}" class="text-sm font-semibold text-terracotta-600 hover:text-terracotta-700">Mot de passe oublié&nbsp;?</a>
                </div>

                <x-ui.button class="w-full">
                    Se connecter
                </x-ui.button>
            </form>

            <p class="mt-6 border-t border-ink/10 pt-5 text-center text-sm text-ink/70">
                Pas encore de compte&nbsp;?
                <a href="{{ route('register') }}" class="font-semibold text-terracotta-600 hover:text-terracotta-700">Créer un compte</a>
            </p>
        </x-ui.auth-card>

        <p class="mt-6 flex items-center justify-center gap-1.5 text-center text-xs text-ink/45">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-3.5 w-3.5" aria-hidden="true">
                    <rect x="4" y="10" width="16" height="10" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                </svg>
                Protégé par connexion chiffrée
        </p>
    </div>
@endsection
