@extends("layout.app")
@section('title', "Réinitialiser le mot de passe")
@section("content")
<div class="mx-auto max-w-md px-4 py-12 sm:py-16">
  <x-ui.auth-card>
    <h1 class="font-display text-2xl font-bold tracking-tight text-ink sm:text-3xl">Nouveau mot de passe</h1>

    @if (session('status'))
      <x-ui.alert class="mt-4">
        {{ session('status') }}
      </x-ui.alert>
    @endif

    <x-form-errors />

    <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-5">
      @csrf
      <input type="hidden" name="token" value="{{ $token }}">

      <x-ui.field for="email" label="Adresse e-mail" size="sm">
        <x-ui.input id="email" name="email" type="email" required autocomplete="email" value="{{ old('email') }}" class="mt-1.5" />
        <p class="mt-1 text-xs text-ink/50">Utilise l'adresse e-mail du compte pour lequel tu as demandé le lien.</p>
        @error('email')
          <p class="mt-1 text-xs text-terracotta-600">{{ $message }}</p>
        @enderror
      </x-ui.field>

      <x-ui.field for="password" label="Nouveau mot de passe" size="sm">
        <x-ui.input id="password" name="password" type="password" required autocomplete="new-password" class="mt-1.5" />
        @error('password')
          <p class="mt-1 text-xs text-terracotta-600">{{ $message }}</p>
        @enderror
      </x-ui.field>

      <x-ui.field for="password_confirmation" label="Confirmer" size="sm">
        <x-ui.input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="mt-1.5" />
      </x-ui.field>

      <x-ui.button type="submit" class="w-full">
        Réinitialiser le mot de passe
      </x-ui.button>
    </form>
  </x-ui.auth-card>
</div>
@endsection
