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
            $table->string('full_name')->nullable()->after('password');
            $table->string('license_no', 50)->unique()->nullable()->after('full_name');
            $table->foreignId('team_id')->nullable()->constrained('teams')->cascadeOnUpdate()->restrictOnDelete()->after('license_no');
            $table->enum('sex', ['Male','Female','Other'])->nullable()->after('team_id');
            $table->string('govt_id_type')->nullable()->after('sex');
            $table->string('govt_id_no')->nullable()->after('govt_id_type');
            $table->boolean('banned')->default(false)->after('govt_id_no');
            $table->foreignId('role_id')->nullable()->constrained('roles')->cascadeOnUpdate()->restrictOnDelete()->after('last_login_at')->after('banned');
            $table->index('full_name');
            $table->index('license_no');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropColumn('role_id');
        });
    }
};
