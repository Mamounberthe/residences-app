<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('logement_id')->constrained();
            $table->foreignId('client_id')->constrained();
            $table->date('date_debut');
            $table->date('date_fin');
            $table->enum('status', ['en_attente', 'confirmee', 'annulee', 'expiree'])->default('en_attente');
            $table->text('commentaires')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
