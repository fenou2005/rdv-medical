<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $t) {
            $t->text('ordonnance')->nullable();
            $t->unsignedTinyInteger('note')->nullable();
            $t->string('avis')->nullable();
            $t->boolean('paye')->default(false);
        });
    }
};
