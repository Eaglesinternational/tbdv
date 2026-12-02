<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\ClassroomMaterial;
use App\Models\ClassroomQuiz;
use App\Models\ClassSession;
use App\Models\QuizAttempt;
use App\Models\StudentSubmission;
use Illuminate\Http\Request;

class LearningController extends Controller
{
    private function student()
    {
        return auth()->user()->studentProfile()->firstOrFail();
    }

    public function index()
    {
        $student = $this->student();
        $assignmentIds = $student->parent->tutorRequests()->where('student_id', $student->id)
            ->whereHas('assignment', fn ($query) => $query->where('status', 'active'))
            ->pluck('id');

        $sessions = ClassSession::whereHas('assignment', fn ($query) => $query->whereIn('request_id', $assignmentIds))
            ->with('assignment.teacher')->orderByDesc('scheduled_at')->get();
        $materials = ClassroomMaterial::whereHas('assignment', fn ($query) => $query->whereIn('request_id', $assignmentIds))
            ->with(['submissions' => fn ($query) => $query->where('student_id', $student->id)])->latest()->get();
        $quizzes = ClassroomQuiz::whereIn('assignment_id', $sessions->pluck('assignment_id')->unique())
            ->where('is_published', true)->with(['attempts' => fn ($query) => $query->where('student_id', $student->id)])->latest()->get();
        $attendance = $student->user->sessionAttendance()->with('session')->latest('joined_at')->get();

        return view('student.learning.index', compact('student', 'sessions', 'materials', 'quizzes', 'attendance'));
    }

    public function submitAssignment(Request $request, ClassroomMaterial $material)
    {
        $student = $this->student();
        abort_unless($material->type === 'assignment' && $material->assignment->request->student_id === $student->id, 403);
        $data = $request->validate(['body' => 'nullable|string|max:10000', 'file' => 'nullable|file|max:20480']);
        if (blank($data['body'] ?? null) && ! $request->hasFile('file')) {
            return back()->withErrors(['body' => 'Write an answer or attach a file before submitting.']);
        }

        StudentSubmission::updateOrCreate(
            ['classroom_material_id' => $material->id, 'student_id' => $student->id],
            ['body' => $data['body'] ?? null, 'file_path' => $request->hasFile('file') ? $request->file('file')->store('submissions/' . $student->id, 'public') : null, 'status' => 'submitted', 'score' => null, 'feedback' => null, 'reviewed_at' => null]
        );
        return back()->with('success', 'Assignment submitted for review.');
    }

    public function submitQuiz(Request $request, ClassroomQuiz $quiz)
    {
        $student = $this->student();
        abort_unless($quiz->is_published && $quiz->assignment->request->student_id === $student->id, 403);
        abort_if($quiz->attempts()->where('student_id', $student->id)->exists(), 403, 'This quiz has already been submitted.');

        $answers = $request->input('answers', []);
        $correct = collect($quiz->questions)->filter(fn ($question, $index) => (string) ($answers[$index] ?? '') === (string) $question['answer'])->count();
        $score = count($quiz->questions) ? round(($correct / count($quiz->questions)) * 100, 2) : 0;
        QuizAttempt::create(['classroom_quiz_id' => $quiz->id, 'student_id' => $student->id, 'answers' => $answers, 'score' => $score, 'submitted_at' => now()]);
        return back()->with('success', 'Quiz submitted. Your score: ' . $score . '%.');
    }
}
