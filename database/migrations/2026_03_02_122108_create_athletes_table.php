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
        Schema::create('athletes', function (Blueprint $table) {
            $table->id();
            $table->string('license_no', 50)->unique()->nullable();
            $table->foreignId('team_id')->constrained('teams')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('full_name');
            $table->string('first_name');
            $table->string('last_name')->nullable();
            $table->date('dob');
            $table->enum('sex', ['Male','Female','Other']);
            $table->string('city');
            $table->string('district');
            $table->string('govt_id_type')->nullable();
            $table->string('govt_id_no')->nullable();
            $table->boolean('banned')->default(false);
            $table->timestamps();
            $table->softDeletes();
            $table->index('full_name');
            $table->index('license_no');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('athletes');
    }
};
