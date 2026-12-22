<?php

namespace App\Http\Controllers;

use App\Models\Medecin;
use App\Models\Reservation;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class RdvController extends Controller
{
    private const HEURES = ['09:00', '10:00', '11:00', '14:00', '15:00', '16:00'];

    public function accueil(Request $request)
    {
        $q = fn () => Reservation::where('user_id', $request->user()->id);
        return Inertia::render('rdv/Accueil', [
            'stats' => [
                'rdv' => $q()->whereIn('statut', ['en attente', 'acceptée'])->count(),
                'payes' => $q()->where('paye', true)->count(),
                'demandes' => $q()->where('statut', 'en attente')->count(),
                'notifs' => $q()->where('vu', false)->count(),
            ],
            'prochain' => $q()->with('service', 'medecin')->whereIn('statut', ['en attente', 'acceptée'])
                ->whereDate('date', '>=', today())->orderBy('date')->orderBy('heure')->first(),
            'services' => Service::take(3)->get(),
        ]);
    }

    public function index(Request $request)
    {
        return Inertia::render('rdv/Index', [
            'services' => Service::all(),
            'medecins' => Medecin::with('conges')->where('statut', 'valide')->get(),
            'occupes' => Reservation::whereIn('statut', ['en attente', 'acceptée'])->get(['medecin_id', 'date', 'heure']),
            'heures' => self::HEURES,
            'mesRdv' => Reservation::with('service', 'medecin')->where('user_id', $request->user()->id)->orderBy('date')->orderBy('heure')->get(),
            'isAdmin' => (bool) $request->user()->is_admin,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'service_id' => 'required|exists:services,id',
            'medecin_id' => ['required', Rule::exists('medecins', 'id')->where('statut', 'valide')],
            'motif' => 'nullable|string|max:255',
            'date' => 'required|date_format:Y-m-d|after_or_equal:today',
            'heure' => ['required', Rule::in(self::HEURES)],
        ]);
        if (now()->gt($data['date'].' '.$data['heure'])) {
            throw ValidationException::withMessages(['heure' => 'Cette heure est déjà passée.']);
        }
        if (! Medecin::findOrFail($data['medecin_id'])->travaille($data['date'], $data['heure'])) {
            throw ValidationException::withMessages(['heure' => 'Le médecin ne travaille pas à ce moment.']);
        }
        Cache::lock('rdv', 5)->block(3, function () use ($data, $request) {
            $pris = Reservation::whereDate('date', $data['date'])->where('heure', $data['heure'])->where('medecin_id', $data['medecin_id'])
                ->whereIn('statut', ['en attente', 'acceptée'])->exists();
            if ($pris) {
                throw ValidationException::withMessages(['heure' => 'Ce créneau est déjà pris.']);
            }
            Reservation::create($data + ['user_id' => $request->user()->id]);
        });
        return back();
    }

    public function deplacer(Request $request, Reservation $reservation)
    {
        abort_unless($reservation->user_id === $request->user()->id, 403);
        abort_unless(in_array($reservation->statut, ['en attente', 'acceptée']), 422);
        $data = $request->validate([
            'date' => 'required|date_format:Y-m-d|after:today',
            'heure' => ['required', Rule::in(self::HEURES)],
        ]);
        if ($reservation->medecin && ! $reservation->medecin->travaille($data['date'], $data['heure'])) {
            throw ValidationException::withMessages(['deplacement' => 'Le médecin ne travaille pas à ce moment.']);
        }
        Cache::lock('rdv', 5)->block(3, function () use ($data, $reservation) {
            $pris = Reservation::whereKeyNot($reservation->id)->where('medecin_id', $reservation->medecin_id)
                ->whereDate('date', $data['date'])->where('heure', $data['heure'])
                ->whereIn('statut', ['en attente', 'acceptée'])->exists();
            if ($pris) {
                throw ValidationException::withMessages(['deplacement' => 'Ce créneau est déjà pris.']);
            }
            $reservation->update($data + ['statut' => 'en attente']);
        });
        return back();
    }

    public function vu(Request $request)
    {
        Reservation::where('user_id', $request->user()->id)->update(['vu' => true]);
        return back();
    }

    public function annuler(Request $request, Reservation $reservation)
    {
        abort_unless($reservation->user_id === $request->user()->id, 403);
        abort_unless(in_array($reservation->statut, ['en attente', 'acceptée']), 422);
        $reservation->update(['statut' => 'annulée']);
        return back();
    }
}
