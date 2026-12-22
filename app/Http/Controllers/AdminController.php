<?php

namespace App\Http\Controllers;

use App\Models\Medecin;
use App\Models\Reservation;
use App\Models\Service;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminController extends Controller
{
    private function verifier(): void
    {
        abort_unless((bool) auth()->user()->is_admin, 403);
    }

    private function regles(): array
    {
        return ['nom' => 'required|string|max:100', 'duree' => 'required|integer|min:5', 'prix' => 'required|numeric|min:0'];
    }

    public function index()
    {
        $this->verifier();
        $mois = ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Août', 'Sep', 'Oct', 'Nov', 'Déc'];
        $ceMois = fn () => Reservation::whereYear('date', now()->year)->whereMonth('date', now()->month);
        return Inertia::render('rdv/AdminDashboard', [
            'medecinsActifs' => Medecin::where('statut', 'valide')->count(),
            'rdvMois' => $ceMois()->count(),
            'utilisateurs' => User::count(),
            'recettes' => (int) $ceMois()->where('paye', true)->with('service')->get()->sum(fn ($r) => $r->service->prix),
            'parMois' => collect(range(5, 0))->map(function ($i) use ($mois) {
                $d = now()->startOfMonth()->subMonths($i);
                return ['mois' => $mois[$d->month - 1], 'total' => Reservation::whereYear('date', $d->year)->whereMonth('date', $d->month)->count()];
            })->values(),
            'medecins' => Medecin::where('statut', 'valide')->limit(3)->get(['id', 'nom', 'specialite']),
            'services' => Service::limit(3)->get(),
            'recents' => Reservation::with('user', 'medecin')->latest()->limit(3)->get(),
        ]);
    }

    public function gestion()
    {
        $this->verifier();
        return Inertia::render('rdv/Admin', [
            'services' => Service::all(),
            'patients' => User::where('is_admin', false)->whereNotIn('id', Medecin::whereNotNull('user_id')->pluck('user_id'))->get(['id', 'name', 'email', 'bloque']),
            'medecins' => Medecin::with('conges')->where('statut', 'valide')->get(),
            'candidats' => Medecin::where('statut', 'en attente')->get()->map(fn ($m) => [
                'id' => $m->id, 'nom' => $m->nom, 'specialite' => $m->specialite,
                'email' => User::find($m->user_id)?->email,
                'documents' => \App\Models\Document::where('user_id', $m->user_id)->get(['id', 'nom']),
            ]),
            'parJour' => Reservation::whereIn('statut', ['en attente', 'acceptée'])->whereDate('date', '>=', today())
                ->selectRaw('date, count(*) as total')->groupBy('date')->orderBy('date')->limit(7)->get(),
            'stats' => Reservation::selectRaw('statut, count(*) as total')->groupBy('statut')->pluck('total', 'statut'),
            'demandes' => Reservation::with('service', 'user', 'medecin')->orderBy('date')->orderBy('heure')->get(),
        ]);
    }

    public function ajouterMedecin(Request $r)
    {
        $this->verifier();
        Medecin::create($r->validate(['nom' => 'required|string|max:100', 'specialite' => 'required|string|max:100']));
        return back();
    }

    public function supprimerMedecin(Medecin $medecin)
    {
        $this->verifier();
        $medecin->delete();
        return back();
    }

    public function horaires(Request $r, Medecin $medecin)
    {
        $this->verifier();
        $data = $r->validate([
            'jours' => ['required', 'regex:/^[1-7](,[1-7])*$/'],
            'debut' => 'required|date_format:H:i',
            'fin' => 'required|date_format:H:i|after:debut',
            'email' => 'nullable|email|exists:users,email',
        ]);
        if (! empty($data['email'])) {
            $data['user_id'] = User::where('email', $data['email'])->value('id');
        }
        unset($data['email']);
        $medecin->update($data);
        return back();
    }

    public function conge(Request $r, Medecin $medecin)
    {
        $this->verifier();
        $medecin->conges()->firstOrCreate($r->validate(['date' => 'required|date_format:Y-m-d|after_or_equal:today']));
        return back();
    }

    public function valider(Request $r, Medecin $medecin)
    {
        $this->verifier();
        $medecin->update($r->validate(['statut' => 'required|in:valide,refusé']));
        return back();
    }

    public function export()
    {
        $this->verifier();
        return response()->streamDownload(function () {
            $f = fopen('php://output', 'w');
            fputcsv($f, ['Patient', 'Service', 'Médecin', 'Date', 'Heure', 'Statut']);
            foreach (Reservation::with('user', 'service', 'medecin')->get() as $r) {
                $nom = preg_replace('/^[=+\-@]/', "'$0", $r->user->name);
                fputcsv($f, [$nom, $r->service->nom, $r->medecin?->nom, substr($r->date, 0, 10), $r->heure, $r->statut]);
            }
            fclose($f);
        }, 'rendez-vous.csv');
    }

    public function ajouter(Request $r)
    {
        $this->verifier();
        Service::create($r->validate($this->regles()));
        return back();
    }

    public function modifier(Request $r, Service $service)
    {
        $this->verifier();
        $service->update($r->validate($this->regles()));
        return back();
    }

    public function supprimer(Service $service)
    {
        $this->verifier();
        $service->delete();
        return back();
    }

    public function statut(Request $r, Reservation $reservation)
    {
        $this->verifier();
        abort_unless($reservation->statut === 'en attente', 422);
        $reservation->update($r->validate(['statut' => 'required|in:acceptée,refusée']));
        $reservation->forceFill(['vu' => false])->save();
        if ($reservation->statut === 'acceptée') {
            $texte = 'Votre rendez-vous du '.substr($reservation->date, 0, 10).' à '.$reservation->heure.' est confirmé.';
            rescue(fn () => Mail::raw($texte, fn ($m) => $m->to($reservation->user->email)->subject('Rendez-vous confirmé')));
        }
        return back();
    }
}
