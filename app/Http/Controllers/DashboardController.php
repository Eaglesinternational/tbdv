<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\ClassSession;
use App\Models\Payment;
use App\Models\Payout;
use App\Models\TutorRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        return match($user->role) {
            'admin'   => $this->adminDashboard($user),
            'teacher' => $this->teacherDashboard($user),
            'parent'  => $this->parentDashboard($user),
            'student' => app(\App\Http\Controllers\Student\LearningController::class)->index(),
            default   => abort(403),
        };
    }

    private function adminDashboard($user)
    {
        $totalRevenue    = Payment::where('status', 'success')->sum('amount');
        $totalPaidOut    = \App\Models\Payout::where('status', 'completed')->sum('amount');
        $platformRetained = round($totalRevenue - $totalPaidOut, 2);

        $stats = [
            'teachers'         => User::where('role', 'teacher')->count(),
            'pending_teachers' => User::where('role', 'teacher')->where('status', 'pending')->count(),
            'parents'          => User::where('role', 'parent')->count(),
            'requests_pending' => TutorRequest::where('status', 'pending')->count(),
            'active_matches'   => Assignment::where('status', 'active')->count(),
            'revenue'          => $totalRevenue,
            'platform_retained'=> $platformRetained,
            'pending_sessions' => ClassSession::where('approval_status', 'pending_approval')->count(),
            'live_sessions'    => ClassSession::where('status', 'live')->count(),
            'pending_reschedules' => \App\Models\RescheduleRequest::where('status', 'pending')->count(),
        ];

        // Revenue last 6 months
        $revenueChart = collect(range(5, 0))->map(function ($i) {
            $month = now()->subMonths($i);
            return [
                'label'  => $month->format('M Y'),
                'amount' => Payment::where('status', 'success')
                    ->whereYear('paid_at', $month->year)
                    ->whereMonth('paid_at', $month->month)
                    ->sum('amount'),
            ];
        });

        // Sessions per month last 6 months
        $sessionsChart = collect(range(5, 0))->map(function ($i) {
            $month = now()->subMonths($i);
            return [
                'label' => $month->format('M Y'),
                'count' => ClassSession::where('status', 'completed')
                    ->whereYear('scheduled_at', $month->year)
                    ->whereMonth('scheduled_at', $month->month)
                    ->count(),
            ];
        });

        $pending_requests = TutorRequest::with(['parent', 'student'])
            ->where('status', 'pending')->latest()->take(5)->get();
        $pending_teachers = User::where('role', 'teacher')->where('status', 'pending')
            ->latest()->take(5)->get();
        $recent_payments = Payment::with(['parent', 'assignment.request'])
            ->where('status', 'success')->latest()->take(5)->get();
        $pending_sessions = ClassSession::with(['assignment.teacher', 'assignment.request.student'])
            ->where('approval_status', 'pending_approval')->latest()->take(5)->get();

        $pending_reschedules = \App\Models\RescheduleRequest::with(['session.assignment.teacher', 'session.assignment.request.student', 'requestedBy'])
            ->where('status', 'pending')->latest()->take(5)->get();

        return view('dashboard.admin', compact('user', 'stats', 'pending_requests', 'pending_teachers', 'recent_payments', 'pending_sessions', 'pending_reschedules', 'revenueChart', 'sessionsChart'));
    }

    private function teacherDashboard($user)
    {
        $avgRating = \App\Models\SessionRating::whereHas('session.assignment', fn($q) => $q->where('teacher_id', $user->id))
            ->avg('rating');

        $stats = [
            'students'       => $user->assignments()->where('status', 'active')->count(),
            'pending_payout' => $user->payouts()->whereIn('status', ['pending','processing'])->sum('amount'),
            'total_earned'   => $user->payouts()->where('status', 'completed')->sum('amount'),
            'avg_rating'     => $avgRating ? round($avgRating, 1) : null,
        ];
        $assignments = $user->assignments()->with(['request.student', 'request.parent'])
            ->where('status', 'active')->latest()->take(5)->get();

        return view('dashboard.teacher', compact('user', 'stats', 'assignments'));
    }

    private function parentDashboard($user)
    {
        $stats = [
            'children'        => $user->students()->count(),
            'active_requests' => $user->tutorRequests()->whereIn('status', ['matched','active'])->count(),
            'pending_requests'=> $user->tutorRequests()->where('status', 'pending')->count(),
            'total_paid'      => $user->payments()->where('status', 'success')->sum('amount'),
        ];
        $requests = $user->tutorRequests()->with(['student', 'assignment.teacher'])
            ->latest()->take(5)->get();

        return view('dashboard.parent', compact('user', 'stats', 'requests'));
    }
}
