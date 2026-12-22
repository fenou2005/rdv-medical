<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = ['reservation_id', 'user_id', 'texte'];
    public function user() { return $this->belongsTo(User::class); }
}
