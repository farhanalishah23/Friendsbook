<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\CarAd;
use App\Models\ShopRentAd;
use App\Constants\AppConst;
use App\Models\JobSeekerAd;
use App\Models\Transaction;
use App\Models\CommercialAd;
use App\Models\JobVacancyAd;
use Illuminate\Http\Request;
use App\Models\BoatJetSkisAd;
use App\Models\AppWebsiteSaleAd;
use App\Models\InvestorWantedAd;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\MotorcyclesBuggiesAd;
use App\Models\NewsletterSubscriber;
use App\Models\RunningBusinessSaleAd;
use App\Models\CommercialLicenseSaleAd;
use Illuminate\Notifications\DatabaseNotification;

class DashboardController extends Controller
{
    public function index()
    {
        $users = User::notAdmin()->with(['fields', 'deposits', 'withdrawals'])->get();

        $stats = [
            'totalUsersCount'       => $users->count(),
            'activeUsers'           => $users->where('fields.status', 'active')->count(),
            'inactiveUsers'         => $users->where('fields.status', 'inactive')->count(),
            'totalUsersBalance'         => formatAmount($users->sum(fn($u) => $u->fields->balance ?? 0)),
            'totalDeposits'        => formatAmount($users->flatMap->deposits->sum('amount')),
            'pendingDeposits'      => formatAmount($users->flatMap->deposits->where('status', 'pending')->sum('amount')),
            'approvedDeposits'     => formatAmount($users->flatMap->deposits->where('status', 'approved')->sum('amount')),
            'rejectedDeposits'     => formatAmount($users->flatMap->deposits->where('status', 'rejected')->sum('amount')),
            'totalWithdrawals'     => formatAmount($users->flatMap->withdrawals->sum('amount')),
            'pendingWithdrawals'   => formatAmount($users->flatMap->withdrawals->where('status', 'pending')->sum('amount')),
            'approvedWithdrawals'  => formatAmount($users->flatMap->withdrawals->where('status', 'approved')->sum('amount')),
            'rejectedWithdrawals'  => formatAmount($users->flatMap->withdrawals->where('status', 'rejected')->sum('amount')),
        ];


        return view('admin.dashboard', compact('stats'));
    }

    public function notifications()
    {
        return view('admin.notifications-list');
    }

    public function getSubscribers()
    {
        $subscribers = NewsletterSubscriber::latest()->get();

        return view('admin.newsletter-subscribers.index', compact('subscribers'));
    }

    public function deleteSubscriber($id)
    {
        $subscriber = NewsletterSubscriber::find($id);
        $subscriber->delete();

        return redirect()->back()->with('success', 'Subscriber deleted successfully.');
    }

    public function approveTransaction($txnId)
    {
        DB::beginTransaction();

        try {
            $transaction = Transaction::where('transaction_id', $txnId)->first();
            if ($transaction) {
                $transaction->status = 'approved';
                $transaction->save();
            }

            $user = $transaction->accountHolder;
            if ($user) {
                if ($transaction->type == 'deposit') {
                    $user->fields()->update([
                        'balance' => $user->fields->balance + $transaction->amount,
                    ]);
                } else if ($transaction->type == 'withdrawal') {
                    $user->fields()->update([
                        'balance' => $user->fields->balance - $transaction->amount,
                    ]);
                }
            }

            DB::commit();

            return redirect()->back()->with('success', 'Transaction approved successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function rejectTransaction($txnId)
    {
        DB::beginTransaction();

        try {
            $transaction = Transaction::where('transaction_id', $txnId)->first();
            if ($transaction) {
                $transaction->status = 'rejected';
                $transaction->save();
            }

            DB::commit();

            return redirect()->back()->with('success', 'Transaction rejected successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
