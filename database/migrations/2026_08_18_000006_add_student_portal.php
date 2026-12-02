<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->string('role')->default('parent')->change());
        if (! Schema::hasColumn('students', 'user_id')) {
            Schema::table('students', function (Blueprint $table) {
                $table->foreignId('user_id')->nullable()->unique()->after('parent_id')->constrained('users')->nullOnDelete();
            });
        }

        if (! Schema::hasTable('student_submissions')) Schema::create('student_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('classroom_material_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->text('body')->nullable();
            $table->string('file_path')->nullable();
            $table->string('status')->default('submitted');
            $table->decimal('score', 5, 2)->unsigned()->nullable();
            $table->text('feedback')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
            $table->unique(['classroom_material_id', 'student_id']);
        });

        if (! Schema::hasTable('classroom_quizzes')) Schema::create('classroom_quizzes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assignment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('session_id')->nullable()->constrained('class_sessions')->nullOnDelete();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->text('instructions')->nullable();
            $table->json('questions');
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        if (! Schema::hasTable('quiz_attempts')) Schema::create('quiz_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('classroom_quiz_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->json('answers');
            $table->decimal('score', 5, 2)->unsigned();
            $table->timestamp('submitted_at');
            $table->timestamps();
            $table->unique(['classroom_quiz_id', 'student_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_attempts');
        Schema::dropIfExists('classroom_quizzes');
        Schema::dropIfExists('student_submissions');
        Schema::table('students', fn (Blueprint $table) => $table->dropConstrainedForeignId('user_id'));
        Schema::table('users', fn (Blueprint $table) => $table->enum('role', ['admin', 'parent', 'teacher'])->default('parent')->change());
    }
};
