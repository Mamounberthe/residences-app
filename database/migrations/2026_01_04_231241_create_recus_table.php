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
        Schema::create('recus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paiement_id')->constrained()->onDelete('cascade');
            $table->foreignId('client_id')->constrained()->onDelete('cascade');
            $table->foreignId('contrat_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('sejour_id')->nullable()->constrained()->onDelete('set null');
            
            // Informations du reçu
            $table->string('reference')->unique();
            $table->string('type_recu'); // acompte, solde, caution, remboursement
            $table->decimal('montant', 10, 2);
            $table->string('devise')->default('FCFA');
            $table->date('date_paiement');
            $table->string('mode_paiement'); // especes, virement, cheque, orange_money, etc.
            $table->string('reference_paiement')->nullable(); // Référence de la transaction
            
            // Période couverte
            $table->date('periode_debut')->nullable();
            $table->date('periode_fin')->nullable();
            
            // Informations émetteur
            $table->string('emetteur_nom');
            $table->string('emetteur_adresse')->nullable();
            $table->string('emetteur_telephone')->nullable();
            $table->string('emetteur_email')->nullable();
            $table->string('emetteur_ninea')->nullable(); // Pour les entreprises
            
            // Informations bénéficiaire
            $table->string('beneficiaire_nom');
            $table->string('beneficiaire_adresse')->nullable();
            $table->string('beneficiaire_telephone')->nullable();
            $table->string('beneficiaire_email')->nullable();
            $table->string('beneficiaire_cin')->nullable();
            
            // Détails du paiement
            $table->text('description_paiement')->nullable();
            $table->json('details_supplementaires')->nullable(); // Pour stocker des infos supplémentaires
            
            // Documents et vérification
            $table->string('chemin_pdf')->nullable();
            $table->string('qr_code_path')->nullable();
            $table->string('hash_verification')->unique()->nullable();
            $table->string('url_verification')->nullable();
            
            // Statut et validation
            $table->enum('status', ['brouillon', 'valide', 'annule', 'rembourse'])->default('valide');
            $table->timestamp('date_validation')->nullable();
            $table->foreignId('valide_par_user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->text('notes_validation')->nullable();
            
            // Envoi et partage
            $table->boolean('envoye_par_email')->default(false);
            $table->timestamp('date_envoi_email')->nullable();
            $table->boolean('partage_whatsapp')->default(false);
            $table->timestamp('date_partage_whatsapp')->nullable();
            
            // Métadonnées
            $table->text('notes_admin')->nullable();
            $table->string('ip_creation')->nullable();
            $table->string('user_agent_creation')->nullable();
            
            $table->timestamps();
            
            // Index
            $table->index(['client_id', 'date_paiement']);
            $table->index(['paiement_id', 'status']);
            $table->index(['type_recu', 'date_paiement']);
            $table->index(['status', 'date_validation']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recus');
    }
};
