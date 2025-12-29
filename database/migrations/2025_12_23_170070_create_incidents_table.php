<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('incidents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('logement_id')->constrained()->onDelete('restrict');
            $table->foreignId('sejour_id')->nullable()->constrained()->onDelete('set null');
            $table->string('titre');
            $table->text('description');
            $table->enum('status', ['ouvert', 'en_cours', 'resolu'])->default('ouvert');
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null'); // Utilisateur qui a déclaré
            $table->text('resolution')->nullable();
            $table->date('date_resolution')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('incidents');
    }
};
