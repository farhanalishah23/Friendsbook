@extends('layouts.master')

@section('title', 'Deposit Money')

@section('content')
<main id="site__main" class="2xl:ml-[--w-side] xl:ml-[--w-side-sm] p-2.5 h-[calc(100vh-var(--m-top))] mt-[--m-top]">
    <div class="mx-auto max-w-[680px]">
        <div class="text-center py-4 border-b mb-0 dark:border-slate-700">
            <h2 class="text-sm font-medium text-black"> Deposit Money </h2>
        </div>
        <form id="deposit-form" method="POST" action="{{ route('wallet.save-deposit') }}" class="space-y-5 mt-3 p-2">
            @csrf
            <div class="stepper" >
                <!-- Step 1 -->
                <div class="step" id="step-1">
                    <div class="bg-white shadow-lg rounded-lg p-6 w-full max-w-md mx-auto border border-gray-200" style="min-width: 100%">
                        <h3 class="text-xl font-semibold mb-4 text-center text-blue-700">Step 1: Enter Amount</h3>
                        <div class="mb-3">
                            <label class="block font-medium mb-1 text-gray-700">Amount</label>
                            <input type="number" id="amount" class="border p-2 rounded w-full" placeholder="Enter amount" name="amount" required>
                        </div>
                        <div class="flex justify-end gap-2 mt-4">
                            <button type="button" class="py-2 px-4 bg-blue-600 text-white font-semibold rounded-lg shadow-md hover:bg-blue-700" id="next-1">Next</button>
                        </div>
                    </div>
                </div>
                <!-- Step 2 -->
                <div class="step hidden" id="step-2">
                    <div class="bg-white shadow-lg rounded-lg p-6 w-full max-w-md mx-auto border border-gray-200" style="min-width: 100%">
                        <h3 class="text-xl font-semibold mb-4 text-center text-blue-700">Step 2: Deposit Summary</h3>
                        <div class="mb-3">
                            <label class="block font-medium mb-1 text-gray-700">Admin Tax</label>
                            <span id="admin-tax" class="font-bold text-blue-600">$0.00%</span>
                        </div>
                        <div class="mb-3">
                            <label class="block font-medium mb-1 text-gray-700">Total Amount</label>
                            <span id="total-amount" class="font-bold text-green-600">$0.00</span>
                            <input type="hidden" name="total_amount" id="total_am" value="">
                            <input type="hidden" name="admin_tax" id="admin_tax" value="{{ $admin_tax }}">
                        </div>
                        <div class="flex justify-between gap-2 mt-4">
                            <button type="button" class="py-2 px-4 bg-blue-600 text-white font-semibold rounded-lg shadow-md hover:bg-blue-700" id="prev-2">Previous</button>
                            <button type="button" class="py-2 px-4 bg-blue-600 text-white font-semibold rounded-lg shadow-md hover:bg-blue-700" id="next-2">Next</button>
                        </div>
                    </div>
                </div>
                <!-- Step 3 -->
                <div class="step hidden" id="step-3">
                    <div class="bg-white shadow-lg rounded-lg p-6 w-full max-w-md mx-auto border border-gray-200" style="min-width: 100%">
                        <h3 class="text-xl font-semibold mb-4 text-center text-blue-700">Step 3: Payment Method & Card Details</h3>
                        <div class="mb-3">
                            <label class="block font-medium mb-1 text-gray-700">Payment Method</label>
                            <select id="payment_method" class="border p-2 rounded w-full" name="payment_method">
                                <option value="">Select Method</option>
                                <option value="stripe">Stripe</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div id="stripe-section" class="hidden mt-4 flex justify-center" >
                            <div class="bg-white shadow rounded p-6 w-full max-w-sm border border-gray-200" style="min-width: 100%">
                                <h4 class="text-lg font-semibold mb-4 text-center">Payment Details</h4>
                                <div class="mb-3">
                                    <label class="block text-gray-700 mb-1">Name on Card</label>
                                    <input type="text" id="card-holder-name" class="border p-2 rounded w-full" placeholder="Name on Card" required>
                                </div>
                                <div class="mb-3">
                                    <label class="block text-gray-700 mb-1">Card Number</label>
                                    <input type="text" id="card-number" class="border p-2 rounded w-full" placeholder="Card Number" required>
                                </div>
                                <div class="flex gap-2 mb-4">
                                    <div class="w-1/3">
                                        <label class="block text-gray-700 mb-1">CVC</label>
                                        <input type="text" id="card-cvc" class="border p-2 rounded w-full" placeholder="ex. 311" required>
                                    </div>
                                    <div class="w-1/3">
                                        <label class="block text-gray-700 mb-1">Expiration Month</label>
                                        <input type="text" id="card-exp-month" class="border p-2 rounded w-full" placeholder="MM" required>
                                    </div>
                                    <div class="w-1/3">
                                        <label class="block text-gray-700 mb-1">Expiration Year</label>
                                        <input type="text" id="card-exp-year" class="border p-2 rounded w-full" placeholder="YYYY" required>
                                    </div>
                                </div>
                                <input type="hidden" name="stripeToken" value="" id="stripeToken">
                                <div id="card-errors" class="text-red-500 mb-2 text-center"></div>
                                {{--  <div class="flex justify-center">
                                    <button type="submit" class="py-2 px-6 bg-blue-600 text-white font-semibold rounded shadow hover:bg-blue-700">Pay Now</button>
                                </div>  --}}
                            </div>
                        </div>
                        <div class="flex justify-between gap-2 mt-4">
                            <button type="button" class="py-2 px-4 bg-blue-600 text-white font-semibold rounded-lg shadow-md hover:bg-blue-700" id="prev-3">Previous</button>
                            <button type="submit" class="py-2 px-4 bg-blue-600 text-white font-semibold rounded-lg shadow-md hover:bg-blue-700">Save</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</main>
