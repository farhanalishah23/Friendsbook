<?php

namespace App\Http\Controllers\User;

use App\Models\User;
use App\Constants\AppConst;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Mail\PasswordResetMail;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Notifications\PasswordResetNotification;
use App\Http\Requests\UserUpdateProfileRequest;
use App\Notifications\UserRegisteredNotification;
use App\Http\Requests\UserUpdatePasswordRequest;

class AuthController extends Controller
{
    public function getLogin()
    {
        return view('user.auth.login');
    }

    public function getRegister()
    {
        return view('user.auth.register');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            if (auth()->user()->hasRole('user')) {
                if (auth()->user()->fields->status == AppConst::INACTIVE) {
                    Auth::logout();
                    return back()->with('error', 'Your account is deactivated. Please contact support.');
                }
            } else {
                Auth::logout();
                return back()->with('error', 'Unauthorized role. Please contact support.');
            }
        }

        return back()->with('error', 'Invalid credentials.');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'required|string|max:20',
            'terms'                 => 'accepted',
        ]);
        DB::beginTransaction();
        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => bcrypt($request->password),
            ]);
            $user->fields()->create([
                'phone' => $request->phone,
            ]);
            $user->assignRole('user');

            // $admin = User::role('admin')->first();
            // $admin->notify(new UserRegisteredNotification($user));

            // Auth::login($user);

            DB::commit();
            return redirect()->back()->with('success', 'Registration successful – welcome aboard!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('registerError', 'Registration failed. Please try again.');
        }
    }

    public function logout(Request $request)
    {
        auth()->logout();
        return redirect()->route('get.login');
    }

    public function getProfile()
    {
        return view('user.auth.profile', ['user' => auth()->user()]);
    }

    public function updateProfile(UserUpdateProfileRequest $request)
    {
        $data = $request->validated();

        DB::beginTransaction();
        try {
            $user = auth()->user();

            $user->update([
                'name' => $data['name'],
                'email' => $data['email'],
            ]);

            $user->fields()->update([
                'phone' => $data['phone'],
            ]);

            // if ($request->hasFile('profile_picture')) {
            //     $user->clearMediaCollection('profile_picture');
            //     addMediaWithUniqueName($user, $request->file('profile_picture'), 'profile_picture');
            // }
            DB::commit();
            return redirect()->back()->with('success', 'Profile updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function getSettings()
    {
        return view('user.auth.settings');
    }

    public function changePassword(UserUpdatePasswordRequest $request)
    {
        $user = auth()->user();

        $user->password = bcrypt($request->password);
        $user->save();

        return redirect()->back()->with('success', 'Password changed successfully!');
    }

    public function showResetPassword()
    {
        return view('user.auth.reset-password');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        DB::beginTransaction();
        try {
            $user = User::where('email', $request->email)->first();

            if (!$user) {
                return back()->with('error', 'Email not found.');
            }

            if ($user->hasRole('user')) {
                $token = Str::random(60);
                DB::table('password_reset_tokens')->updateOrInsert(
                    ['email' => $user->email],
                    ['token' => $token, 'created_at' => now()]
                );

                // Mail::to($user->email)->queue(new PasswordResetMail($user, $token));
                $user->notify(new PasswordResetNotification($user, $token));

                DB::commit();
                return back()->with('success', 'Password reset link sent to your email.');
            } else {
                DB::rollBack();
                return back()->with('error', 'Unauthorized role. Please contact support.');
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'An error occurred. Please try again.');
        }
    }

    public function showUpdatePassword($token)
    {
        $userFound = DB::table('password_reset_tokens')->where('token', $token)->first();
        if (!$userFound) {
            return abort(404);
        }

        return view('user.auth.update-password', ['token' => $token]);
    }

    public function updatePasswordSubmit(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'password' => 'required|confirmed|min:8',
        ]);

        DB::beginTransaction();
        try {
            $userFound = DB::table('password_reset_tokens')->where('token', $request->token)->first();
            if (!$userFound) {
                return redirect()->back()->with('error', 'Invalid token.');
            }

            $user = User::where('email', $userFound->email)->first();
            if (!$user) {
                return redirect()->back()->with('error', 'User not found.');
            }

            $user->password = bcrypt($request->password);
            $user->save();

            DB::table('password_reset_tokens')->where('token', $request->token)->delete();

            DB::commit();
            return redirect()->route('get.login')->with('success', 'Password updated successfully. Please login.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
