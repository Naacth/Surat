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
            $table->string('role')->default('staff');
            $table->string('division')->nullable();
            $table->string('position')->nullable();
            $table->string('phone')->nullable();
            $table->boolean('email_notifications')->default(true);
            $table->string('avatar_path')->nullable();
            $table->boolean('is_active')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role',
                'division', 
                'position',
                'phone',
                'email_notifications',
                'avatar_path',
                'is_active'
            ]);
        });
    }
};