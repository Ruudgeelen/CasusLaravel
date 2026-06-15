@include('partials.ui-styles')
@php
    $kanVerblijfBeheren = auth()->user()->isAdmin();
    $kanDierenBeheren = auth()->user()->isAdmin() || auth()->user()->isVerzorger();
@endphp
<div class="page-shell">
<div class="topbar">
    <div>
        <h1>Verblijf overzicht</h1>
        <p class="muted">Bekijk de details, bezetting en dieren in dit verblijf.</p>
    </div>
    <div class="page-actions">
        @if ($kanDierenBeheren)
        @endif
        <a class="button-link button-secondary" href="{{ route('verblijven.index') }}">Terug naar overzicht</a>
    </div>
</div>
<div class="page-card">
<div class="section-card">
    <h2>{{ $verblijf->naam }}</h2>
    <p><strong>Beschrijving:</strong> {{ $verblijf->beschrijving }}</p>
    <p><strong>Locatie:</strong> {{ $verblijf->locatie }}</p>
    <p><strong>Capaciteit:</strong> {{ $aantalDieren }} / {{ $verblijf->capaciteit }}</p>
    <p><strong>Diersoort:</strong> {{ $verblijf->diersoort }}</p>
    <p><strong>Voertijd:</strong> {{ $verblijf->voerschema }}</p>
    <p><strong>Foto Verblijf:</strong><br>
        @if ($verblijf->image)
            <img src="{{ asset('storage/' . $verblijf->image) }}" alt="{{ $verblijf->naam }}" style="max-width: 300px; border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.08);">
        @else
            <span class="muted">Geen afbeelding beschikbaar.</span>
        @endif
</div>

