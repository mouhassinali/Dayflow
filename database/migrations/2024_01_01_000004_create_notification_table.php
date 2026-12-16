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
        Schema::create('notification', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('tache_id')->nullable();
            $table->enum('type', ['alerte', 'rappel']);
            $table->enum('canal', ['message', 'email']);
            $table->text('message');
            $table->timestamp('echeance')->nullable();
            $table->timestamp('date_envoi')->useCurrent();
            $table->enum('statut_envoi', ['en_attente', 'envoyee', 'echouee'])->default('en_attente');
            $table->tinyInteger('tentatives')->default(0);
            $table->boolean('lue')->default(false);
            
            $table->index(['user_id', 'lue', 'date_envoi'], 'idx_notif_user');
            $table->unique(['tache_id', 'type', 'echeance'], 'uniq_rappel');
            
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');
            
            $table->foreign('tache_id')
                ->references('id')
                ->on('taches')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification');
    }
};
