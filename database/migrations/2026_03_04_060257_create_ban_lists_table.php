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
        Schema::create('ban_lists', function (Blueprint $table) {
           $table->id();

            // Optional reference
            $table->foreignId('athlete_id')->nullable()->constrained('users')->nullOnDelete();

            // Identification fields
            $table->string('license_no')->nullable()->index();
            $table->string('govt_id_no')->nullable()->index();
            $table->string('full_name')->nullable();

            // Ban scope
            $table->foreignId('tournament_id')->nullable()->constrained()->nullOnDelete();
            // null tournament_id = global ban

            // Ban details
            $table->text('reason')->nullable();
            $table->date('ban_start_date')->nullable();
            $table->date('ban_end_date')->nullable();

            // Status
            $table->boolean('is_active')->default(true);

            // Audit
            $table->foreignId('banned_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ban_lists');
    }
};
