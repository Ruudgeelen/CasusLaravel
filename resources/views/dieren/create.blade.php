@include('partials.ui-styles')
<div class="page-shell">
<div class="page-card">
<h2> Voeg een nieuw dier toe </h2>
<hr>
@if(session('capaciteit_melding'))
    <div style="background-color: #fff3cd; color: #856404; padding: 12px; margin-bottom: 16px; border: 1px solid #ffeeba; border-radius: 4px;">
        {{ session('capaciteit_melding') }}
    </div>
@endif

@if(isset($verblijf) && $verblijf)
    <p><strong>Verblijf capaciteit:</strong> {{ $aantalDieren }} / {{ $verblijf->capaciteit }}</p>
    @if($isVol)
        <div style="background-color: #f8d7da; color: #721c24; padding: 12px; margin-bottom: 16px; border: 1px solid #f5c6cb; border-radius: 4px;">
            Dit verblijf heeft de maximale capaciteit bereikt. Je kunt toch doorgaan als je dat wilt.
        </div>
    @endif
@endif

<form action="{{ route('dierens.store') }}" method="POST" enctype="multipart/form-data" @if(isset($isVol) && $isVol) onsubmit="return confirmFullCapacity(this);" @endif>
    @csrf
    <label for="naam">Naam:</label>
    <input type="text" name="naam" id="naam" value="{{ old('naam') }}">
    @error('naam')
        <div class="error">{{ $message }}</div>
    @enderror
    <br>
    <label for="diersoort">Diersoort:</label>
    <input type="text" name="diersoort" id="diersoort" value="{{ request('verblijf_diersoort')}}">
    @error('diersoort')
        <div class="error">{{ $message }}</div>
    @enderror
    <br>
    <label for="geboortedatum">Geboortedatum:</label>
    <input type="date" name="geboortedatum" id="geboortedatum" value="{{ old('geboortedatum') }}">
    @error('geboortedatum')
        <div class="error">{{ $message }}</div>
    @enderror
    <br>
    <label for="geslacht">Geslacht:</label>
    <select name="geslacht" id="geslacht" value="{{ old('geslacht') }}">
        <option value="Man" {{ old('geslacht') == 'Man' ? 'selected' : '' }}>Man</option>
        <option value="Vrouw" {{ old('geslacht') == 'Vrouw' ? 'selected' : '' }}>Vrouw</option>
        <option value="Niet bekend" {{ old('geslacht') == 'Niet bekend' ? 'selected' : '' }}>Niet bekend</option>
    </select>
    @error('geslacht')
        <div class="error">{{ $message }}</div>
    @enderror
    <br>
    <label for="status">Status:</label>
    <select name="status" id="status">
        <option value="" {{ old('status') === null ? 'selected' : '' }}>Geen status</option>
        @foreach (\App\Models\Dieren::statuses() as $statusWaarde => $statusLabel)
            <option value="{{ $statusWaarde }}" {{ old('status') === $statusWaarde ? 'selected' : '' }}>{{ $statusLabel }}</option>
        @endforeach
    </select>
    @error('status')
        <div class="error">{{ $message }}</div>
    @enderror
    <br>
    <label for="image">Image:</label>
    <input type="file" name="image" id="image" value="{{ old('image') }}">
    <br>
    <input type="hidden" name="verblijf_id" value="{{ request('verblijf_id') }}">
    <input type="hidden" name="bevestig_vol" value="0">
    <button type="submit">Voeg dier toe</button>
</form>

@if(isset($isVol) && $isVol)
<script>
function confirmFullCapacity(form) {
    if (confirm('Dit verblijf heeft de maximale capaciteit bereikt. Wil je toch doorgaan?')) {
        form.querySelector('input[name="bevestig_vol"]').value = '1';
        return true;
    }

    return false;
}
</script>
@endif
</div>
</div>