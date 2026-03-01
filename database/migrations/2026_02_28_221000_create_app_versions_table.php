<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('app_versions', function (Blueprint $table) {
            $table->id();
            $table->string('version'); // 1.0.0, 1.1.0, etc.
            $table->string('name'); // Nom de la version
            $table->text('description'); // Description des changements
            $table->text('features')->nullable(); // Nouvelles fonctionnalités (JSON)
            $table->text('fixes')->nullable(); // Corrections de bugs (JSON)
            $table->boolean('is_beta')->default(false); // Version beta ou stable
            $table->boolean('is_current_stable')->default(false); // Version stable actuelle
            $table->boolean('is_current_beta')->default(false); // Version beta actuelle
            $table->timestamp('released_at')->nullable(); // Date de sortie
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('app_versions');
    }
};
