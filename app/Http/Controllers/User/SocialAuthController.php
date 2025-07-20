<?php

namespace App\Http\Controllers\User;

use App\Models\User;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Events\UserOnlineStatusChanged;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            // Step 1: Try to find existing user
            $user = User::where('email', $googleUser->getEmail())->first();

            if ($user) {
                // Existing user — log in

                Auth::login($user, true);

                $user->status = 1;
                $user->save();

                broadcast(new UserOnlineStatusChanged($user->id, 1))->toOthers();

                return redirect()->route('feed')->with('success', 'Logged in with Google successfully.');
            }

            // Step 2: Create new user
            $user = User::create([
                'name'     => $googleUser->getName(),
                'email'    => $googleUser->getEmail(),
                'password' => bcrypt(Str::random(16)), // Random password
            ]);

            $role = Role::firstOrCreate([
                'name' => 'user',
                'guard_name' => 'web',
            ]);

            $user->assignRole('user');

            // Step 3: Create associated fields
            $user->fields()->create([
                'phone'    => '',
                'username' => Str::lower(Str::substr($user->email, 0, 5) . Str::random(5)),
            ]);

            // Step 4: Store Google profile image (if provided)
            if ($googleUser->getAvatar()) {
                $user->addMediaFromUrl($googleUser->getAvatar())
                    ->toMediaCollection('profile_image');
            }

            // Step 5: Log the new user in
            Auth::login($user, true);
            $user->status = 1;
            $user->save();
            event(new UserOnlineStatusChanged($user->id, 1));
            return redirect()->route('feed')->with('success', 'Account created and logged in with Google.');
        } catch (\Exception $e) {
            return redirect()->route('get.login')->with('error', 'Google login failed. Please try again.');
        }
    }
}
