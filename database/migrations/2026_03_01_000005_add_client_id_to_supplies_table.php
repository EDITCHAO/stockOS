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
        Schema::table('supplies', function (Blueprint $table) {
            // Ajouter client_id pour isoler les approvisionnements par entreprise
            $table->foreignId('client_id')->nullable()->after('user_id')->constrained()->onDelete('cascade');
            // Ajouter un index pour améliorer les performances
            $table->index('client_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('supplies', function (Blueprint $table) {
            $table->dropIndex(['client_id']);
            $table->dropForeign(['client_id']);
            $table->dropColumn('client_id');
        });
    }
};
