@include('partials.ui-styles')
<div class="page-shell">
<div class="page-card">
<h2>Voeg een nieuw verblijf toe</h2>
<hr>
<form action="{{ route('verblijven.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <label for="naam">Naam:</label>
    <input type="text" name="naam" id="naam" value="{{ old('naam') }}">
    @error('naam')
        <div class="error">{{ $message }}</div>
    @enderror
    <br>
    <label for="locatie">Locatie:</label>
    <input type="text" name="locatie" id="locatie" value="{{ old('locatie') }}">
    @error('locatie')
        <div class="error">{{ $message }}</div>
    @enderror
    <br>
    <label for="capaciteit">Capaciteit:</label>
    <input type="number" name="capaciteit" id="capaciteit" value="{{ old('capaciteit') }}">
    @error('capaciteit')
        <div class="error">{{ $message }}</div>
    @enderror
    <br>
    <label for="beschrijving">Beschrijving:</label>
    <textarea name="beschrijving" id="beschrijving" value="{{ old('beschrijving') }}"></textarea>
    @error('beschrijving')
        <div class="error">{{ $message }}</div>
    @enderror
    <br>
    <label for="diersoort">Diersoort:</label>
    <input type="text" name="diersoort" id="diersoort" value="{{ old('diersoort') }}">
    @error('diersoort')
        <div class="error">{{ $message }}</div>
    @enderror
    <br>
    <label for="voerschema">Voertijd:</label>
    <input type="time" name="voerschema" id="voerschema" value="{{ old('voerschema') }}">
    @error('voerschema')
        <div class="error">{{ $message }}</div>
    @enderror
    <br>
    <label for="image">Image:</label>
    <input type="file" name="image" id="image" value="{{ old('image') }}">
    <br>
    <button type="submit">Toevoegen</button>
</form>
<hr>
</div>
</div>