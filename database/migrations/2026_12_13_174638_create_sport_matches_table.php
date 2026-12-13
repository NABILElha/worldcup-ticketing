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
    Schema::create('sport_matches', function (Blueprint $table) {
        $table->id();
        $table->foreignId('stadium_id')->constrained('stadiums')->cascadeOnDelete();
        $table->foreignId('admin_id')->nullable()->constrained('users')->nullOnDelete();
        $table->string('home_team');
        $table->string('away_team');
        $table->dateTime('match_date');
        $table->string('stage');
        $table->enum('status', ['scheduled', 'live', 'finished', 'cancelled'])->default('scheduled');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sport_matches');
    }
};
