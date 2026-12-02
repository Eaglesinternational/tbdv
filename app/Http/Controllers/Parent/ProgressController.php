<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use Barryvdh\DomPDF\Facade\Pdf;

class ProgressController extends Controller
{
    private function getAssignments()
    {
        return Assignment::whereHas('request', fn ($q) => $q->where('parent_id', auth()->id()))
            ->with([
                'request.student',
                'sessions' => fn ($q) => $q->where('status', 'completed')->orderBy('scheduled_at', 'desc'),
                'quizzes.attempts' => fn ($q) => $q->whereHas('student', fn ($sq) =>
                    $sq->whereIn('id', auth()->user()->students()->pluck('id'))
                ),
                'materials.submissions' => fn ($q) => $q->whereHas('student', fn ($sq) =>
                    $sq->whereIn('id', auth()->user()->students()->pluck('id'))
                ),
            ])
            ->get();
    }

    public function index()
    {
        $assignments = $this->getAssignments();
        return view('parent.progress.index', compact('assignments'));
    }

    public function pdf()
    {
        $assignments = $this->getAssignments();
        $pdf = Pdf::loadView('parent.progress.pdf', compact('assignments'))
            ->setPaper('a4', 'portrait');
        return $pdf->download('student-progress-report.pdf');
    }
}
