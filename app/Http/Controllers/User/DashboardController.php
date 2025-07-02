<?php

namespace App\Http\Controllers\User;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Notifications\UserDepositSubmittedNotification;

class DashboardController extends Controller
{

    public function dashboard()
    {
        $user = auth()->user()->load('deposits');

        $dashboardStats = [
            'total_balance' => $user->fields->balance,
            'total_deposits' => $user->deposits->sum('amount'),
            'pending_deposits' => $user->deposits->where('status', 'pending')->sum('amount'),
            'approved_deposits' => $user->deposits->where('status', 'approved')->sum('amount'),
            'rejected_deposits' => $user->deposits->where('status', 'rejected')->sum('amount'),
            'total_withdrawals' => $user->withdrawals->sum('amount'),
            'pending_withdrawals' => $user->withdrawals->where('status', 'pending')->sum('amount'),
            'approved_withdrawals' => $user->withdrawals->where('status', 'approved')->sum('amount'),
            'rejected_withdrawals' => $user->withdrawals->where('status', 'rejected')->sum('amount'),
        ];

        return view('user.dashboard', compact('user', 'dashboardStats'));
    }

    public function withdrawals()
    {
        $user = auth()->user();
        $myWithdrawals = $user->withdrawals()->latest()->get();

        return view('user.withdrawals', compact('user', 'myWithdrawals'));
    }

    public function withdrawalSubmit(Request $request)
    {
        $data = $request->validate([
            'amount' => 'required|numeric',
        ]);

        $user = auth()->user();

        if ($user->fields->balance < $data['amount'] || $user->fields->balance == 0) {
            return back()->with('error', 'Insufficient balance.');
        }

        if ($data['amount'] <= 0) {
            return back()->with('error', 'Amount must be greater than 0.');
        }

        if (!$user->transactions()->where('type', 'deposit_for_withdrawal')->where('status', 'approved')->exists()) {
            return back()->with('error', 'You must need to deposit at least ' . formatAmount($user->fields->payable_amount) . ' to withdraw your money.');
        }

        if ($user->transactions()->where('type', 'withdrawal')->where('status', 'pending')->exists()) {
            return back()->with('error', 'You already have a pending withdrawal request in progress. Please wait for it to be processed.');
        }

        $transaction = $user->transactions()->create([
            'account_holder_id' => $user->id,
            'amount' => $data['amount'],
            'type' => 'withdrawal',
            'transaction_id' => generateTransactionId(),
        ]);

        return redirect()->back()->with('success', 'Withdrawal submitted successfully! Please wait for admin approval.');
    }

    public function deposits()
    {
        $user = auth()->user();
        $myDeposits = $user->deposits()->latest()->get();

        return view('user.deposits', compact('user', 'myDeposits'));
    }

    public function depositSubmit(Request $request)
    {
        DB::beginTransaction();

        try {
            $data = $request->validate([
                'amount' => 'required|numeric',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif',
                'type' => 'nullable|string',
            ]);

            $user = auth()->user();

            $transaction = $user->transactions()->create([
                'account_holder_id' => $user->id,
                'amount' => $data['amount'],
                'type' => $data['type'] ?? 'deposit',
                'transaction_id' => generateTransactionId(),
            ]);

            if ($request->hasFile('image')) {
                addMediaWithUniqueName($transaction, $request->file('image'), 'image');
            }

            $admin = User::role('admin')->first();
            $admin->notify(new UserDepositSubmittedNotification($data['amount'], $user));

            DB::commit();

            return redirect()->back()->with('success', 'Deposit submitted successfully! Please wait for admin approval.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }
}