@endsection

@push('scripts')

<script type="text/javascript" src="https://js.stripe.com/v2/"></script>
<script>
    // Stepper logic
    const step1 = document.getElementById('step-1');
    const step2 = document.getElementById('step-2');
    const step3 = document.getElementById('step-3');
    const steps = document.querySelectorAll('.step');
    let currentStep = 0;

    function showStep(index) {
        steps.forEach((step, i) => {
            step.classList.toggle('hidden', i !== index);
        });
    }

    showStep(currentStep);

    // Next buttons
    document.getElementById('next-1')?.addEventListener('click', function() {
        const amountInput = document.getElementById('amount');
        if (!amountInput.value || parseFloat(amountInput.value) <= 0) {
            amountInput.classList.add('border-red-500');
            amountInput.focus();
            return;
        } else {
            amountInput.classList.remove('border-red-500');
        }
        currentStep = 1;
        showStep(currentStep);
        // Calculate tax on next
        const amount = parseFloat(amountInput.value) || 0;
        const adminTax = amount * $('#admin_tax').val()/100;
        const totalAmount = amount + adminTax;
        document.getElementById('admin-tax').textContent = `$${adminTax.toFixed(2)}`;
        document.getElementById('total-amount').textContent = `$${totalAmount.toFixed(2)}`;
        $('#total_am').val(totalAmount.toFixed(2));
    });
    document.getElementById('next-2')?.addEventListener('click', function() {
        currentStep = 2;
        showStep(currentStep);
    });

    // Previous buttons
    document.getElementById('prev-2')?.addEventListener('click', function() {
        currentStep = 0;
        showStep(currentStep);
    });
    document.getElementById('prev-3')?.addEventListener('click', function() {
        currentStep = 1;
        showStep(currentStep);
    });
    document.getElementById('prev-1')?.addEventListener('click', function() {
        currentStep = 0;
        showStep(currentStep);
    });

    // Stripe logic
    const paymentMethodSelect = document.getElementById('payment_method');
    const stripeSection = document.getElementById('stripe-section');

    // Show/hide Stripe section on dropdown change
    paymentMethodSelect.addEventListener('change', function() {
        if (this.value === 'stripe') {
            stripeSection.style.display = 'flex'; // or remove 'hidden' class if using Tailwind
        } else {
            stripeSection.style.display = 'none'; // or add 'hidden' class if using Tailwind
        }
    });

    // On page load, set initial visibility
    if (paymentMethodSelect.value === 'stripe') {
        stripeSection.style.display = 'flex';
    } else {
        stripeSection.style.display = 'none';
    }

    // Stripe.js v2 integration
    @if(env('STRIPE_KEY'))
    Stripe.setPublishableKey('{{ env('STRIPE_KEY') }}');
    document.getElementById('deposit-form').addEventListener('submit', function(e) {
        if (document.getElementById('payment_method').value === 'stripe') {
            e.preventDefault();
            Stripe.card.createToken({
                number: document.getElementById('card-number').value,
                exp_month: document.getElementById('card-exp-month').value,
                exp_year: document.getElementById('card-exp-year').value,
                cvc: document.getElementById('card-cvc').value,
                name: document.getElementById('card-holder-name').value
            }, function(status, response) {
                if (response.error) {
                    document.getElementById('card-errors').textContent = response.error.message;
                } else {
                    var hiddenInput = document.createElement('input');
                    hiddenInput.setAttribute('type', 'hidden');
                    hiddenInput.setAttribute('name', 'stripeToken');
                    hiddenInput.setAttribute('value', response.id);
                    e.target.appendChild(hiddenInput);
                    $('#stripeToken').val(response.id);
                    e.target.submit();
                }
            });
        }
    });
    @endif

    // Card number input validation and formatting
    const cardNumberInput = document.getElementById('card-number');
    cardNumberInput.addEventListener('input', function(e) {
        // Remove all non-digit characters
        let value = e.target.value.replace(/\D/g, '');
        // Add space after every 4 digits
        value = value.replace(/(.{4})/g, '$1 ').trim();
        e.target.value = value;
    });

    // Prevent non-numeric input (optional, for paste/keypress)
    cardNumberInput.addEventListener('keypress', function(e) {
        if (!/[0-9]/.test(e.key)) {
            e.preventDefault();
        }
    });
</script>
@endpush
