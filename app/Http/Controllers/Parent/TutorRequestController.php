<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\TutorRequest;
use App\Models\AppNotification;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\Request;

class TutorRequestController extends Controller
{
    public function index()
    {
        $requests = auth()->user()->tutorRequests()
            ->with(['student', 'assignment.teacher.teacherProfile', 'assignment.familyPackage', 'negotiationConversation'])
            ->latest()->get();

        $children = auth()->user()->students()->get();
        $subjects = Subject::active()->orderBy('level_group')->orderBy('stream')->orderBy('name')->get();

        return view('parent.tutor-requests.index', compact('requests', 'children', 'subjects'));
    }

    public function counterOffer(Request $request, TutorRequest $tutorRequest)
    {
        abort_if($tutorRequest->parent_id !== auth()->id(), 403);
        abort_if($tutorRequest->status !== 'pending', 403, 'This request can no longer be negotiated.');

        $data = $request->validate([
            'budget' => 'required|numeric|min:0',
            'message' => 'required|string|max:2000',
        ]);

        $conversation = $tutorRequest->negotiationConversation;
        abort_unless($conversation, 403, 'Wait for an admin budget response before starting a negotiation.');

        $tutorRequest->update([
            'budget' => $data['budget'],
            'price_status' => 'pending',
            'agreed_budget' => null,
            'price_decided_at' => null,
        ]);

        $conversation->messages()->create(['sender_id' => auth()->id(), 'body' => $data['message']]);

        User::where('role', 'admin')->each(function (User $admin) use ($tutorRequest, $conversation) {
            AppNotification::create([
                'user_id' => $admin->id,
                'type' => 'price_counter_offer',
                'title' => 'New Budget Counter-offer',
                'body' => $tutorRequest->parent->name . ' proposed a new budget for ' . $tutorRequest->subject . '.',
                'data' => ['tutor_request_id' => $tutorRequest->id, 'conversation_id' => $conversation->id],
            ]);
        });

        return back()->with('success', 'Your counter-offer was sent to the admin.');
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id'   => 'required|exists:students,id',
            'subject'      => 'required|string|max:100',
            'level'        => 'nullable|string|max:100',
            'pricing_type' => 'required|in:per_session,per_month,per_subject',
            'budget'       => 'nullable|numeric|min:0',
            'notes'        => 'nullable|string',
        ]);

        auth()->user()->tutorRequests()->create($request->only([
            'student_id', 'subject', 'level', 'pricing_type', 'budget', 'notes',
        ]));

        $tutorReq = auth()->user()->tutorRequests()->latest()->first();
        User::where('role', 'admin')->each(fn ($admin) =>
            AppNotification::create([
                'user_id' => $admin->id,
                'type'    => 'new_tutor_request',
                'title'   => 'New Tutor Request',
                'body'    => auth()->user()->name . ' submitted a tutor request for ' . $tutorReq->subject . '.',
                'data'    => ['tutor_request_id' => $tutorReq->id],
            ])
        );

        return back()->with('success', 'Tutor request submitted successfully. Admin will review and assign a teacher.');
    }

    public function destroy(TutorRequest $tutorRequest)
    {
        abort_if($tutorRequest->parent_id !== auth()->id(), 403);
        abort_if($tutorRequest->status !== 'pending', 403, 'Cannot cancel a matched or active request.');
        $tutorRequest->delete();
        return back()->with('success', 'Request cancelled.');
    }
}
