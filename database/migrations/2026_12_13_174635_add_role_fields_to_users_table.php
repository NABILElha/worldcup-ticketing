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
    Schema::table('users', function (Blueprint $table) {
        $table->string('phone')->nullable()->after('email');
        $table->enum('role', ['spectator', 'agent', 'admin'])->default('spectator')->after('password');
        $table->string('preferred_city')->nullable()->after('role');
        $table->string('badge_number')->nullable()->after('preferred_city');
        $table->string('assigned_gate')->nullable()->after('badge_number');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
