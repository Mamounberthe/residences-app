<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('logements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('residence_id')->constrained()->onDelete('cascade');
            $table->string('reference');
            $table->string('type');
            $table->enum('status', ['libre', 'occupe', 'maintenance'])->default('libre');
            $table->integer('surface')->nullable();
            $table->decimal('prix_nuit', 10, 2)->nullable();
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('logements');
    }
};
