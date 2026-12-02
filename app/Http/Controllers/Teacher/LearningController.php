<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ClassroomMaterial;
use App\Models\ClassroomQuiz;
use App\Models\ClassSession;
use App\Models\StudentSubmission;
use Illuminate\Http\Request;

class LearningController extends Controller
{
    public function createQuiz(Request $request, ClassSession $session)
    {
        abort_if($session->assignment->teacher_id !== auth()->id(), 403);
        $data = $request->validate([
            'title'        => 'required|string|max:255',
            'instructions' => 'nullable|string|max:2000',
            'questions'    => 'required|string',
        ]);

        $decoded = json_decode($data['questions'], true);
        if (!is_array($decoded) || empty($decoded)) {
            return back()->withErrors(['questions' => 'Add at least one question.']);
        }

        $questions = collect($decoded)->map(function ($q) {
            if (empty($q['question']) || !isset($q['options'], $q['answer'])) return null;
            $opts = array_values(array_slice((array) $q['options'], 0, 4));
            if (count($opts) !== 4 || array_filter($opts, fn($o) => !is_string($o) || trim($o) === '')) return null;
            $answer = (int) $q['answer'];
            if ($answer < 0 || $answer > 3) return null;
            return ['question' => trim($q['question']), 'options' => $opts, 'answer' => $answer];
        })->filter()->values()->all();

        if (empty($questions)) {
            return back()->withErrors(['questions' => 'No valid questions found.']);
        }

        ClassroomQuiz::create([
            'assignment_id' => $session->assignment_id,
            'session_id'    => $session->id,
            'created_by'    => auth()->id(),
            'title'         => $data['title'],
            'instructions'  => $data['instructions'],
            'questions'     => $questions,
        ]);
        return back()->with('success', 'Quiz published for the student.');
    }

    public function reviewSubmission(Request $request, StudentSubmission $submission)
    {
        abort_if($submission->material->assignment->teacher_id !== auth()->id(), 403);
        $data = $request->validate(['score' => 'nullable|numeric|min:0|max:100', 'feedback' => 'nullable|string|max:2000']);
        $submission->update(['score' => $data['score'], 'feedback' => $data['feedback'], 'status' => 'reviewed', 'reviewed_at' => now()]);
        return back()->with('success', 'Assignment feedback saved.');
    }
}
