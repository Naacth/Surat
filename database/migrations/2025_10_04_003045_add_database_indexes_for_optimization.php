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
        Schema::table('letters', function (Blueprint $table) {
            // Index untuk optimisasi query berdasarkan user role
            $table->index(['letter_type', 'created_by'], 'idx_letters_type_created');
            $table->index(['letter_type', 'assigned_to'], 'idx_letters_type_assigned');
            $table->index(['letter_type', 'division'], 'idx_letters_type_division');
            $table->index(['company_id', 'letter_type'], 'idx_letters_company_type');
            
            // Index untuk pencarian
            $table->index(['subject'], 'idx_letters_subject');
            $table->index(['letter_number'], 'idx_letters_number');
            $table->index(['status'], 'idx_letters_status');
            $table->index(['priority'], 'idx_letters_priority');
            
            // Index untuk filter tanggal
            $table->index(['date_received'], 'idx_letters_date_received');
            $table->index(['date_sent'], 'idx_letters_date_sent');
            $table->index(['created_at'], 'idx_letters_created_at');
        });

        Schema::table('dispositions', function (Blueprint $table) {
            // Index untuk optimisasi query berdasarkan user role
            $table->index(['to_user_id', 'status'], 'idx_dispositions_to_user_status');
            $table->index(['from_user_id', 'status'], 'idx_dispositions_from_user_status');
            
            // Index untuk filter
            $table->index(['status'], 'idx_dispositions_status');
            $table->index(['priority'], 'idx_dispositions_priority');
            $table->index(['due_date'], 'idx_dispositions_due_date');
            $table->index(['created_at'], 'idx_dispositions_created_at');
        });

        Schema::table('users', function (Blueprint $table) {
            // Index untuk optimisasi query user
            $table->index(['is_active'], 'idx_users_active');
            $table->index(['company_id'], 'idx_users_company');
            $table->index(['role'], 'idx_users_role');
            $table->index(['division'], 'idx_users_division');
        });

        Schema::table('notifications', function (Blueprint $table) {
            // Index untuk optimisasi query notifikasi
            $table->index(['user_id', 'read_at'], 'idx_notifications_user_read');
            $table->index(['type'], 'idx_notifications_type');
            $table->index(['created_at'], 'idx_notifications_created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('letters', function (Blueprint $table) {
            $table->dropIndex('idx_letters_type_created');
            $table->dropIndex('idx_letters_type_assigned');
            $table->dropIndex('idx_letters_type_division');
            $table->dropIndex('idx_letters_company_type');
            $table->dropIndex('idx_letters_subject');
            $table->dropIndex('idx_letters_number');
            $table->dropIndex('idx_letters_status');
            $table->dropIndex('idx_letters_priority');
            $table->dropIndex('idx_letters_date_received');
            $table->dropIndex('idx_letters_date_sent');
            $table->dropIndex('idx_letters_created_at');
        });

        Schema::table('dispositions', function (Blueprint $table) {
            $table->dropIndex('idx_dispositions_to_user_status');
            $table->dropIndex('idx_dispositions_from_user_status');
            $table->dropIndex('idx_dispositions_status');
            $table->dropIndex('idx_dispositions_priority');
            $table->dropIndex('idx_dispositions_due_date');
            $table->dropIndex('idx_dispositions_created_at');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('idx_users_active');
            $table->dropIndex('idx_users_company');
            $table->dropIndex('idx_users_role');
            $table->dropIndex('idx_users_division');
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->dropIndex('idx_notifications_user_read');
            $table->dropIndex('idx_notifications_type');
            $table->dropIndex('idx_notifications_created_at');
        });
    }
};