@extends('layouts.master')

@section('title', 'Withdraw Money')

@section('content')
<main id="site__main" class="2xl:ml-[--w-side] xl:ml-[--w-side-sm] p-2.5 h-[calc(100vh-var(--m-top))] mt-[--m-top] bg-gradient-to-br from-blue-50 to-indigo-100">
    <div class="mx-auto max-w-[480px]">
        <div class="text-center py-6 mb-0">
            <h2 class="text-xl font-bold text-indigo-700 flex items-center justify-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                Withdraw Money
            </h2>
        </div>
        <div class="bg-white shadow-lg rounded-xl p-6">
            <form method="POST" action="{{ route('wallet.save-withdraw') }}" class="space-y-6">
                @csrf
                <div>
                    <label class="block font-medium mb-2 text-gray-700">Amount</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </span>
                        <input type="number" name="amount" class="border p-2 pl-10 rounded w-full focus:ring-2 focus:ring-indigo-400" placeholder="Enter amount" required min="1">
                    </div>
                </div>
                <div>
                    <label class="block font-medium mb-2 text-gray-700">Payment Method</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a5 5 0 00-10 0v2a2 2 0 00-2 2v6a2 2 0 002 2h10a2 2 0 002-2v-6a2 2 0 00-2-2z" /></svg>
                        </span>
                        <select name="payment_method" class="border p-2 pl-10 rounded w-full focus:ring-2 focus:ring-indigo-400" required>
                            <option value="">Select Method</option>
                            <option value="stripe">Stripe</option>
                            <option value="paypal">Paypal</option>
                        </select>
                    </div>
                </div>
                <div class="flex justify-center mt-4">
                    <button type="submit" class="py-2 px-8 bg-indigo-600 btn btn-primary bg-primary text-white  font-semibold rounded shadow  transition-all duration-200 flex items-center gap-2">
                       
                        Withdraw
                    </button>
                </div>
                @if(session('error'))
                    <div class="text-red-500 text-center mt-2">{{ session('error') }}</div>
                @endif
                @if(session('success'))
                    <div class="text-green-600 text-center mt-2">{{ session('success') }}</div>
                @endif
            </form>
        </div>
    </div>
</main>
@endsection
