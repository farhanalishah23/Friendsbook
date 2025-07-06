<?php

namespace App\Http\Controllers\User;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Notifications\UserDepositSubmittedNotification;

class DashboardController extends Controller
{

    public function timeline($username)
    {
        $user = User::whereHas('fields', function ($query) use ($username) {
            $query->where('username', $username);
        })->first();

        if (!$user) {
            abort(404);
        }
        return view('user.timeline', compact('user'));
    }
}
