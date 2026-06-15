@include('partials.ui-styles')
<div class="page-shell">
<div class="topbar">
    <div>
        <h1>Inloggen</h1>
        <p class="muted">Log in om het systeem te gebruiken.</p>
    </div>
    <a class="button-link button-secondary" href="{{ url('/') }}">Home</a>
</div>

<div class="page-card">
    <h2>Log in</h2>

    @if ($errors->any())
        <div class="notice notice-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.attempt') }}" method="POST">
        @csrf
        <label for="email">E-mail</label>
        <input type="text" id="email" name="email" value="{{ old('email') }}" required>

        <label for="password">Wachtwoord</label>
        <input type="password" id="password" name="password" required>

        <label style="display:flex; align-items:center; gap:8px; margin-top:10px;">
            <input type="checkbox" name="remember" value="1" style="width:auto;">
            Onthoud mij
        </label>

        <button type="submit">Inloggen</button>
            <button
        type="submit"
        formaction="{{ route('login.gast') }}">
        Gast
    </button>
    <button type="button" onclick="window.location='{{ url('registreren') }}'">
        Registreren
    </button>
    </form>
    <p class="muted">Testaccounts: admin@example.com, verzorger@example.com (wachtwoord: password)</p>
</div>
</div>
