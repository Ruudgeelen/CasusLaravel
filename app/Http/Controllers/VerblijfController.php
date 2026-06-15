<?php
namespace App\Http\Controllers;

use App\Models\Verblijf;
use Illuminate\Http\Request;
use Carbon\Carbon;

class VerblijfController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $zoekterm = $request->input('zoek_verblijf');

        $verblijven = Verblijf::withCount(['dieren' => function ($query) {
                $query->where(function ($statusQuery) {
                    $statusQuery->whereNull('status')
                        ->orWhere('status', '!=', 'overleden');
                });
            }])
            ->with(['dieren:id,naam,verblijf_id'])
            ->when($zoekterm, function ($query, $zoekterm) {
            $query->where('naam', 'like', '%' . $zoekterm . '%')
                ->orWhere('diersoort', 'like', '%' . $zoekterm . '%')
                ->orWhere('locatie', 'like', '%' . $zoekterm . '%');
        })->get();

        $voerschemaRegels = $verblijven
            ->filter(fn ($verblijf) => !empty($verblijf->voerschema))
            ->sortBy('voerschema')
            ->values()
            ->map(function ($verblijf) {
                $timezone = 'Europe/Amsterdam';
                $currentTime = Carbon::now($timezone);
                $timeValue = substr((string) $verblijf->voerschema, 0, 5);
                $scheduleTime = Carbon::createFromFormat('H:i', $timeValue, $timezone);
                $isPast = $scheduleTime->lessThanOrEqualTo($currentTime);
                return [
                    'tijd' => $timeValue,
                    'verblijf' => $verblijf->naam,
                    'verblijf_id' => $verblijf->id,
                    'diersoort' => $verblijf->diersoort,
                    'isPast' => $isPast,
                ];
            });

        return view('verblijven.index', compact('verblijven', 'voerschemaRegels'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('verblijven.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'naam' => 'required|max:30',
            'beschrijving' => 'required',
            'locatie' => 'required',
            'capaciteit' => 'required|integer',
            'diersoort' => 'required',
            'voerschema' => 'required|date_format:H:i',
        ]);

        $verblijf = new Verblijf();
        $verblijf->naam = $request->input('naam');
        $verblijf->beschrijving = $request->input('beschrijving');
        $verblijf->locatie = $request->input('locatie');
        $verblijf->capaciteit = $request->input('capaciteit');
        $verblijf->diersoort = $request->input('diersoort');
        $verblijf->voerschema = $request->input('voerschema');
        $verblijf->image = $request->file('image') ? $request->file('image')->store('verblijven', 'public') : null;
        $verblijf->save();

        return redirect()->route('verblijven.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Verblijf $verblijf)
    {
        $zoekterm = $request->input('zoek_dier');
        $aantalDieren = $verblijf->dieren()
            ->where(function ($query) {
                $query->whereNull('status')
                    ->orWhere('status', '!=', 'overleden');
            })
            ->count();
        $verblijven = Verblijf::orderBy('naam')->get();

        if ($zoekterm) {
            $verblijf->load(['dieren' => function ($query) use ($zoekterm) {
                $query->where(function ($subQuery) use ($zoekterm) {
                    $subQuery->where('naam', 'like', '%' . $zoekterm . '%')
                        ->orWhere('diersoort', 'like', '%' . $zoekterm . '%');
                })->where(function ($statusQuery) {
                    $statusQuery->whereNull('status')
                        ->orWhere('status', '!=', 'overleden');
                });
            }]);
        } else {
            $verblijf->load(['dieren' => function ($query) {
                $query->where(function ($statusQuery) {
                    $statusQuery->whereNull('status')
                        ->orWhere('status', '!=', 'overleden');
                });
            }]);
        }

        return view('verblijven.show', compact('verblijf', 'aantalDieren', 'verblijven'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Verblijf $verblijf)
    {
        return view('verblijven.edit', compact('verblijf'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Verblijf $verblijf)
    {
        $request->validate([
            'naam' => 'required|max:30',
            'beschrijving' => 'required',
            'locatie' => 'required',
            'capaciteit' => 'required|integer',
            'diersoort' => 'required',
            'voerschema' => 'required|date_format:H:i',
        ]);

        $verblijf->naam = $request->input('naam');
        $verblijf->beschrijving = $request->input('beschrijving');
        $verblijf->locatie = $request->input('locatie');
        $verblijf->capaciteit = $request->input('capaciteit');
        $verblijf->diersoort = $request->input('diersoort');
        $verblijf->voerschema = $request->input('voerschema');
        $verblijf->image = $request->file('image') ? $request->file('image')->store('verblijven', 'public') : $verblijf->image;
        $verblijf->save();

        return redirect()->route('verblijven.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Verblijf $verblijf)
    {
        $verblijf->delete();
        return redirect()->route('verblijven.index');
    }
}
