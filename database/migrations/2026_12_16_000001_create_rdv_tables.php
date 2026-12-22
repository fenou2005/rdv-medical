<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->boolean('is_admin')->default(false));
        Schema::create('services', function (Blueprint $t) {
            $t->id();
            $t->string('nom');
            $t->unsignedInteger('duree');
            $t->decimal('prix', 8, 2);
            $t->timestamps();
        });
        Schema::create('reservations', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('service_id')->constrained()->cascadeOnDelete();
            $t->date('date');
            $t->string('heure', 5);
            $t->string('statut')->default('en attente');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
        Schema::dropIfExists('services');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('is_admin'));
    }
};
