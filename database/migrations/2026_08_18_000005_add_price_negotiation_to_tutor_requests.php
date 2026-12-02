<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tutor_requests', function (Blueprint $table) {
            $table->string('price_status')->default('pending')->after('budget');
            $table->decimal('agreed_budget', 10, 2)->nullable()->after('price_status');
            $table->timestamp('price_decided_at')->nullable()->after('agreed_budget');
        });

        Schema::table('conversations', function (Blueprint $table) {
            $table->foreignId('tutor_request_id')->nullable()->after('assignment_id')
                ->constrained('tutor_requests')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('tutor_request_id');
        });

        Schema::table('tutor_requests', function (Blueprint $table) {
            $table->dropColumn(['price_status', 'agreed_budget', 'price_decided_at']);
        });
    }
};
