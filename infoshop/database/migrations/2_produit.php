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
        Schema::create('Produits', function (Blueprint $table) {
            $table->id();
            $table->string('nomProduit');
            $table->string('descProduit');
            $table->decimal('prixProduit');
        });

        Schema::table('ligneCommande', function (Blueprint $table) {
            $table->foreignIdFor(\App\Models\Produit::class)->nullable()->constrained()->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ligneCommande', function (Blueprint $table) {
            $table->dropForeignIdFor(\App\Models\Produit::class);
        });
        
        Schema::dropIfExists('Produits');
    }
};
