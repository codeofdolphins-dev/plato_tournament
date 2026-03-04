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
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tournament_id')->constrained('tournaments')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('team_id')->nullable()->constrained('teams')->nullOnDelete(); // new
            $table->foreignId('athlete_id')->constrained('users')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('sport_id')->nullable()->constrained('sports')->nullOnDelete(); // new

            $table->string('fight_category')->nullable();
            $table->string('weight_category')->nullable();
            $table->string('height_category')->nullable();
            $table->string('tshirt_size')->nullable();
            $table->integer('extra_tshirt_qty')->nullable();
            $table->string('extra_tshirt_size')->nullable();
            $table->string('athlete_meal_preference')->nullable();
            $table->integer('extra_meal_veg_qty')->nullable();
            $table->integer('extra_meal_nonveg_qty')->nullable();
            $table->string('meal_preference')->nullable();
            $table->integer('extra_meal_qty')->nullable();

            $table->string('mobile_no')->nullable();
            $table->string('whatsapp_no')->nullable();
            $table->string('email')->nullable();
            $table->string('emergency_contact')->nullable();
            $table->string('emergency_person_name')->nullable();
            $table->string('emergency_relationship')->nullable();

            $table->enum('status', ['hold','approved','rejected'])->default('hold');
            $table->foreignId('submitted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('submitted_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();

            $table->timestamps();

            $table->unique(['tournament_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
