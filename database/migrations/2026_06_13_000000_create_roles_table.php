<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Niveaux de privilège (plus le chiffre est élevé, plus le privilège est grand) :
     *  1 = user       – utilisateur standard
     *  2 = moderator  – modérateur
     *  3 = admin      – administrateur complet
     */
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->unsignedTinyInteger('level')->primary(); // clé primaire = niveau numérique
            $table->string('name')->unique();                // libellé lisible du rôle
            $table->string('description')->nullable();       // description optionnelle
            $table->timestamps();
        });

        // Insertion des rôles par défaut
        DB::table('roles')->insert([
            [
                'level'       => 1,
                'name'        => 'user',
                'description' => 'Utilisateur standard',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'level'       => 2,
                'name'        => 'moderator',
                'description' => 'Modérateur avec accès étendu',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'level'       => 3,
                'name'        => 'admin',
                'description' => 'Administrateur avec accès complet',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
