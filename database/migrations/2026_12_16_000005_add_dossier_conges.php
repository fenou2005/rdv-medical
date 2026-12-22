<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->text('allergies')->nullable();
            $t->text('antecedents')->nullable();
        });
        Schema::create('conges', function (Blueprint $t) {
            $t->id();
            $t->foreignId('medecin_id')->constrained()->cascadeOnDelete();
            $t->date('date');
            $t->timestamps();
        });
        Schema::table('reservations', fn (Blueprint $t) => $t->boolean('vu')->default(true));
    }
};
