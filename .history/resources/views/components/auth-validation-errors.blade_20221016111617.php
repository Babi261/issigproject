@props(['errors'])

@if ($errors->any())
    <div {{ $attributes }}>
        {{-- <div class="font-medium text-red-600">
            {{ __('Le mot de passe ou email que vous avez saisi est incorrect, Veuillez réessayer.') }}
        </div> --}}
        <ul class="mt-3 list-disc list-inside text-sm text-red-600">
            @foreach ($errors->all() as $error)
                <li>{{ __('Le mot de passe ou email que vous avez saisi est incorrect, Veuillez réessayer.') }}</li>
            @endforeach
        </ul>
    </div>
@endif
