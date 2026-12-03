<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Tables ajoutees pour le back-office (la base de l'hotel n'est pas modifiee)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('administrateurs', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 50);
            $table->string('mail', 100)->unique();
            $table->string('motpasse');
            $table->enum('role', ['admin', 'gerant'])->default('gerant');
            $table->integer('hotel_id')->nullable(); // hotel gere (null pour un admin)
            $table->boolean('actif')->default(true);
            $table->dateTime('derniere_connexion')->nullable();
        });

        Schema::create('journal', function (Blueprint $table) {
            $table->id();
            $table->foreignId('administrateur_id')->nullable()->constrained('administrateurs')->nullOnDelete();
            $table->string('action', 50);
            $table->string('details', 255)->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('journal');
        Schema::dropIfExists('administrateurs');
    }
};
