<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('medecins', function (Blueprint $t) {
            $t->id();
            $t->string('nom');
            $t->string('specialite');
            $t->timestamps();
        });
        Schema::table('reservations', function (Blueprint $t) {
            $t->foreignId('medecin_id')->nullable()->constrained()->cascadeOnDelete();
            $t->string('motif')->nullable();
        });
    }
};
