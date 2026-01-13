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
        Schema::create('notification_systems', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('client_id')->nullable()->constrained()->onDelete('cascade');
            
            // Contenu de la notification
            $table->string('titre');
            $table->text('message');
            $table->text('description')->nullable();
            
            // Type et catégorie
            $table->string('type'); // info, success, warning, error, contrat, paiement, incident, systeme
            $table->string('categorie')->nullable(); // admin, client, systeme
            $table->string('priorite')->default('medium'); // low, medium, high, urgent
            
            // Actions possibles
            $table->string('action_text')->nullable();
            $table->string('action_url')->nullable();
            $table->json('action_data')->nullable();
            
            // État de la notification
            $table->boolean('lu')->default(false);
            $table->timestamp('date_lecture')->nullable();
            $table->boolean('archive')->default(false);
            $table->timestamp('date_archive')->nullable();
            
            // Métadonnées
            $table->string('icone')->nullable();
            $table->string('couleur')->nullable();
            $table->json('metadonnees')->nullable(); // Données supplémentaires
            
            // Expédition
            $table->boolean('envoye_email')->default(false);
            $table->timestamp('date_envoi_email')->nullable();
            $table->boolean('envoye_sms')->default(false);
            $table->timestamp('date_envoi_sms')->nullable();
            $table->boolean('envoye_push')->default(false);
            $table->timestamp('date_envoi_push')->nullable();
            $table->boolean('envoye_whatsapp')->default(false);
            $table->timestamp('date_envoi_whatsapp')->nullable();
            
            // Programmation
            $table->timestamp('date_programmee')->nullable();
            $table->boolean('programme')->default(false);
            
            // Références
            $table->morphs('notifiable'); // Polymorphic relation vers le modèle concerné
            $table->string('reference_type')->nullable(); // contrat, paiement, incident, etc.
            $table->unsignedBigInteger('reference_id')->nullable();
            
            $table->timestamps();
            
            // Index
            $table->index(['user_id', 'lu', 'archive']);
            $table->index(['client_id', 'lu', 'archive']);
            $table->index(['type', 'priorite']);
            $table->index(['date_programmee', 'programme']);
            $table->index(['reference_type', 'reference_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_systems');
    }
};
