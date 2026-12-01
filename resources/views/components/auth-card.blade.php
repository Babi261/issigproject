
<div class="auth-shell">
    <a class="auth-brand" href="{{ url('/') }}">
        <img src="{{ asset('img/logo.png') }}" alt="Logo Paositra Malagasy">
        <span>PAOSITRA MALAGASY</span>
    </a>

    <div class="auth-card">
        {{ $slot }}
    </div>
</div>
