<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\UserField;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class WalletController extends Controller
{

    public function wallet(){

         $countries = Http::get(config('services.countriesnow.countries_url'))->json()['data'];
        if (empty($countries)) $countries = [];
        return view('user.wallet.index',compact('countries'));

    }
    public function deposit(Request $request){

        $countries = Http::get(config('services.countriesnow.countries_url'))->json()['data'];
        if (empty($countries)) $countries = [];
        $admin_tax = 5;
        return view('user.wallet.depoit',compact('countries','admin_tax'));

    }
    public function withdraw(){

        $countries = Http::get(config('services.countriesnow.countries_url'))->json()['data'];
        if (empty($countries)) $countries = [];
        return view('user.wallet.withdraw',compact('countries'));

    }
    public function save_deposit(Request $request)
    {
        // dd($request->all());
        // Validation
        $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        // $amount = $request->input('amount');
        // $adminTax = 0.05 * $amount; // Example: 5% admin tax
        $totalAmount = $request->total_amount;

        // Stripe Payment
        if ($request->payment_method === 'stripe') {
            \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));

            try {
                $charge = \Stripe\Charge::create([
                    'amount' => intval($totalAmount * 100), // Stripe amount in cents
                    'currency' => 'usd',
                    'source' => $request->stripeToken,
                    'description' => 'Wallet Deposit by ' . $request->input('card-holder-name'),
                ]);
                $stripeTransactionId = $charge->id;
            } catch (\Exception $e) {
                return back()->withErrors(['stripe' => $e->getMessage()]);
            }
        } else {
            $stripeTransactionId = null;
        }

        // Transaction Table Save
        Transaction::create([
            'user_id' => Auth::user()->id,
            'amount' => $request->total_amount,
            'payment_method' => $request->payment_method,
            'status' => 'approved',
            'account_holder_id' => Auth::user()->id,
            'transaction_id' => $stripeTransactionId,
            'type' => 'deposit'
        ]);
        $available_balance  = Transaction::where('user_id', Auth::user()->id)
                                        ->where('type', 'deposit')
                                        ->where('status', 'approved')
                                        ->sum('amount');
        UserField::where('user_id', Auth::user()->id)
            ->update(['balance' => $available_balance]);
        // Redirect to wallet
        return redirect()->route('wallet.index')->with('success', 'Deposit successful!');
    }
    public function save_withdraw(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'required|in:stripe,paypal',
        ]);

        $userId = Auth::user()->id;

        // User's total deposit amount
        $totalDeposit = Transaction::where('user_id', $userId)
                                ->where('type', 'deposit')
                                ->sum('amount');

        // User's total withdrawn amount
        $totalWithdrawn =  Transaction::where('user_id', $userId)
                                        ->where('type', 'withdrawal')
                                        ->where('status', 'approved')
                                        ->sum('amount');
        $userField = UserField::where('user_id',$userId)->first();

        $availableBalance = $userField->balance;

        if ($request->amount > $availableBalance) {
            return back()->with('error', 'Insufficient balance for withdrawal.');
        }

        Transaction::create([
            'user_id' => $userId,
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'status' => 'pending',
            'account_holder_id' => Auth::user()->id,
            'type' => 'withdrawal'
        ]);
        return redirect()->route('wallet.index')->with('success', 'Withdrawal request submitted successfully.');
    }
}
