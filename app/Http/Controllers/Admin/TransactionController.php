<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::latest()->get();

        return view('admin.transactions.index', compact('transactions'));
    }

    public function destroy($id)
    {
        $transaction = Transaction::findOrFail($id);
        $transaction->delete();

        return back()->with('success', 'Transaction deleted successfully.');
    }

    public function editBalance($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit-balance', compact('user'));
    }

    public function updateBalance(Request $request, $id)
    {
        $data = $request->validate([
            'amount' => 'required|numeric',
            'type' => 'required|string',
        ]);


        if($data['type'] == 'remove' && $data['amount'] < auth()->user()->fields->balance) {
            return back()->with('error', 'Insufficient balance.');
        }

        DB::beginTransaction();

        try {
            $user = User::findOrFail($id);

            if ($data['type'] == 'add') {
                $user->fields()->update([
                    'balance' => $user->fields->balance + $data['amount'],
                ]);
            } else if ($data['type'] == 'remove') {
                $user->fields()->update([
                    'balance' => $user->fields->balance - $data['amount'],
                ]);
            }

            $transactionId = generateTransactionId();

            $transaction = Transaction::create([
                'user_id' => auth()->id(),
                'account_holder_id' => $user->id,
                'amount' => $data['amount'],
                'type' => $data['type'],
                'transaction_id' => $transactionId
            ]);

            if (auth()->user()->hasRole('admin')) {
                $transaction->status = 'approved';
                $transaction->save();
            }

            DB::commit();

            return redirect()->route('admin.transactions.index')->with('success', 'User balance updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }
}
