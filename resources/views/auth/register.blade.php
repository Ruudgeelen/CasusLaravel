@include('partials.ui-styles')

<div class="page-shell">
    <div class="page-card">
        <h2>Account aanmaken</h2>

        @if ($errors->any())
            <div class="notice notice-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('register.store') }}" method="POST">
            @csrf

            <label>Naam</label>
            <input type="text" name="name" required>

            <label>E-mail</label>
            <input type="email" name="email" required>

            <label>Wachtwoord</label>
            <input type="password" name="password" required>

            <button type="submit">
                Registreren
            </button>
        </form>

        <a href="{{ route('login') }}">Terug naar login</a>
    </div>
</div>