@extends('layouts.master')

@section('title', 'Withdrawals')
@section('content')
    <div class="content-wrapper">

        <!-- Breadcrumb Start -->
        <div class="breadcrumb-wrap bg-spring">
            <img src="{{ asset('img/breadcrumb/br-shape-1.png') }}" alt="Image" class="br-shape-one xs-none">
            <img src="{{ asset('img/breadcrumb/br-shape-2.png') }}" alt="Image" class="br-shape-two xs-none">
            <img src="{{ asset('img/breadcrumb/br-shape-3.png') }}" alt="Image"
                class="br-shape-three moveHorizontal sm-none">
            <img src="{{ asset('img/breadcrumb/br-shape-4.png') }}" alt="Image"
                class="br-shape-four moveVertical sm-none">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-7 col-md-8 col-sm-8">
                        <div class="breadcrumb-title">
                            <h2>Withdrawals</h2>
                            <ul class="breadcrumb-menu list-style">
                                <li><a href="{{ route('home') }}">Home</a></li>
                                <li>Withdrawals</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-5 col-md-4 col-sm-4 xs-none">
                        <div class="breadcrumb-img">
                            <img src="{{ asset('img/breadcrumb/br-shape-5.png') }}" alt="Image"
                                class="br-shape-five animationFramesTwo">
                            <img src="{{ asset('img/breadcrumb/br-shape-6.png') }}" alt="Image"
                                class="br-shape-six bounce">
                            <img src="{{ asset('img/breadcrumb/breadcrumb-3.png') }}" alt="Image">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Breadcrumb End -->

        <!-- Account Section Start -->
        <section class="Login-wrap ptb-100">
            <div class="container">
                <div class="row">
                    <div class="col-xl-8 offset-xl-2 col-lg-8 offset-lg-2 col-md-10 offset-md-1">
                        <div class="login-form-wrap">
                            {{-- <div class="login-header">
                                <h3>Info</h3>
                            </div> --}}
                            <div class="login-form">

                                @include('common.alerts')

                                <div class="login-body">
                                    <form action="{{ route('user.withdrawals.store') }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="image">Total Balance
                                                    </label>
                                                    <input id="image" type="text"
                                                        value="{{ formatAmount($user->fields->balance) }}" disabled
                                                        readonly>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="amount">Amount <span class="text-danger">*</span></label>
                                                    <input id="amount" name="amount" type="amount"
                                                        class="form-control @error('amount') is-invalid @enderror" required>
                                                    @error('amount')
                                                        <span class="text-danger small">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-lg-12">
                                                <div class="form-group w-25 float-end">
                                                    <button class="btn style1" type="submit">Withdraw</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>

                                <p>
                                    You must need to deposit at least <strong>{{ formatAmount($user->fields->payable_amount) }}</strong> to withdraw your money.
                                    <a href="{{ route('user.deposits') }}" class="text-primary">Click here.</a>
                                </p>
                                {{-- widdrawls history --}}
                                <hr>
                                <h4 class="mt-5">Withdrawals History</h4>
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Amount</th>
                                                <th>Status</th>
                                                <th>Created At</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach ($myWithdrawals as $item)
                                                @php
                                                    $status = $item->status;
                                                    $badgeClass = match ($status) {
                                                        'pending' => 'warning',
                                                        'approved' => 'success',
                                                        'rejected' => 'danger',
                                                    };
                                                @endphp
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ formatAmount($item->amount) }}</td>
                                                    <td>
                                                        <span class="badge bg-{{ $badgeClass }}">
                                                            {{ ucfirst($status) }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $item->created_at->format('d M Y') }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Account Section End -->

    </div>
@endsection
