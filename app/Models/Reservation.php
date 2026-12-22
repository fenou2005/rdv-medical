<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = ['user_id', 'service_id', 'date', 'heure', 'statut', 'medecin_id', 'motif'];

    protected static function booted(): void
    {
        static::updated(function (Reservation $r) {
            if (! $r->wasChanged(['date', 'heure']) && ! ($r->wasChanged('statut') && in_array($r->statut, ['annulée', 'refusée']))) {
                return;
            }
            $date = substr($r->getOriginal('date'), 0, 10);
            $heure = $r->getOriginal('heure');
            foreach (Attente::with('user')->where('medecin_id', $r->medecin_id)->whereDate('date', $date)->where('heure', $heure)->get() as $a) {
                rescue(fn () => \Illuminate\Support\Facades\Mail::raw("Le créneau du $date à $heure s'est libéré.",
                    fn ($m) => $m->to($a->user->email)->subject('Créneau disponible')));
            }
        });
    }

    public function medecin() { return $this->belongsTo(Medecin::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function service() { return $this->belongsTo(Service::class); }
}
