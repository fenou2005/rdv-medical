<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('telephone')->nullable();
            $t->date('date_naissance')->nullable();
        });
        Schema::table('medecins', function (Blueprint $t) {
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('jours')->default('1,2,3,4,5');
            $t->string('debut', 5)->default('09:00');
            $t->string('fin', 5)->default('16:00');
        });
        Schema::table('reservations', fn (Blueprint $t) => $t->text('notes')->nullable());
    }
};
