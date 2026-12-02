<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('class_sessions', function (Blueprint $table) {
            $table->enum('approval_status', ['pending_approval', 'approved', 'rejected'])
                  ->default('pending_approval')->after('status');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete()->after('approval_status');
            $table->text('rejection_reason')->nullable()->after('approved_by');
            $table->timestamp('started_at')->nullable()->after('rejection_reason');
        });
    }

    public function down(): void
    {
        Schema::table('class_sessions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('approved_by');
            $table->dropColumn(['approval_status', 'rejection_reason', 'started_at']);
        });
    }
};
