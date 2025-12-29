<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sejours', function (Blueprint $table) {
            $table->id();
            $table->foreignId('logement_id')->constrained();
            $table->foreignId('client_id')->constrained();
            $table->date('date_entree');
            $table->date('date_sortie_prevue');
            $table->date('date_sortie_effective')->nullable();
            $table->enum('status', ['actif', 'clos'])->default('actif');
            $table->text('observations')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('sejours');
    }
};
