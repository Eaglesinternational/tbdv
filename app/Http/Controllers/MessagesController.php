<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class MessagesController extends Controller
{
    public function index()
    {
        if (auth()->user()->isAdmin()) {
            $conversations = auth()->user()->conversations()
                ->with(['latestMessage.sender', 'participants', 'assignment.request'])
                ->latest()->get();

            return view('shared.messages', compact('conversations'));
        }

        $admin = User::where('role', 'admin')->firstOrFail();
        $conversation = Conversation::whereHas('participants', fn ($q) => $q->where('users.id', auth()->id()))
            ->whereHas('participants', fn ($q) => $q->where('users.id', $admin->id))
            ->with(['latestMessage.sender', 'participants'])
            ->first();

        if (! $conversation) {
            $conversation = Conversation::create([
                'title' => 'Support',
            ]);
            $conversation->participants()->syncWithoutDetaching([auth()->id(), $admin->id]);
        }

        $conversations = auth()->user()->conversations()
            ->with(['latestMessage.sender', 'participants', 'assignment.request'])
            ->latest()
            ->get();

        return view('shared.messages', compact('conversations'));
    }

    public function show(Conversation $conversation)
    {
        abort_if(! $conversation->participants->contains(auth()->id()), 403);

        $messages = $conversation->messages()->with('sender')->oldest()->get();

        // Mark unread as read
        $conversation->messages()
            ->where('sender_id', '!=', auth()->id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $conversations = auth()->user()->conversations()
            ->with(['latestMessage.sender', 'participants', 'assignment.request'])
            ->latest()->get();

        return view('shared.messages', compact('conversations', 'conversation', 'messages'));
    }

    public function send(Request $request, Conversation $conversation)
    {
        abort_if(! $conversation->participants->contains(auth()->id()), 403);

        $request->validate(['body' => 'required|string|max:2000']);

        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id'       => auth()->id(),
            'body'            => $request->body,
        ]);

        return back();
    }

    public function unreadCount()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            $count = $user->conversations()
                ->whereHas('messages', fn ($q) => $q->where('sender_id', '!=', $user->id)->whereNull('read_at'))
                ->count();
        } else {
            $admin = User::where('role', 'admin')->firstOrFail();
            $count = Conversation::whereHas('participants', fn ($q) => $q->where('users.id', $user->id))
                ->whereHas('participants', fn ($q) => $q->where('users.id', $admin->id))
                ->whereHas('messages', fn ($q) => $q->where('sender_id', $admin->id)->whereNull('read_at'))
                ->count();
        }

        return response()->json(['count' => $count]);
    }

    public function sync(Request $request, Conversation $conversation)
    {
        abort_if(! $conversation->participants->contains(auth()->id()), 403);

        $afterId = (int) $request->integer('after_id', 0);

        $messages = $conversation->messages()
            ->with('sender')
            ->when($afterId > 0, fn ($q) => $q->where('id', '>', $afterId))
            ->orderBy('id')
            ->get()
            ->map(fn ($message) => [
                'id' => $message->id,
                'sender_id' => $message->sender_id,
                'sender_name' => $message->sender->name,
                'body' => $message->body,
                'created_at' => $message->created_at->format('h:i A'),
                'is_mine' => $message->sender_id === auth()->id(),
            ]);

        $conversation->messages()
            ->where('sender_id', '!=', auth()->id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json([
            'messages' => $messages,
            'last_id' => $messages->last()['id'] ?? $afterId,
        ]);
    }
}
