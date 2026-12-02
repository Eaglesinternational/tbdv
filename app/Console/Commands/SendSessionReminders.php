<?php

namespace App\Console\Commands;

use App\Models\AppNotification;
use App\Models\ClassSession;
use Illuminate\Console\Command;

class SendSessionReminders extends Command
{
    protected $signature   = 'sessions:reminders';
    protected $description = 'Send reminders for sessions starting in ~24h and ~1h';

    public function handle(): void
    {
        foreach ([['hours' => 24, 'label' => '24 hours'], ['hours' => 1, 'label' => '1 hour']] as ['hours' => $hours, 'label' => $label]) {
            $sessions = ClassSession::with(['assignment.teacher', 'assignment.request'])
                ->where('approval_status', 'approved')
                ->where('status', 'scheduled')
                ->whereBetween('scheduled_at', [now()->addHours($hours)->subMinutes(5), now()->addHours($hours)->addMinutes(5)])
                ->get();

            foreach ($sessions as $session) {
                $time = $session->scheduled_at->format('D, d M Y \a\t h:i A');
                $body = "\"{$session->title}\" starts in {$label} — {$time}.";

                foreach ([$session->assignment->request->parent_id, $session->assignment->teacher_id] as $userId) {
                    $alreadySent = AppNotification::where('user_id', $userId)
                        ->where('type', 'reminder')
                        ->whereJsonContains('data->session_id', $session->id)
                        ->whereJsonContains('data->hours', $hours)
                        ->exists();

                    if (!$alreadySent) {
                        AppNotification::create([
                            'user_id' => $userId,
                            'type'    => 'reminder',
                            'title'   => "⏰ Session Reminder ({$label})",
                            'body'    => $body,
                            'data'    => ['session_id' => $session->id, 'hours' => $hours],
                        ]);
                    }
                }
            }
        }

        $this->info('Session reminders sent.');
    }
}
