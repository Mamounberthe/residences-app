<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('depenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('residence_id')->nullable()->constrained()->onDelete('restrict');
            $table->foreignId('logement_id')->nullable()->constrained()->onDelete('restrict');
            $table->decimal('montant', 10, 2);
            $table->date('date_depense');
            $table->string('categorie'); // maintenance, nettoyage, reparation, fournitures, autres
            $table->text('description');
            $table->string('fournisseur')->nullable();
            $table->string('facture_reference')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('depenses');
    }
};

