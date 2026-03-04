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
        Schema::create('matches', function (Blueprint $table) {
            $table->id();

            $table->foreignId('bracket_id')->constrained('brackets')->cascadeOnDelete();
            $table->integer('round_no');
            $table->integer('match_no');
            $table->foreignId('athlete1_id')->nullable()->constrained('athletes')->nullOnDelete();
            $table->foreignId('athlete2_id')->nullable()->constrained('athletes')->nullOnDelete();
            $table->foreignId('winner_id')->nullable()->constrained('athletes')->nullOnDelete();
            $table->enum('status', ['pending','running','completed'])->default('pending');
            $table->timestamps();
            $table->index(['bracket_id','round_no']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matches');
    }
};
