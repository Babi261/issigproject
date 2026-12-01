@props(['errors'])

@if ($errors->any())
    <div {{ $attributes }}>
        <div class="font-medium text-red-600">
           <P style="text-align: center;"> {{ __('Le mot de passe ou email que vous avez saisi est incorrect, Veuillez réessayer.') }} </P>
        </div>
        {{-- <ul class="mt-3 list-disc list-inside text-sm text-red-600">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul> --}}
    </div>
@endif
