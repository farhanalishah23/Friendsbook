<?php

namespace App\Http\Controllers\User;

use App\Models\User;
use App\Models\Country;
use App\Constants\AppConst;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Mail\PasswordResetMail;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use App\Events\UserOnlineStatusChanged;
use App\Http\Requests\UserUpdateProfileRequest;
use App\Http\Requests\UserUpdatePasswordRequest;
use App\Notifications\PasswordResetNotification;
use App\Notifications\UserRegisteredNotification;

class AuthController extends Controller
{
    public function getLogin()
    {
        return view('user.auth.login');
    }

    public function getRegister()
    {
        $countries = Http::get(config('services.countriesnow.countries_url'))->json()['data'];
        if (empty($countries)) $countries = [];
        return view('user.auth.register', compact('countries'));
    }

 public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($request->only('email', 'password'), $request->has('remember'))) {
        $user = auth()->user();  // now user is logged in!

        if ($user->hasRole('user')) {

            if ($user && $user->fields && $user->fields->status == AppConst::INACTIVE) {
                Auth::logout();
                return back()->with('error', 'Your account is deactivated. Please contact support.');
            }

            // Update status to online if you want to save in DB
            $user->update(['status' => 1]);

            // Broadcast the online event
            broadcast(new UserOnlineStatusChanged($user->id, 1))->toOthers();

            return redirect()->route('feed')->with('success', 'Login successful!');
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
            // 'name' => 'required|string|max:255', // first name
            // 'last_name' => 'nullable|string|max:255',
            // 'email' => 'required|string|email|max:255|unique:users',
            // 'phone' => 'required|string|max:20',
            // 'password' => 'required|string|min:8|confirmed',
            // 'terms' => 'accepted',
            // 'country' => 'required|string',
            // 'state' => 'required|string',
            // 'cities' => 'required|array|min:1',
        ]);

        DB::beginTransaction();

        try {
            // Combine full name
            $fullName = $request->name . ($request->last_name ? ' ' . $request->last_name : '');

            // Create user
            $user = User::create([
                'name' => $fullName,
                'email' => $request->email,
                'password' => bcrypt($request->password),
            ]);

            // Save extra fields (phone etc.)
            $user->fields()->create([
                'phone' => $request->phone,
                'username' => Str::lower(Str::substr($request->email, 0, 5) . Str::random(5)),
                'country' => $request->country,
                'state' => $request->state,
                'cities' => json_encode($request->cities),
            ]);

            // Assign default role
            $user->assignRole('user');

            // Optional: notify admin or auto-login user
            // Auth::login($user);
            // User::role('admin')->first()?->notify(new UserRegisteredNotification($user));

            DB::commit();

            return redirect()->back()->with('success', 'Registration successful – welcome aboard!');
        } catch (\Exception $e) {

            DB::rollBack();
            dd($e->getMessage());
            return redirect()->back()->with('error', 'Registration failed. Please try again.')->withInput();
        }
    }


    public function logout(Request $request)
    {
        $user = User::find(Auth::id());

        if ($user) {
            $user->update(['status' => 0]);

            broadcast(new UserOnlineStatusChanged($user->id, 0));
        }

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
        $user = auth()->user();

        return view('user.auth.settings', compact('user'));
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