<div class="section-card" id="dieren-section">
    <div style="display: flex; align-items: center; gap: 0.5rem;">
        <h2 style="margin: 0; display: flex; align-items: center; gap: 0.25rem;">
            Dieren overzicht
            <button id="toggleDierenOverzicht" type="button" aria-label="In-/Uitvouwen" title="In-/Uitvouwen"
                style="background: #fff; border: 1.5px solid #b7cbb2; border-radius: 50%; font-size: 1.45rem; cursor: pointer; width: 2.1rem; height: 2.1rem; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 8px #b7cbb233, 0 1.5px 0 #eaf4e9; transition: box-shadow 0.2s, border-color 0.2s; position: relative; margin-left: 0.25rem;">
                <span id="toggleDierenOverzichtIcon" style="display: inline-block; transition: transform 0.2s, color 0.2s; color: #7a9c7e;">&#9650;</span>
            </button>
        </h2>
        <style>
            #toggleDierenOverzicht:hover {
                border-color: #7a9c7e;
                box-shadow: 0 4px 16px #b7cbb255, 0 2px 0 #eaf4e9;
            }
            #toggleDierenOverzicht:hover #toggleDierenOverzichtIcon {
                color: #4b6e4b;
            }
        </style>
    </div>
    @if(session('status'))
        <p style="background:#d1fae5;color:#065f46;padding:8px 12px;border-radius:8px;">{{ session('status') }}</p>
    @endif
    <div id="dieren-overzicht-inhoud">
    <form class="inline-form" id="dieren-zoek-form" method="GET" action="">
        <label for="zoek_dier">Zoek:</label>
        <input type="text" id="zoek_dier" name="zoek_dier" placeholder="Zoek op naam, diersoort, status">
        <label for="status_filter" style="margin-left:12px;">Status:</label>
        <select id="status_filter" name="status_filter">
            <option value="">Alle</option>
            <option value="gezond">Gezond</option>
            <option value="ziek">Ziek</option>
            <option value="in_quarantaine">In quarantaine</option>
            <option value="herstellend">Herstellend</option>
            <option value="overleden">Overleden</option>
            <option value="nieuw">Nieuw</option>
            <option value="onder_observatie">Onder observatie</option>
        </select>
        <button type="button" id="filter-btn">Filter</button>
        <a href="{{ route('verblijven.show', $verblijf) }}">Wis</a>
    </form>

    @if (optional($verblijf->dieren)->isNotEmpty())
        <div class="table-wrap">

        <table id="dieren-tabel">
            <thead>
                <tr>
                    <th>Naam</th>
                    <th>Diersoort</th>
                    <th>Geboortedatum</th>
                    <th>Leeftijd</th>
                    <th>Geslacht</th>
                    <th>Status</th>
                    <th>Foto</th>
                    @if ($kanDierenBeheren)
                        <th>Acties</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach ($verblijf->dieren as $dier)
                    <tr class="dier-row" data-status="{{ $dier->status ?? '' }}">
                        <td><strong>{{ $dier->naam }}</strong></td>
                        <td>{{ $dier->diersoort }}</td>
                        <td>{{ optional($dier->geboortedatum)->format('d-m-Y') ?? 'Onbekend' }}</td>
                        <td>{{ $dier->leeftijd !== null ? $dier->leeftijd . ' jaar' : 'Onbekend' }}</td>
                        <td>{{ $dier->geslacht }}</td>
                        <td>{{ $dier->status_label }}</td>
                        <td>
                            @if($dier->image)
                                <img src="{{ asset('storage/' . $dier->image) }}" alt="{{ $dier->naam }}" style="max-width: 100px;">
                            @else
                                Geen afbeelding beschikbaar.
                            @endif
                        </td>
                        @if ($kanDierenBeheren)
                            <td>
                                <div class="table-actions" style="width:100%; display:flex; align-items:center; gap:0px;">
                                    <a class="button-link button-edit button-small" href="{{ route('dierens.edit', $dier) }}">Bewerk</a>
                                    <form class="table-action-form" action="{{ route('dierens.destroy', $dier) }}" method="POST" onsubmit="return confirm('Weet je zeker dat je dit dier wilt verwijderen?');" style="margin-left:auto;">
                                        @csrf
                                        @method('DELETE')
                                        <input type="submit" class="button-danger button-small" value="Verwijder">
                                    </form>
                                </div>
                            </td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>
    @else
        <div id="dieren-overzicht-inhoud-leeg">
            <p class="muted">Er zijn geen dieren in dit verblijf.</p>
        </div>
    @endif
    <script>
        // In-/uitklappen dierenoverzicht met pijl
        document.addEventListener('DOMContentLoaded', function () {
            var toggleBtn = document.getElementById('toggleDierenOverzicht');
            var overzicht = document.getElementById('dieren-overzicht-inhoud');
            var overzichtLeeg = document.getElementById('dieren-overzicht-inhoud-leeg');
            var icon = document.getElementById('toggleDierenOverzichtIcon');
            var rotated = false;
            if (toggleBtn && (overzicht || overzichtLeeg) && icon) {
                toggleBtn.addEventListener('click', function () {
                    rotated = !rotated;
                    var isHidden = (overzicht && overzicht.style.display === 'none') || (overzichtLeeg && overzichtLeeg.style.display === 'none');
                    if (overzicht) overzicht.style.display = isHidden ? '' : 'none';
                    if (overzichtLeeg) overzichtLeeg.style.display = isHidden ? '' : 'none';
                    icon.style.transform = rotated ? 'rotate(180deg)' : 'rotate(0deg)';
                });
            }
        });
    document.addEventListener('DOMContentLoaded', function () {
        const zoekInput = document.getElementById('zoek_dier');
        const statusSelect = document.getElementById('status_filter');
        const filterBtn = document.getElementById('filter-btn');
        const rows = document.querySelectorAll('.dier-row');

        function filterRows() {
            const zoek = zoekInput.value.toLowerCase();
            const status = statusSelect.value;
            rows.forEach(row => {
                const naam = row.children[0].textContent.toLowerCase();
                const diersoort = row.children[1].textContent.toLowerCase();
                const statusVal = row.getAttribute('data-status') || '';
                let match = true;
                if (zoek && !(naam.includes(zoek) || diersoort.includes(zoek) || statusVal.includes(zoek))) {
                    match = false;
                }
                if (status && statusVal !== status) {
                    match = false;
                }
                row.style.display = match ? '' : 'none';
            });
        }

        filterBtn.addEventListener('click', function(e) {
            e.preventDefault();
            filterRows();
        });
        zoekInput.addEventListener('keyup', filterRows);
        statusSelect.addEventListener('change', filterRows);
    });
    </script>
    </div>
<div class="action-strip">
    @if ($kanDierenBeheren)
        <a class="button-link" href="{{ route('dierens.create', ['verblijf_id' => $verblijf->id, 'verblijf_diersoort' => $verblijf->diersoort]) }}">Voeg een nieuw dier toe aan dit verblijf</a>
    @endif
    @if ($kanDierenBeheren && optional($verblijf->dieren)->isNotEmpty())
        {{-- <button type="button" id="start-verplaatsen" class="button-link button-secondary">Verplaats dieren</button> --}}
    @endif
