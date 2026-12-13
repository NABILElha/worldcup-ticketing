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
    Schema::create('match_zones', function (Blueprint $table) {
        $table->id();
        $table->foreignId('sport_match_id')->constrained('sport_matches')->cascadeOnDelete();
        $table->foreignId('zone_id')->constrained('zones')->cascadeOnDelete();
        $table->decimal('price', 8, 2);
        $table->unsignedInteger('available_seats');
        $table->unique(['sport_match_id', 'zone_id']);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('match_zones');
    }
};
