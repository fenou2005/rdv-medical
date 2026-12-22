<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medecin extends Model
{
    protected $fillable = ['nom', 'specialite', 'jours', 'debut', 'fin', 'user_id', 'statut'];

    public function conges() { return $this->hasMany(Conge::class); }

    public function travaille(string $date, string $heure): bool
    {
        return ! $this->conges()->whereDate('date', $date)->exists()
            && in_array((string) date('N', strtotime($date)), explode(',', $this->jours))
            && $heure >= $this->debut && $heure <= $this->fin;
    }
}
