@include('partials.ui-styles')
<div class="page-shell">
<div class="topbar">
    <div>
        <h1>Archief overleden dieren</h1>
        <p class="muted">Historisch overzicht van dieren met status overleden.</p>
    </div>
    <div class="page-actions">
        <a class="button-link button-secondary" href="{{ route('dieren.overzicht.ziek') }}">Zieke dieren</a>
        <a class="button-link button-secondary" href="{{ route('verblijven.index') }}">Terug naar verblijven</a>
    </div>
</div>

<div class="page-card" id="archief-section">
    <h2>Overleden dieren</h2>
    <hr>

    <form class="inline-form" action="{{ route('dieren.archief.overleden') }}" method="GET">
        <label for="zoek_overleden">Zoek:</label>
        <input type="text" id="zoek_overleden" name="zoek_overleden" value="{{ request('zoek_overleden') }}" placeholder="Zoek op naam, diersoort, verblijf of locatie">
        <button type="submit">Zoeken</button>
        <a href="{{ route('dieren.archief.overleden') }}">Wis</a>
    </form>

    @if($overledenDieren->isNotEmpty())
        <p class="muted">Aantal: {{ $overledenDieren->count() }}</p>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Naam</th>
                        <th>Diersoort</th>
                        <th>Geboortedatum</th>
                        <th>Leeftijd</th>
                        <th>Geslacht</th>
                        <th>Status</th>
                        <th>Laatst verblijf</th>
                        <th>Foto</th>
                        <th>Verwijder</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($overledenDieren as $dier)
                        <tr>
                            <td><strong>{{ $dier->naam }}</strong></td>
                            <td>{{ $dier->diersoort }}</td>
                            <td>{{ optional($dier->geboortedatum)->format('d-m-Y') ?? 'Onbekend' }}</td>
                            <td>{{ $dier->leeftijd !== null ? $dier->leeftijd . ' jaar' : 'Onbekend' }}</td>
                            <td>{{ $dier->geslacht ?? 'Onbekend' }}</td>
                            <td>{{ $dier->status_label }}</td>
                            <td onclick="window.location.href='{{ route('verblijven.show', $dier->verblijf->id) }}'" style="cursor: pointer;">
                                {{ optional($dier->verblijf)->naam ?? 'Onbekend' }}
                            </td>
                            <td>
                                @if($dier->image)
                                    <img src="{{ asset('storage/' . $dier->image) }}" alt="{{ $dier->naam }}" style="max-width: 100px;">
                                @else
                                    Geen afbeelding beschikbaar.
                                @endif
                            </td>
                            <td>
                                <form class="table-action-form" action="{{ route('dierens.destroy', $dier) }}" method="POST" onsubmit="return confirm('Weet je zeker dat je dit overleden dier definitief wilt verwijderen?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="button-danger button-small">Verwijder</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        @if(request('zoek_overleden'))
            <p class="muted">Geen overleden dieren gevonden voor "<strong>{{ request('zoek_overleden') }}</strong>".</p>
        @else
            <p class="muted">Er zijn nog geen overleden dieren in het archief.</p>
        @endif
    @endif
</div>
</div>

@if(request('zoek_overleden'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var section = document.getElementById('archief-section');
            if (section) {
                section.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
            var input = document.getElementById('zoek_overleden');
            if (input) input.focus();
        });
    </script>
@endif
