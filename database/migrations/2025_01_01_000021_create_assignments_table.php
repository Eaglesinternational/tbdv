<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('request_id')->constrained('tutor_requests')->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('admin_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('flat_rate', 10, 2);
            $table->enum('pricing_type', ['per_session', 'per_month', 'per_subject']);
            $table->timestamp('matched_at')->nullable();
            $table->string('google_classroom_id')->nullable();
            $table->string('google_classroom_link')->nullable();
            $table->enum('status', ['active', 'paused', 'closed'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('assignments'); }
};
