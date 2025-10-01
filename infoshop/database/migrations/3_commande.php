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
        Schema::create('Commandes', function (Blueprint $table) {
            $table->id();
            $table->dateTime('dateHeure');
        });

        Schema::table('ligneCommande', function (Blueprint $table) {
            $table->foreignIdFor(\App\Models\Commande::class)->nullable()->constrained()->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ligneCommande', function (Blueprint $table) {
            $table->dropForeignIdFor(\App\Models\Commande::class);
        });

        Schema::dropIfExists(table: 'Commandes');
    }
};
