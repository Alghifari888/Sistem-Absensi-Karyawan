<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->index(['role', 'is_active']);
        });

        Schema::table('attendances', function (Blueprint $table) {
            $table->index('attendance_date');
        });

        Schema::table('leaves', function (Blueprint $table) {
            $table->index(['user_id', 'is_read']);
            $table->index(['status', 'start_date']);
        });

        Schema::table('overtimes', function (Blueprint $table) {
            $table->index(['user_id', 'is_read']);
            $table->index(['status', 'overtime_date']);
        });

        Schema::table('audit_logs', function (Blueprint $table) {
            $table->index('created_at');
            $table->index('activity');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role', 'is_active']);
        });

        Schema::table('attendances', function (Blueprint $table) {
            $table->dropIndex(['attendance_date']);
        });

        Schema::table('leaves', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'is_read']);
            $table->dropIndex(['status', 'start_date']);
        });

        Schema::table('overtimes', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'is_read']);
            $table->dropIndex(['status', 'overtime_date']);
        });

        Schema::table('audit_logs', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
            $table->dropIndex(['activity']);
        });
    }
};
