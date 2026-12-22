<?php

namespace App\Http\Controllers;

use App\Models\Attente;
use App\Models\Document;
use App\Models\Message;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class ExtraController extends Controller
{
    private function autoriser(Reservation $r): void
    {
        abort_unless(auth()->id() === $r->user_id || auth()->id() === $r->medecin?->user_id, 403);
    }

    public function echanges(Reservation $reservation)
    {
        $this->autoriser($reservation);
        return Inertia::render('rdv/Echanges', [
            'rdvId' => $reservation->id,
            'estPatient' => auth()->id() === $reservation->user_id,
            'messages' => Message::with('user:id,name')->where('reservation_id', $reservation->id)->oldest()->get(),
            'documents' => Document::where('user_id', $reservation->user_id)->get(['id', 'nom']),
        ]);
    }

    public function message(Request $r, Reservation $reservation)
    {
        $this->autoriser($reservation);
        Message::create($r->validate(['texte' => 'required|string|max:1000']) + ['reservation_id' => $reservation->id, 'user_id' => $r->user()->id]);
        return back();
    }

    public function envoyer(Request $r)
    {
        $r->validate(['fichier' => 'required|file|mimes:pdf,jpg,jpeg,png|max:1024']);
        $f = $r->file('fichier');
        Document::create(['user_id' => $r->user()->id, 'nom' => $f->getClientOriginalName(), 'chemin' => $f->store('documents', 'local')]);
        return back();
    }

    public function telecharger(Document $document)
    {
        $soigne = Reservation::where('user_id', $document->user_id)->where('statut', 'acceptée')
            ->whereHas('medecin', fn ($q) => $q->where('user_id', auth()->id()))->exists();
        abort_unless(auth()->id() === $document->user_id || $soigne || auth()->user()->is_admin, 403);
        return Storage::disk('local')->download($document->chemin, $document->nom);
    }

    public function attendre(Request $r)
    {
        $data = $r->validate(['medecin_id' => 'required|exists:medecins,id', 'date' => 'required|date|after_or_equal:today', 'heure' => 'required|date_format:H:i']);
        Attente::firstOrCreate($data + ['user_id' => $r->user()->id]);
        return back();
    }

    public function recu(Reservation $reservation)
    {
        abort_unless(auth()->id() === $reservation->user_id && $reservation->paye, 403);
        return Inertia::render('rdv/Recu', ['rdv' => $reservation->load('user', 'service')]);
    }

    public function bloquer(User $user)
    {
        abort_unless((bool) auth()->user()->is_admin && ! $user->is_admin, 403);
        $user->forceFill(['bloque' => ! $user->bloque])->save();
        return back();
    }
}
