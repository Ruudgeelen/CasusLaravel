@include('partials.ui-styles')
@php
    $kanVerblijfBeheren = auth()->user()->isAdmin();
    $kanCapaciteitZien = auth()->user()->isAdmin() || auth()->user()->isVerzorger();
    $kanOverledenArchiefZien = auth()->user()->isAdmin() || auth()->user()->isVerzorger();
@endphp
<div class="page-shell">
<div class="topbar">
    <div>
        <h1>Alle verblijven</h1>
        <p class="muted">Ingelogd als {{ auth()->user()->name }} ({{ auth()->user()->role }})</p>
    </div>
    <div class="page-actions">
        @if ($kanVerblijfBeheren)
            <a class="button-link button-secondary" href="{{ route('user.role') }}">User Role</a>
        @endif
        @if ($kanOverledenArchiefZien)
            <a class="button-link button-secondary" href="{{ route('dieren.overzicht.ziek') }}">Zieke dieren</a>
            <a class="button-link button-secondary" href="{{ route('dieren.archief.overleden') }}">Overleden dieren</a>
        @endif
        <a class="button-link button-secondary" href="{{ route('logout.get') }}">Uitloggen</a>
    </div>
</div>

<div class="page-card">
    <h1>Alle verblijven</h1>
    <hr>

    @if(isset($voerschemaRegels))
    <div class="section-card" style="background: linear-gradient(160deg, #f6faf5 0%, #eaf4e9 100%);">
        <h2 style="margin-bottom: 6px;">Voerschema planner</h2>
        <p class="muted" style="margin-top: 0; margin-bottom: 12px;">Overzicht van alle verblijven op voertijd.</p>
        
        <ul id="voerschema-planner" style="margin: 0; padding-left: 20px; display: grid; gap: 8px;">
            @php $i = 0; @endphp
            @foreach($voerschemaRegels as $regel)
                @if(isset($regel['isPast']) && $regel['isPast'] != 1)
                    @php $i++; @endphp
                    <li class="planner-item" style="{{ $i > 3 ? 'display:none;' : '' }}" data-extra-item="true">
                        <span style="display:inline-block; min-width:64px; font-weight:700; color:#365d39;">
                            {{ $regel['tijd'] ?? '' }} |
                        </span>
                        <span onclick="window.location.href='{{ route('verblijven.show', $regel['verblijf_id']) }}'" style="cursor: pointer;">
                            {{ $regel['verblijf'] ?? '' }}
                        </span>
                        <span>({{ $regel['diersoort'] ?? '' }})</span>
                    </li>
                @endif
            @endforeach
        </ul>
        @if($i > 3)
            <button type="button" id="planner-toggle" class="button-link button-secondary button-small" style="margin-top: 12px;">
                Toon meer
            </button>
        @endif
    </div>
@endif


    <form action="{{ route('verblijven.index') }}" method="GET" style="margin-bottom: 20px;">
        <label for="zoek_verblijf">Zoek verblijf:</label>
        <input type="text" id="zoek_verblijf" name="zoek_verblijf" value="{{ request('zoek_verblijf') }}" placeholder="Zoek op naam, diersoort of locatie">
        <button type="submit">Zoeken</button>
        <a href="{{ route('verblijven.index') }}">Wis</a>
    </form>

    <table id="verblijven-list">
        <thead>
            <tr>
                <th>Naam</th>
                <th>Diersoort</th>
                <th>Locatie</th>
                @if ($kanCapaciteitZien)
                <th>Bezetting</th>
                @endif
                <th>Beschrijving</th>
                <th>Acties</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($verblijven as $verblijf)
                <tr>
                                                <td onclick="window.location.href='{{ route('verblijven.show', $verblijf->id) }}'" style="cursor: pointer;">
                                <strong>{{ $verblijf->naam ?? 'Onbekend' }}</strong>
                            </td>
                    <td>{{ $verblijf->diersoort }}</td>
                    <td>{{ $verblijf->locatie }}</td>
                    @if ($kanCapaciteitZien)
                        <td>{{ $verblijf->dieren_count }} / {{ $verblijf->capaciteit }}</td>
                    @endif
                    <td>{{ $verblijf->beschrijving }}</td>
                    <td>
                        <div class="table-actions">
                            <a class="button-link button-small" href="{{ route('verblijven.show', $verblijf->id) }}">Bekijk</a>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
            </table>
            <br>
        @if ($kanVerblijfBeheren)
            <tr>
                <td colspan="6"><a class="button-link" href="{{ route('verblijven.create') }}">Voeg een nieuw verblijf toe</a></td>
            </tr>
        @endif
    <hr>
</div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var plannerKnop = document.getElementById('planner-toggle');
        var plannerItems = document.querySelectorAll('#voerschema-planner .planner-item:nth-child(n+4)');

        if (plannerKnop) {
            plannerKnop.addEventListener('click', function () {
                var isIngeklapt = plannerKnop.textContent.trim() === 'Toon meer';

                plannerItems.forEach(function (item) {
                    item.style.display = isIngeklapt ? 'list-item' : 'none';
                });

                plannerKnop.textContent = isIngeklapt ? 'Toon minder' : 'Toon meer';
            });
        }

        @if(request('zoek_verblijf'))
        var el = document.getElementById('verblijven-list');
        if (el) {
            el.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
        var input = document.getElementById('zoek_verblijf');
        if (input) input.focus();
        @endif
    });
</script>
