@include('partials.ui-styles')
<div class="page-shell">
<div class="page-card">
<h1> Bewerkt dier </h1>
<hr>
<form action="{{ route('dierens.update', $dieren) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <label for="naam">Naam:</label>
    <input type="text" id="naam" name="naam" value="{{ old('naam', $dieren->naam) }}"><br><br>
    @error('naam')
        <div class="error">{{ $message }}</div>
    @enderror
    <label for="diersoort">Diersoort:</label>
    <input type="text" id="diersoort" name="diersoort"
        value="{{ old('diersoort', $dieren->diersoort) }}"><br><br>
    @error('diersoort')
        <div class="error">{{ $message }}</div>
    @enderror  
    <label for="geboortedatum">Geboortedatum:</label>
    <input type="date" id="geboortedatum" name="geboortedatum"
        value="{{ old('geboortedatum', optional($dieren->geboortedatum)->format('Y-m-d')) }}"><br><br>
    @error('geboortedatum')
        <div class="error">{{ $message }}</div>
    @enderror
    <label for="geslacht">Geslacht:</label>
    <select name="geslacht" id="geslacht">
        <option value="Man" {{ (old('geslacht', $dieren->geslacht) == 'Man') ? 'selected' : '' }}>Man</option>
        <option value="Vrouw" {{ (old('geslacht', $dieren->geslacht) == 'Vrouw') ? 'selected' : '' }}>Vrouw</option>
        <option value="Niet bekend" {{ (old('geslacht', $dieren->geslacht) == 'Niet bekend') ? 'selected' : '' }}>Niet bekend</option>
    </select>
    @error('geslacht')
        <div class="error">{{ $message }}</div>
    @enderror
    <br><br>
    <label for="status">Status:</label>
    <select name="status" id="status">
        <option value="" {{ old('status', $dieren->status) === null ? 'selected' : '' }}>Geen status</option>
        @foreach (\App\Models\Dieren::statuses() as $statusWaarde => $statusLabel)
            <option value="{{ $statusWaarde }}" {{ old('status', $dieren->status) === $statusWaarde ? 'selected' : '' }}>{{ $statusLabel }}</option>
        @endforeach
    </select>
    <br><br>
    <label for="verblijf_id">Verblijf:</label>
    <select name="verblijf_id" id="verblijf_id">
        @foreach ($verblijven as $verblijf)
            <option value="{{ $verblijf->id }}" {{ old('verblijf_id', $dieren->verblijf_id) == $verblijf->id ? 'selected' : '' }}>

                {{ $verblijf->naam }}, {{ $verblijf->diersoort }}
            </option>
        @endforeach
    </select>
    @error('status')
        <div class="error">{{ $message }}</div>
    @enderror
    <br>
    <label for="image">Image:</label>
    <input type="file" id="image" name="image" value="{{ old('image', $dieren->image) }}"><br><br>
    <image src="{{ asset('storage/' . $dieren->image) }}" alt="{{ $dieren->naam }}" style="max-width: 300px;"><br><br>
    <br>
    {{-- <input type="hidden" name="verblijf_id" value="{{ old('verblijf_id', $dieren->verblijf_id) }}"> --}}
    <input type="submit" name="opslaan" value="Opslaan Dier">
</form>
<hr>
</div>
</div>