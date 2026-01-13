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
        Schema::table('clients', function (Blueprint $table) {
            // Ajouter la clé étrangère vers users
            $table->foreignId('user_id')->nullable()->after('id')->constrained()->onDelete('cascade');
            
            // Renommer les anciens champs vers les nouveaux noms
            $table->renameColumn('firstname', 'prenom');
            $table->renameColumn('lastname', 'nom');
            $table->renameColumn('phone', 'telephone');
            
            // Ajouter les nouveaux champs
            $table->date('date_naissance')->nullable()->after('telephone');
            $table->string('lieu_naissance')->nullable()->after('date_naissance');
            $table->string('nationalite')->nullable()->after('lieu_naissance');
            $table->string('profession')->nullable()->after('nationalite');
            $table->string('photo')->nullable()->after('profession');
            $table->json('documents')->nullable()->after('photo');
            $table->text('notes')->nullable()->after('documents');
            $table->string('statut')->default('actif')->after('notes');
            
            // Modifier les types existants
            $table->string('email')->nullable()->change();
            $table->string('cin')->nullable()->change();
            $table->text('adresse')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            // Supprimer les nouveaux champs
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
            $table->dropColumn('date_naissance');
            $table->dropColumn('lieu_naissance');
            $table->dropColumn('nationalite');
            $table->dropColumn('profession');
            $table->dropColumn('photo');
            $table->dropColumn('documents');
            $table->dropColumn('notes');
            $table->dropColumn('statut');
            
            // Renommer les anciens champs
            $table->renameColumn('prenom', 'firstname');
            $table->renameColumn('nom', 'lastname');
            $table->renameColumn('telephone', 'phone');
        });
    }
};
