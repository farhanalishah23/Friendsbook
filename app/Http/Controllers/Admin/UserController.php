<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Notifications\UserStatusUpdatedNotification;

class UserController extends Controller
{
    public function index()
    {
        $users = User::role('user')->latest()->get();
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        // Logic to show user creation form
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'payable_amount' => 'nullable|numeric',
            'bank_details' => 'nullable|string',
        ]);

        $user = User::create($data);

        $user->fields()->create([
            'phone' => $request->phone,
            'payable_amount' => $request->payable_amount,
            'bank_details' => $request->bank_details,
        ]);

        $user->assignRole('user');

        return redirect()->route('admin.users.index')->with('success', 'User created successfully.');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);

        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'payable_amount' => 'nullable|numeric',
            'bank_details' => 'nullable|string',
        ]);

        $user = User::findOrFail($id);
        $user->update($data);

        $user->fields()->update([
            'phone' => $request->phone,
            'payable_amount' => $request->payable_amount,
            'bank_details' => $request->bank_details,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }

    public function toggleUserStatus($id)
    {
        DB::beginTransaction(); // Start DB transaction

        try {
            $user = User::findOrFail($id);
            $user->fields->status = $user->fields->status == 'active' ? 'inactive' : 'active';
            $user->fields->save();

            $user->notify(new UserStatusUpdatedNotification($user));

            DB::commit();

            return back()->with('success', 'User status updated and notification sent successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error toggling user status: ' . $e->getMessage());
            return back()->with('error', 'Failed to update user status. Please try again.');
        }
    }


}
