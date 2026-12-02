<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tutor_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->string('subject');
            $table->string('level');
            $table->enum('pricing_type', ['per_session', 'per_month', 'per_subject']);
            $table->decimal('budget', 10, 2)->nullable();
            $table->json('schedule')->nullable();
            $table->text('notes')->nullable();
            $table->enum('status', ['pending', 'matched', 'active', 'closed'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('tutor_requests'); }
};
