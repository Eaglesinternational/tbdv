<?php

namespace App\Http\Controllers;

use App\Models\ClassSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class RoomSignalController extends Controller
{
    // Only called on join — does the DB query and caches the result
    private function authorizeAndCache(string $roomId): void
    {
        $session = ClassSession::where('webrtc_room_id', $roomId)
            ->with('assignment.request.student')
            ->firstOrFail();

        $user      = auth()->user();
        $isTeacher = $session->assignment->teacher_id === $user->id;
        $isStudent = $user->isStudent()
                     && $session->assignment->request->student->user_id !== null
                     && $session->assignment->request->student->user_id === $user->id;
        $isParent  = $user->isParent()
                     && $session->assignment->request->parent_id === $user->id;

        abort_if(!$isTeacher && !$isStudent && !$isParent && !$user->isAdmin(), 403);

        Cache::put("room:{$roomId}:auth:{$user->id}", true, now()->addHours(3));
    }

    // Used by all endpoints after join — no DB query
    private function checkCachedAuth(string $roomId): void
    {
        abort_unless(
            Cache::has("room:{$roomId}:auth:" . auth()->id()),
            403,
            'Not authorised for this room. Please rejoin.'
        );
    }

    public function join(Request $request, string $roomId)
    {
        $this->authorizeAndCache($roomId);
        $user = auth()->user();

        Cache::put("room:{$roomId}:member:{$user->id}", [
            'name' => $user->name,
            'ts'   => now()->timestamp,
        ], now()->addHours(3));

        // Add to member index
        $index   = Cache::get("room:{$roomId}:memberindex", []);
        $index[$user->id] = true;
        Cache::put("room:{$roomId}:memberindex", $index, now()->addHours(3));

        return response()->json(['ok' => true, 'user_id' => $user->id]);
    }

    public function members(string $roomId)
    {
        $this->checkCachedAuth($roomId);
        $cutoff = now()->subSeconds(60)->timestamp;
        $myId   = auth()->id();
        $index  = Cache::get("room:{$roomId}:memberindex", []);

        $active = [];
        foreach (array_keys($index) as $uid) {
            if ((int) $uid === $myId) continue;
            $m = Cache::get("room:{$roomId}:member:{$uid}");
            if ($m && $m['ts'] >= $cutoff) {
                $active[] = ['user_id' => (int) $uid, 'name' => $m['name']];
            }
        }

        return response()->json($active);
    }

    public function ping(string $roomId)
    {
        $this->checkCachedAuth($roomId);
        $uid = auth()->id();
        $m   = Cache::get("room:{$roomId}:member:{$uid}");
        if ($m) {
            $m['ts'] = now()->timestamp;
            Cache::put("room:{$roomId}:member:{$uid}", $m, now()->addHours(3));
        }
        return response()->json(['ok' => true]);
    }

    public function signal(Request $request, string $roomId)
    {
        $this->checkCachedAuth($roomId);
        $request->validate(['to' => 'required|integer', 'data' => 'required|array']);

        // Each signal gets its own unique cache key to avoid race condition overwrites
        $uid = uniqid('sig_', true);
        $key = "room:{$roomId}:signals:{$request->to}:{$uid}";
        Cache::put($key, [
            'from'      => auth()->id(),
            'from_name' => auth()->user()->name,
            'data'      => $request->data,
        ], now()->addMinutes(2));

        // Also maintain an index of signal keys for this recipient
        $indexKey = "room:{$roomId}:sigindex:{$request->to}";
        $index    = Cache::get($indexKey, []);
        $index[]  = $key;
        Cache::put($indexKey, $index, now()->addMinutes(2));

        return response()->json(['ok' => true]);
    }

    public function poll(string $roomId)
    {
        $this->checkCachedAuth($roomId);
        $myId     = auth()->id();
        $indexKey = "room:{$roomId}:sigindex:{$myId}";
        $index    = Cache::get($indexKey, []);
        Cache::forget($indexKey);

        $signals = [];
        foreach ($index as $key) {
            $sig = Cache::get($key);
            if ($sig) {
                $signals[] = $sig;
                Cache::forget($key);
            }
        }

        return response()->json($signals);
    }

    public function leave(string $roomId)
    {
        $uid = auth()->id();
        Cache::forget("room:{$roomId}:member:{$uid}");

        $index = Cache::get("room:{$roomId}:memberindex", []);
        unset($index[$uid]);
        Cache::put("room:{$roomId}:memberindex", $index, now()->addHours(3));

        return response()->json(['ok' => true]);
    }
}
