<x-guest-layout>
    <x-auth-card>
        <x-slot name="logo">
            {{-- <a href="/">
                <img src="img/logo.png" alt="" width="120" height="110" style="margin: 0 auto;">
            </a> --}}
        </x-slot>

        <div class="mt-2 text-sm text-gray-600">
            <h1 class="auth-title">Mot de passe oublié ?</h1>
            <p class="auth-intro">{{ __('Saisissez l’adresse e-mail de votre compte pour recevoir un lien de réinitialisation.') }}</p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <!-- Validation Errors -->
        <x-auth-validation-errors class="mb-4" :errors="$errors" />

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <!-- Email Address -->
            <div>
                <x-label for="email" :value="__('Email')" />

                <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            </div>

            <div class="flex items-center justify-end mt-4">
                <x-button style="background-color: #157347;">
                    {{ __('ENVOYER') }}
                </x-button>
            </div>
        </form>
    </x-auth-card>
</x-guest-layout>
