<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\UserField;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function deposit()
    {
        $items = Transaction::where('type', 'deposit')
                            ->with(['user'])
                            ->latest()
                            ->get();
        return view('admin.deposit-transaction.index', compact('items'));
    }
    public function update_deposit_status(Request $request, $id)
    {
        // dd($request->status,$id);
        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $transaction = Transaction::findOrFail($id);
        $transaction->status = $request->status;
        $transaction->save();

        return redirect()->back()->with('success', 'Transaction status updated successfully.');
    }

     public function withdraw()
    {
        $items = Transaction::where('type', 'withdrawal')
                            ->with(['user'])
                            ->latest()
                            ->get();
        return view('admin.withdraw-transaction.index', compact('items'));
    }
    public function update_withdraw_status(Request $request, $id)
    {
        // dd($request->status,$id);
        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);


        $transaction = Transaction::findOrFail($id);

        $userField = UserField::where('user_id',$transaction->user_id)->first();
        $available_balance  = $userField->balance;

         $userField = UserField::where('user_id', $transaction->user_id)->first();
         $balance = $userField->balance;
         if($transaction->amount > $available_balance){

            return back()->with('error', 'Insufficient balance for withdrawal.');
         }
        elseif($request->status == 'approved'){

            $balance = $userField->balance - $transaction->amount;
        }
        UserField::where('user_id', $transaction->user_id)
            ->update(['balance' => $balance]);
        $transaction->status = $request->status;
        $transaction->save();

        return redirect()->back()->with('success', 'Transaction status updated successfully.');
    }
}
