<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Events\UserOnlineStatusChanged;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            if (Auth::user()->hasRole('admin')) {
                $user = User::find(Auth::id());

                if ($user) {
                    $user->update(['status' => 1]);
                    broadcast(new UserOnlineStatusChanged($user->id, 1));
                }
                broadcast(new UserOnlineStatusChanged($user()->id, 1));
                return redirect()->route('admin.dashboard');
            } else {
                Auth::logout();
                return redirect()->back()->with('error', 'You are not authorized to access admin panel.');
            }
        }

        return back()->with('error', 'Invalid credentials.');
    }

    public function logout(Request $request)
    {
        $user = User::find(Auth::id());

        if ($user) {
            $user->update(['status' => 0]);

            broadcast(new UserOnlineStatusChanged($user->id, 0));
        }

        auth()->logout();
        $request->session()->invalidate();
        return redirect()->route('admin.login');
    }

    public function getProfile()
    {
        return view('admin.auth.profile', ['user' => Auth::user()]);
    }

    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:15',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        DB::beginTransaction();
        try {
            $user = Auth::user();
            $user->name = $data['name'];
            $user->email = $data['email'];
            $file = $request->file('profile_picture');
            if ($file) {
                $user->clearMediaCollection('profile_picture');
                addMediaWithUniqueName($user, $file, 'profile_picture');
            }
            $user->save();
            $user->fields()->update([
                'phone' => $data['phone'],
            ]);

            DB::commit();
            return redirect()->back()->with('success', 'Profile updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to update profile.');
        }
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
            'password_confirmation' => 'required|min:8',
        ]);

        if (!Auth::attempt(['email' => Auth::user()->email, 'password' => $request->current_password])) {
            return back()->with('error', 'Current password is incorrect.');
        }

        $user = Auth::user();
        $user->password = bcrypt($request->password);
        $user->save();

        return redirect()->back()->with('success', 'Password changed successfully.');
    }
}
