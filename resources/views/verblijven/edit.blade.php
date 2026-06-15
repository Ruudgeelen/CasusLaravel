@include('partials.ui-styles')
<div class="page-shell">
<div class="page-card">
<h1> Bewerkt Verblijf </h1>
<hr>
<form action="{{ route('verblijven.update', $verblijf) }}" method="POST" enctype="multipart/form-data">    @csrf
    @method('PUT')
    <label for="naam">Naam:</label>
    <input type="text" id="naam" name="naam" value="{{ old('naam', $verblijf->naam) }}"><br><br>
    @error('naam')
        <div class="error">{{ $message }}</div>
    @enderror
    <label for="beschrijving">Beschrijving:</label><br>
    <textarea id="beschrijving" name="beschrijving" rows="10" cols="30">{{ old('beschrijving', $verblijf->beschrijving) }}</textarea><br><br>
    @error('beschrijving')
        <div class="error">{{ $message }}</div>
    @enderror
    <label for="locatie">Locatie:</label>
    <input type="text" id="locatie" name="locatie" value="{{ old('locatie', $verblijf->locatie) }}"><br><br>
    @error('locatie')
        <div class="error">{{ $message }}</div>
    @enderror
    <label for="capaciteit">Capaciteit:</label>
    <input type="number" id="capaciteit" name="capaciteit" value="{{ old('capaciteit', $verblijf->capaciteit) }}"><br><br>
    @error('capaciteit')
        <div class="error">{{ $message }}</div>
    @enderror
    <label for="diersoort">Diersoort:</label>
    <input type="text" id="diersoort" name="diersoort" value="{{ old('diersoort', $verblijf->diersoort) }}"><br><br>
    @error('diersoort')
        <div class="error">{{ $message }}</div>
    @enderror
    <label for="voerschema">Voertijd:</label>
    <input type="time" id="voerschema" name="voerschema" value="{{ old('voerschema', $verblijf->voerschema) }}"><br><br>
    @error('voerschema')
        <div class="error">{{ $message }}</div>
    @enderror
    <label for="image">Image:</label>
    <input type="file" id="image" name="image" value="{{ old('image', $verblijf->image) }}"><br><br>
    <image src="{{ asset('storage/' . $verblijf->image) }}" alt="{{ $verblijf->naam }}" style="max-width: 300px;"><br><br>
    <br>
    <input type="submit" name="opslaan" value="Opslaan verblijf">
</form>
<hr>
</div>
</div>