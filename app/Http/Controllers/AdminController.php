<?php

namespace App\Http\Controllers;

use App\Models\Reminder;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin', [
            'users' => User::withCount('reminders')->latest()->get(),
            'totalReminders' => Reminder::count(),
            'upcoming' => Reminder::where('remind_at', '>', now())->count(),
        ]);
    }

    public function toggleAdmin(Request $r, User $user)
    {
        abort_if($user->is($r->user()), 422, 'لا يمكنك تغيير صلاحياتك بنفسك.');
        $user->forceFill(['is_admin' => ! $user->is_admin])->save();

        return back()->with('ok', 'تم تحديث الصلاحية');
    }

    public function destroy(Request $r, User $user)
    {
        abort_if($user->is($r->user()), 422, 'لا يمكنك حذف حسابك من هنا.');
        $user->delete(); // reminders are removed by cascade

        return back()->with('ok', 'تم حذف المستخدم');
    }
}
