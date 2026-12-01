<x-guest-layout>
    <x-auth-card>
        <x-slot name="logo">
            {{-- <a href="/">
                <img src="img/logo.png" alt="" width="120" height="110" style="margin: 0 auto;">
            </a> --}}
        </x-slot>

        <div class="mt-2 text-sm text-gray-600">
            <a href="/" class="m-4">
                <img src="img/logo.png" alt="" width="100" height="100" style="margin: 0 auto;">
            </a>
           <p style="text-align: center; font-size: 15px;"> {{ __('Pour trouver votre compte, veuillez saisir votre adresse éléctronique pour voir votre nouvelle mot de passe.') }} </p>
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
