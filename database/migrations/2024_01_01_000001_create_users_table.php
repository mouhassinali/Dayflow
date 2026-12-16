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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 100);
            $table->string('sexe', 50);
            $table->string('age', 10);
            $table->string('photo', 150)->default('');
            $table->string('email', 255)->unique();
            $table->string('telephone', 20)->default('');
            $table->enum('mode_notification', ['message', 'email'])->default('message');
            $table->enum('statut', ['actif', 'inactif'])->default('actif');
            $table->enum('role', ['utilisateur', 'admin'])->default('utilisateur');
            $table->timestamp('date_inscription')->useCurrent();
            $table->string('password', 255);
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
