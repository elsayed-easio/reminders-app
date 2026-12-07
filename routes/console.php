<?php

use App\Models\Reminder;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schedule;

// Runs every minute (php artisan schedule:work): emails each due reminder to its owner
Schedule::call(function () {
    Reminder::due()->where('mailed', false)->whereNotNull('user_id')->with('user')->each(function (Reminder $r) {
        Mail::raw(
            "تذكير: {$r->title}\nالميعاد: {$r->remind_at->format('Y-m-d H:i')}\n{$r->notes}",
            fn ($m) => $m->to($r->user->email)->subject('تذكير: ' . $r->title)
        );
        $r->forceFill(['mailed' => true])->save();
    });
})->everyMinute();
