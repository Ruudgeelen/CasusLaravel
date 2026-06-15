@include('partials.ui-styles')
<div class="page-shell">
<div class="topbar">
    <div>
        <h1>Overzicht zieke dieren</h1>
        <p class="muted">Actueel overzicht van dieren met status ziek.</p>
    </div>
    <div class="page-actions">
        <a class="button-link button-secondary" href="{{ route('dieren.archief.overleden') }}">Overleden dieren</a>
        <a class="button-link button-secondary" href="{{ route('verblijven.index') }}">Terug naar verblijven</a>
    </div>
</div>

<div class="page-card" id="ziek-section">
    <h2>Zieke dieren</h2>
    <hr>

    <form class="inline-form" action="{{ route('dieren.overzicht.ziek') }}" method="GET">
        <label for="zoek_ziek">Zoek:</label>
        <input type="text" id="zoek_ziek" name="zoek_ziek" value="{{ request('zoek_ziek') }}" placeholder="Zoek op naam, diersoort, verblijf of locatie">
        <button type="submit">Zoeken</button>
        <a href="{{ route('dieren.overzicht.ziek') }}">Wis</a>
    </form>

    @if($ziekeDieren->isNotEmpty())
        <p class="muted">Aantal: {{ $ziekeDieren->count() }}</p>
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
                        <th>Verblijf</th>
                        <th>Foto</th>
                        <th>Acties</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ziekeDieren as $dier)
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
                                <a class="button-link button-edit button-small" href="{{ route('dierens.edit', $dier) }}">Wijzig dier</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        @if(request('zoek_ziek'))
            <p class="muted">Geen zieke dieren gevonden voor "<strong>{{ request('zoek_ziek') }}</strong>".</p>
        @else
            <p class="muted">Er zijn op dit moment geen dieren met status ziek.</p>
        @endif
    @endif
</div>
</div>

@if(request('zoek_ziek'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var section = document.getElementById('ziek-section');
            if (section) {
                section.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
            var input = document.getElementById('zoek_ziek');
            if (input) input.focus();
        });
    </script>
@endif
