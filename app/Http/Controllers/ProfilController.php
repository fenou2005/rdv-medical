<?php

namespace App\Http\Controllers;

use App\Models\Medecin;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProfilController extends Controller
{
    public function profil(Request $r)
    {
        return Inertia::render('rdv/Profil', ['profil' => $r->user()->only('telephone', 'date_naissance', 'allergies', 'antecedents')]);
    }

    public function enregistrer(Request $r)
    {
        $r->user()->forceFill($r->validate([
            'telephone' => 'nullable|string|max:20',
            'date_naissance' => 'nullable|date|before:today',
            'allergies' => 'nullable|string|max:1000',
            'antecedents' => 'nullable|string|max:2000',
        ]))->save();
        return back();
    }

    public function payer(Request $r, Reservation $reservation)
    {
        abort_unless($reservation->user_id === $r->user()->id && $reservation->statut === 'acceptée', 403);
        $reservation->forceFill(['paye' => true])->save();
        return back();
    }

    public function avis(Request $r, Reservation $reservation)
    {
        abort_unless($reservation->user_id === $r->user()->id && $reservation->statut === 'acceptée', 403);
        abort_if(substr($reservation->date, 0, 10) > today()->toDateString(), 422);
        $reservation->forceFill($r->validate(['note' => 'required|integer|between:1,5', 'avis' => 'nullable|string|max:255']))->save();
        return back();
    }

    public function ordonnance(Request $r, Reservation $reservation)
    {
        abort_unless($reservation->user_id === $r->user()->id && $reservation->ordonnance, 403);
        return Inertia::render('rdv/Ordonnance', ['rdv' => $reservation->load('user', 'medecin')]);
    }

    public function planning(Request $r)
    {
        $medecin = Medecin::where('user_id', $r->user()->id)->firstOrFail();
        if ($medecin->statut !== 'valide') {
            return Inertia::render('rdv/EnAttente', ['statut' => $medecin->statut]);
        }
        return Inertia::render('rdv/Planning', [
            'rdvs' => Reservation::with('user', 'service')->where('medecin_id', $medecin->id)
                ->where('statut', 'acceptée')->orderBy('date')->orderBy('heure')->get(),
        ]);
    }

    public function noter(Request $r, Reservation $reservation)
    {
        abort_unless($reservation->medecin?->user_id === $r->user()->id, 403);
        abort_unless($reservation->statut === 'acceptée', 422);
        $reservation->forceFill($r->validate(['notes' => 'nullable|string|max:2000', 'ordonnance' => 'nullable|string|max:2000']))->save();
        return back();
    }
}
