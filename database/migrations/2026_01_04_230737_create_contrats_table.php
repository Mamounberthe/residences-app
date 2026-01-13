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
        Schema::create('contrats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')->constrained()->onDelete('cascade');
            $table->foreignId('client_id')->constrained()->onDelete('cascade');
            $table->foreignId('logement_id')->constrained()->onDelete('cascade');
            
            // Informations du contrat
            $table->string('reference')->unique();
            $table->string('type_contrat'); // standard, court_terme, long_terme
            $table->date('date_debut');
            $table->date('date_fin');
            $table->decimal('montant_total', 10, 2);
            $table->decimal('caution', 10, 2);
            $table->string('mode_paiement');
            
            // Clauses spécifiques au logement
            $table->json('clauses_specifiques')->nullable();
            $table->text('conditions_particulieres')->nullable();
            
            // État et validation
            $table->enum('status', ['brouillon', 'en_attente_signature', 'signe', 'resilie', 'expire'])->default('brouillon');
            $table->timestamp('date_signature_client')->nullable();
            $table->timestamp('date_signature_proprietaire')->nullable();
            $table->string('signature_client')->nullable(); // Base64 ou hash
            $table->string('signature_proprietaire')->nullable();
            
            // Documents
            $table->string('chemin_pdf')->nullable();
            $table->string('qr_code_path')->nullable();
            $table->string('hash_verification')->unique()->nullable(); // Pour vérifier l'authenticité
            
            // Métadonnées
            $table->text('notes_admin')->nullable();
            $table->boolean('envoye_par_email')->default(false);
            $table->timestamp('date_envoi')->nullable();
            
            $table->timestamps();
            
            // Index
            $table->index(['status', 'date_signature_client']);
            $table->index(['reservation_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contrats');
    }
};
