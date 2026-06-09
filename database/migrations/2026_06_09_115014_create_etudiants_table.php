<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    Schema::create('etudiants', function (Blueprint $table) {
        $table->id();                          // ID auto-increment
        $table->string('nom');                 // Nom de l'étudiant
        $table->string('prenom');              // Prénom
        $table->string('email')->unique();     // Email unique
        $table->string('telephone');           // Téléphone
        $table->string('filiere');             // Filière (ex: Informatique)
        $table->integer('niveau');             // Niveau (1, 2, 3...)
        $table->timestamps();                  // created_at et updated_at
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('etudiants');
    }
};
