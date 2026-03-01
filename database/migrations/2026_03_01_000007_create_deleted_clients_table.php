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
        Schema::create('deleted_clients', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique(); // Email du client supprimé
            $table->string('name'); // Nom de l'entreprise supprimée
            $table->text('reason')->nullable(); // Raison de la suppression
            $table->timestamp('deleted_at'); // Date de suppression
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deleted_clients');
    }
};
