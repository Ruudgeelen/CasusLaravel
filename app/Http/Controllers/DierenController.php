<?php
namespace App\Http\Controllers;

use App\Models\Dieren;
use App\Models\Verblijf;
use App\Models\OverledenDier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DierenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $zoekterm = $request->input('zoek_dier');

        $dierens = Dieren::with('verblijf:id,naam,locatie')
            ->where(function ($query) {
                $query->whereNull('status')
                    ->orWhere('status', '!=', 'overleden');
            })
            ->when($zoekterm, function ($query, $zoekterm) {
                $query->where(function ($subQuery) use ($zoekterm) {
                    $subQuery->where('naam', 'like', '%' . $zoekterm . '%')
                        ->orWhere('diersoort', 'like', '%' . $zoekterm . '%')
                        ->orWhere('status', 'like', '%' . $zoekterm . '%')
                        ->orWhereHas('verblijf', function ($verblijfQuery) use ($zoekterm) {
                            $verblijfQuery->where('naam', 'like', '%' . $zoekterm . '%')
                                ->orWhere('locatie', 'like', '%' . $zoekterm . '%');
                        });
                });
            })
            ->orderBy('naam')
            ->get();

        return view('dieren.index', compact('dierens', 'zoekterm'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $verblijfId = request('verblijf_id');
        $verblijf = null;
        $aantalDieren = 0;
        $isVol = false;

        if ($verblijfId) {
            $verblijf = Verblijf::find($verblijfId);

            if ($verblijf) {
                // Tel alleen levende dieren (status niet 'overleden' of null)
                $aantalDieren = $verblijf->dieren()
                    ->where(function ($query) {
                        $query->whereNull('status')
                            ->orWhere('status', '!=', 'overleden');
                    })
                    ->count();
                $isVol = $verblijf->capaciteit !== null && $aantalDieren >= $verblijf->capaciteit;
            }
        }

        return view('dieren.create', compact('verblijf', 'aantalDieren', 'isVol'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $verblijf = Verblijf::findOrFail($request->input('verblijf_id'));
        // Tel alleen levende dieren (status niet 'overleden' of null)
        $aantalDieren = $verblijf->dieren()
            ->where(function ($query) {
                $query->whereNull('status')
                    ->orWhere('status', '!=', 'overleden');
            })
            ->count();
        $isVol = $verblijf->capaciteit !== null && $aantalDieren >= $verblijf->capaciteit;

        if ($isVol && $request->input('bevestig_vol') !== '1') {
            return back()
                ->withInput()
                ->with('capaciteit_melding', 'Dit verblijf heeft de maximale capaciteit bereikt. Wil je toch doorgaan?');
        }

        $request->validate([
            'naam' => 'required|max:30',
            'diersoort' => 'required',
            'geboortedatum' => 'required|date|before_or_equal:today',
            'geslacht' => 'required',
            'status' => ['nullable', Rule::in(array_keys(Dieren::statuses()))],
            'verblijf_id' => 'required|exists:verblijfs,id',
        ]);

        $dieren = new Dieren();
        $dieren->naam = $request->input('naam');
        $dieren->diersoort = $request->input('diersoort');
        $dieren->geboortedatum = $request->input('geboortedatum');
        $dieren->geslacht = $request->input('geslacht');
        $dieren->status = $request->input('status') ?: null;
        $dieren->verblijf_id = $request->input('verblijf_id');
        $dieren->image = $request->file('image') ? $request->file('image')->store('dieren', 'public') : null;
        $dieren->save();

        return redirect()->route('verblijven.show', $dieren->verblijf_id);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        $zoekterm = $request->input('zoek_dier');

        $verblijf = Verblijf::with(['dieren' => function ($query) use ($zoekterm) {
            if ($zoekterm) {
                $query->where(function ($subQuery) use ($zoekterm) {
                    $subQuery->where('naam', 'like', '%' . $zoekterm . '%')
                        ->orWhere('diersoort', 'like', '%' . $zoekterm . '%')
                        ->orWhere('status', 'like', '%' . $zoekterm . '%');
                });
            }
        }])->findOrFail($id);

        return view('verblijven.show', compact('verblijf', 'zoekterm'));
    }

    /**
     * Display archived deceased animals.
     */
    public function overledenArchief(Request $request)
    {
        $zoekterm = $request->input('zoek_overleden');

        $overledenDieren = Dieren::with('verblijf:id,naam,locatie')
            ->where('status', 'overleden')
            ->when($zoekterm, function ($query, $zoekterm) {
                $query->where(function ($subQuery) use ($zoekterm) {
                    $subQuery->where('naam', 'like', '%' . $zoekterm . '%')
                        ->orWhere('diersoort', 'like', '%' . $zoekterm . '%')
                        ->orWhereHas('verblijf', function ($verblijfQuery) use ($zoekterm) {
                            $verblijfQuery->where('naam', 'like', '%' . $zoekterm . '%')
                                ->orWhere('locatie', 'like', '%' . $zoekterm . '%');
                        });
                });
            })
            ->orderByDesc('updated_at')
            ->get();

        return view('dieren.overleden', compact('overledenDieren', 'zoekterm'));
    }

    /**
     * Display an overview of sick animals.
     */
    public function ziekeDieren(Request $request)
    {
        $zoekterm = $request->input('zoek_ziek');

        $ziekeDieren = Dieren::with('verblijf:id,naam,locatie')
            ->where(function ($query) {
                $query->where('status', 'ziek')
                    ->orWhere('status', 'in_quarantaine');
            })
            ->when($zoekterm, function ($query, $zoekterm) {
                $query->where(function ($subQuery) use ($zoekterm) {
                    $subQuery->where('naam', 'like', '%' . $zoekterm . '%')
                        ->orWhere('diersoort', 'like', '%' . $zoekterm . '%')
                        ->orWhereHas('verblijf', function ($verblijfQuery) use ($zoekterm) {
                            $verblijfQuery->where('naam', 'like', '%' . $zoekterm . '%')
                                ->orWhere('locatie', 'like', '%' . $zoekterm . '%');
                        });
                });
            })
            ->orderByDesc('updated_at')
            ->get();

        return view('dieren.ziek', compact('ziekeDieren', 'zoekterm'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Dieren $dieren)
    {
        $verblijven = Verblijf::orderBy('naam')->get();
        return view('dieren.edit', compact('dieren', 'verblijven'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Dieren $dieren)
    {
        $request->validate([
            'naam' => 'required|max:30',
            'diersoort' => 'required',
            'geboortedatum' => 'required|date|before_or_equal:today',
            'geslacht' => 'required',
            'status' => ['nullable', Rule::in(array_keys(Dieren::statuses()))],
            'verblijf_id' => 'required|exists:verblijfs,id',
        ]);

        $dieren->naam = $request->input('naam');
        $dieren->diersoort = $request->input('diersoort');
        $dieren->geboortedatum = $request->input('geboortedatum');
        $dieren->geslacht = $request->input('geslacht');
        $dieren->status = $request->input('status') ?: null;
        $dieren->verblijf_id = $request->input('verblijf_id');
        $dieren->image = $request->file('image') ? $request->file('image')->store('dieren', 'public') : $dieren->image;
        $dieren->save();

        return redirect()->route('verblijven.show', $dieren->verblijf_id);
    }

    /**
     * Move the specified animal to another verblijf.
     */
    public function verplaatsGeselecteerd(Request $request)
    {
        $request->validate([
            'dieren_ids' => 'required|array|min:1',
            'dieren_ids.*' => 'exists:dierens,id',
            'verblijf_id' => 'required|exists:verblijfs,id',
            'from_verblijf_id' => 'nullable|exists:verblijfs,id',
        ]);

        Dieren::whereIn('id', $request->input('dieren_ids'))
            ->update(['verblijf_id' => $request->input('verblijf_id')]);

        $redirectVerblijfId = $request->input('from_verblijf_id', $request->input('verblijf_id'));

        return redirect()
            ->route('verblijven.show', $redirectVerblijfId)
            ->with('status', 'Geselecteerde dieren zijn verplaatst.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Dieren $dieren)
    {
        $verblijf_id = $dieren->verblijf_id;
        // Als dier overleden is, verplaats naar aparte tabel
        if ($dieren->status === 'overleden') {
            OverledenDier::create([
                'naam' => $dieren->naam,
                'diersoort' => $dieren->diersoort,
                'geboortedatum' => $dieren->geboortedatum,
                'geslacht' => $dieren->geslacht,
                'status' => 'overleden',
                'verblijf_id' => $dieren->verblijf_id,
                'image' => $dieren->image,
                'overlijdensdatum' => now(),
                'opmerking' => null,
            ]);
        }
        $dieren->delete();
        return redirect()->route('verblijven.show', $verblijf_id);
    }
}
