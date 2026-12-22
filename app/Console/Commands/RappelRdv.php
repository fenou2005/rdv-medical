<?php

namespace App\Console\Commands;

use App\Models\Reservation;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class RappelRdv extends Command
{
    protected $signature = 'rdv:rappel';
    protected $description = 'Rappelle les rendez-vous de demain';

    public function handle(): void
    {
        $rdvs = Reservation::with('user')->whereDate('date', today()->addDay())->where('statut', 'acceptée')->get();
        foreach ($rdvs as $r) {
            Mail::raw("Rappel : vous avez un rendez-vous demain à {$r->heure}.",
                fn ($m) => $m->to($r->user->email)->subject('Rappel de rendez-vous'));
        }
        $this->info($rdvs->count().' rappel(s) envoyé(s).');
    }
}
