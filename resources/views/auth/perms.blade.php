@include('partials.ui-styles')
<div class="page-shell">
  <div> 
  <p> Geef user perms </p>
    <form action="{{ route('user.role.update') }}" method="POST">
        @csrf
        <label for="user_id">Selecteer gebruiker:</label>
        <select name="user_id" id="user_id" required>
            @foreach($users as $user)
                <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }}) - Huidige rol: {{ $user->role }}</option>
            @endforeach
        </select>
    
        <label for="role">Selecteer nieuwe rol:</label>
        <select name="role" id="role" required>
            <option value="admin">Admin</option>
            <option value="verzorger">Verzorger</option>
            <option value="bezoeker">Bezoeker</option>
        </select>
    
        <button type="submit">Update rol</button>
    </form>
    <button type="button" onclick="window.location='{{ url('/') }}'">
        Terug naar home
</div>
<div>
 <h2> Lijst van role perms </h2>

    <ul>
        <li><strong>Admin:</strong> Volledige toegang tot alle functies, inclusief gebruikersbeheer en systeeminstellingen.</li>
        <li><strong>Verzorger:</strong> Toegang tot dieren- en verblijfsbeheer, maar geen toegang tot gebruikersbeheer of systeeminstellingen.</li>
        <li><strong>Bezoeker:</strong> Alleen leesrechten voor dieren- en verblijfsinformatie, geen bewerkingsrechten.</li>
    </ul>
</div>