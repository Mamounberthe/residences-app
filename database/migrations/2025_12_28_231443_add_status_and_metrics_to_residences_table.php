<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('residences', function (Blueprint $table) {
            // Ajoutez d'abord le champ status (enum)
            $table->enum('status', ['active', 'inactive', 'maintenance'])
                  ->default('active')
                  ->after('description');

            // Ajoutez les informations d'adresse complémentaires
            $table->string('postal_code', 10)
                  ->nullable()
                  ->after('city');

            $table->string('country')
                  ->default('Sénégal')
                  ->after('postal_code');

            // Ajoutez les champs de contact
            $table->string('contact_phone', 20)
                  ->nullable()
                  ->after('country');

            $table->string('contact_email')
                  ->nullable()
                  ->after('contact_phone');

            // Ajoutez les métriques
            $table->integer('total_logements')
                  ->default(0)
                  ->after('contact_email');

            $table->integer('logements_occupes')
                  ->default(0)
                  ->after('total_logements');

            $table->decimal('taux_occupation', 5, 2)
                  ->default(0.00)
                  ->after('logements_occupes');

            // Ajoutez les informations financières
            $table->decimal('loyer_moyen', 10, 2)
                  ->default(0.00)
                  ->after('taux_occupation');

            $table->decimal('revenus_mensuels', 12, 2)
                  ->default(0.00)
                  ->after('loyer_moyen');

            $table->decimal('depenses_mensuelles', 12, 2)
                  ->default(0.00)
                  ->after('revenus_mensuels');

            // Ajoutez un index pour les recherches fréquentes
            $table->index('status');
            $table->index('city');
            $table->index(['status', 'city']);
        });
    }

    public function down(): void
    {
        Schema::table('residences', function (Blueprint $table) {
            // Supprimez les index d'abord
            $table->dropIndex(['status']);
            $table->dropIndex(['city']);
            $table->dropIndex(['status', 'city']);

            // Supprimez les colonnes ajoutées
            $table->dropColumn([
                'status',
                'postal_code',
                'country',
                'contact_phone',
                'contact_email',
                'total_logements',
                'logements_occupes',
                'taux_occupation',
                'loyer_moyen',
                'revenus_mensuels',
                'depenses_mensuelles'
            ]);
        });
    }
};
