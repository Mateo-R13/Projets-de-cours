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
        Schema::create('Clients', function (Blueprint $table) {
            $table->id();
            $table->string('nomClient');
            $table->string('prenomClient');
            $table->string('emailClient');
        });

        Schema::table('Commandes', function (Blueprint $table) {
            $table->foreignIdFor(\App\Models\Client::class)->nullable()->constrained()->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('Commandes', function (Blueprint $table) {
            $table->dropForeignIdFor(\App\Models\Client::class);
        });

        Schema::dropIfExists('Clients');
    }
};
