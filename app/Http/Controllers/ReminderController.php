<?php

namespace App\Http\Controllers;

use App\Models\Reminder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ReminderController extends Controller
{
    public function index(Request $r)
    {
        return view('reminders', [
            'reminders' => $r->user()->reminders()->orderBy('remind_at')->get(),
            'types' => Reminder::TYPES,
        ]);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:' . implode(',', array_keys(Reminder::TYPES)),
            'notes' => 'nullable|string',
            'remind_at' => 'required|date',
            'before_minutes' => 'required|integer|min:0|max:10080',
        ]);
        $data['alert_at'] = Carbon::parse($data['remind_at'])->subMinutes((int) $data['before_minutes']);
        $r->user()->reminders()->create($data);

        return back()->with('ok', 'تمت الإضافة');
    }

    public function destroy(Request $r, Reminder $reminder)
    {
        abort_unless($reminder->user_id === $r->user()->id, 403);
        $reminder->delete();

        return back();
    }

    // Polled by the page every 30s: returns this user's due reminders not yet shown in the browser
    public function due(Request $r)
    {
        $items = $r->user()->reminders()->due()->where('shown', false)->get(['id', 'title', 'type', 'remind_at']);
        Reminder::whereIn('id', $items->pluck('id'))->update(['shown' => true]);

        return $items;
    }
}
