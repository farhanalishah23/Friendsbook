@extends('layouts.master')

@section('title', 'Dashboard')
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
                            <h2>Dashboard</h2>
                            <ul class="breadcrumb-menu list-style">
                                <li><a href="{{ route('home') }}">Home</a></li>
                                <li>Dashboard</li>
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
                    <div class="col-xl-8 offset-xl-2 col-lg-10 offset-lg-2 col-md-10 offset-md-1">
                        <div class="login-form-wrap">
                            {{-- <div class="login-header">
                                <h3>Info</h3>
                            </div> --}}
                            <div class="login-form">

                                @include('common.alerts')

                                <div class="login-body">
                                    <div class="row">
                                        @php
                                            $statDetails = [
                                                'total_balance' => [
                                                    'title' => 'Total Balance',
                                                    'color' => 'bg-primary',
                                                    'icon' => 'fas fa-wallet',
                                                ],
                                                'total_deposits' => [
                                                    'title' => 'Total Deposits',
                                                    'color' => 'bg-info',
                                                    'icon' => 'fas fa-arrow-down',
                                                ],
                                                'pending_deposits' => [
                                                    'title' => 'Pending Deposits',
                                                    'color' => 'bg-warning',
                                                    'icon' => 'fas fa-hourglass-half',
                                                ],
                                                'approved_deposits' => [
                                                    'title' => 'Approved Deposits',
                                                    'color' => 'bg-success',
                                                    'icon' => 'fas fa-check-circle',
                                                ],
                                                'rejected_deposits' => [
                                                    'title' => 'Rejected Deposits',
                                                    'color' => 'bg-danger',
                                                    'icon' => 'fas fa-times-circle',
                                                ],
                                                'total_withdrawals' => [
                                                    'title' => 'Total Withdrawals',
                                                    'color' => 'bg-info',
                                                    'icon' => 'fas fa-arrow-up',
                                                ],
                                                'pending_withdrawals' => [
                                                    'title' => 'Pending Withdrawals',
                                                    'color' => 'bg-warning',
                                                    'icon' => 'fas fa-hourglass-start',
                                                ],
                                                'approved_withdrawals' => [
                                                    'title' => 'Approved Withdrawals',
                                                    'color' => 'bg-success',
                                                    'icon' => 'fas fa-check-circle',
                                                ],
                                                'rejected_withdrawals' => [
                                                    'title' => 'Rejected Withdrawals',
                                                    'color' => 'bg-danger',
                                                    'icon' => 'fas fa-times-circle',
                                                ],
                                            ];
                                        @endphp

                                        @foreach ($statDetails as $key => $details)
                                            <div
                                                class="@if ($key == 'total_balance') col-md-12 @else col-md-6 @endif mt-3">
                                                <div class="card text-white {{ $details['color'] }}">
                                                    <div class="card-body d-flex align-items-center">
                                                        <div class="me-3">
                                                            <i class="{{ $details['icon'] }} fa-2x text-white"></i>
                                                        </div>
                                                        <div>
                                                            <h5 class="card-title mb-1 text-white">{{ $details['title'] }}
                                                            </h5>
                                                            <p class="card-text fs-5 text-white mb-0 d-flex">
                                                                {{ formatAmount($dashboardStats[$key]) }}

                                                                @if ($key == 'total_balance')
                                                                    <a class="btn btn-warning btn-sm p-2 mx-3" href="{{ route('user.withdrawals') }}">Withdraw</a>
                                                                @endif
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            @if ($key == 'total_balance' || $key == 'rejected_deposits')
                                                <div class="col-12">
                                                    <hr class="mt-5">
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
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
