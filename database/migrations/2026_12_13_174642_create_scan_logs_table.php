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
    Schema::create('scan_logs', function (Blueprint $table) {
        $table->id();
        $table->foreignId('ticket_id')->nullable()->constrained('tickets')->nullOnDelete();
        $table->foreignId('agent_id')->constrained('users')->cascadeOnDelete();
        $table->string('scanned_token');
        $table->enum('result', ['valid', 'duplicate', 'invalid']);
        $table->timestamp('scanned_at')->useCurrent();
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scan_logs');
    }
};
