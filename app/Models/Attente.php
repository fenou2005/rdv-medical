<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attente extends Model
{
    protected $fillable = ['user_id', 'medecin_id', 'date', 'heure'];
    public function user() { return $this->belongsTo(User::class); }
}
