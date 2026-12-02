<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Payout;

class EarningsController extends Controller
{
    public function index()
    {
        $payouts = auth()->user()->payouts()
            ->with(['payment.assignment.request'])
            ->latest()->get();

        $stats = [
            'total_earned'  => $payouts->where('status', 'completed')->sum('amount'),
            'pending'       => $payouts->whereIn('status', ['pending', 'processing'])->sum('amount'),
            'completed'     => $payouts->where('status', 'completed')->count(),
        ];

        return view('teacher.earnings.index', compact('payouts', 'stats'));
    }
}