</div>
@if ($kanDierenBeheren && optional($verblijf->dieren)->isNotEmpty())
    <form id="verplaats-geselecteerde-dieren" class="inline-form" action="{{ route('dierens.verplaats.geselecteerd') }}" method="POST" style="margin-top: 12px; display:none;">
        @csrf
        @method('PATCH')
        <input type="hidden" name="from_verblijf_id" value="{{ $verblijf->id }}">
        <label for="bulk_verblijf_id">Naar welk verblijf wil je de geselecteerde dieren verplaatsen?</label>
        <select name="verblijf_id" id="bulk_verblijf_id" disabled>
            <option value="" selected>Kies een verblijf</option>
            @foreach ($verblijven as $doelVerblijf)
                @if ((int) $doelVerblijf->id !== (int) $verblijf->id)
                    <option value="{{ $doelVerblijf->id }}">{{ $doelVerblijf->naam }}</option>
                @endif
            @endforeach
        </select>
        <button type="submit" id="bevestig-verplaatsen" disabled onclick="return confirm('Weet je zeker dat je de geselecteerde dieren wilt verplaatsen?');">Verplaats geselecteerde dieren</button>
    </form>
@endif
</div>

<div class="section-card">
    <div class="page-actions" style="align-items:center; width:100%;">
        <a class="button-link button-secondary button-small" href="{{ route('verblijven.index') }}">Terug naar overzicht</a>
        @if ($kanVerblijfBeheren)
            <a class="button-link button-edit button-small" href="{{ route('verblijven.edit', $verblijf) }}">Verblijf bewerken</a>
            <form class="table-action-form" action="{{ route('verblijven.destroy', $verblijf) }}" method="POST" onsubmit="return confirm('Weet je zeker dat je dit verblijf wilt verwijderen?');" style="margin-left:auto;">
                @csrf
                @method('DELETE')
                <input type="submit" class="button-danger button-small" name="verwijderen" value="Verwijder verblijf">
            </form>
        @endif
    </div>
</div>
</div>
</div>
@if(request('zoek_dier'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var el = document.getElementById('dieren-section');
            if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
            var input = document.getElementById('zoek_dier');
            if (input) input.focus();
        });
    </script>
@endif
@if ($kanDierenBeheren && optional($verblijf->dieren)->isNotEmpty())
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var startKnop = document.getElementById('start-verplaatsen');
            var verplaatsForm = document.getElementById('verplaats-geselecteerde-dieren');
            var bestemmingSelect = document.getElementById('bulk_verblijf_id');
            var bevestigKnop = document.getElementById('bevestig-verplaatsen');
            var selecteerKolom = document.getElementById('selecteer-kolom');
            var selecteerCellen = document.querySelectorAll('.selecteer-cel');
            var checkboxes = document.querySelectorAll('.dier-selectie');

            if (!startKnop || !verplaatsForm || !bestemmingSelect || !bevestigKnop || !selecteerKolom) {
                return;
            }

            function updateKnopStatus() {
                var heeftSelectie = Array.from(checkboxes).some(function (checkbox) {
                    return checkbox.checked;
                });
                var heeftBestemming = bestemmingSelect.value !== '';

                bevestigKnop.disabled = !(heeftSelectie && heeftBestemming);
            }

            startKnop.addEventListener('click', function () {
                var actief = verplaatsForm.style.display !== 'none';

                if (actief) {
                    verplaatsForm.style.display = 'none';
                    selecteerKolom.style.display = 'none';
                    bestemmingSelect.value = '';
                    bestemmingSelect.disabled = true;
                    checkboxes.forEach(function (checkbox) {
                        checkbox.checked = false;
                        checkbox.disabled = true;
                    });
                    selecteerCellen.forEach(function (cel) {
                        cel.style.display = 'none';
                    });
                    startKnop.textContent = 'Verplaats dieren';
                } else {
                    verplaatsForm.style.display = 'flex';
                    selecteerKolom.style.display = '';
                    bestemmingSelect.disabled = false;
                    checkboxes.forEach(function (checkbox) {
                        checkbox.disabled = false;
                    });
                    selecteerCellen.forEach(function (cel) {
                        cel.style.display = '';
                    });
                    startKnop.textContent = 'Annuleer verplaatsen';
                }

                updateKnopStatus();
            });

            checkboxes.forEach(function (checkbox) {
                checkbox.addEventListener('change', updateKnopStatus);
            });

            bestemmingSelect.addEventListener('change', updateKnopStatus);
        });
    </script>
@endif
