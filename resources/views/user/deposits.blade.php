@extends('layouts.master')

@section('title', 'Deposits')


@push('styles')
    <style>
        #imageModal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8);
            justify-content: center;
            align-items: center;
        }

        #imageModal img {
            max-width: 90%;
            max-height: 90%;
        }

        #imageModal span {
            position: absolute;
            top: 20px;
            right: 30px;
            font-size: 30px;
            color: white;
            cursor: pointer;
        }
    </style>
@endpush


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
                            <h2>Deposits</h2>
                            <ul class="breadcrumb-menu list-style">
                                <li><a href="{{ route('home') }}">Home</a></li>
                                <li>Deposits</li>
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
                                    <div class="row mb-5">
                                        <div class="col-md-12">
                                            <ul class="list-group">
                                                <li class="list-group-item active" aria-current="true">Bank Details</li>
                                                <li class="list-group-item">{!! $user->fields->bank_details !!}</li>
                                            </ul>
                                        </div>
                                    </div>
                                    <form action="{{ route('user.deposits.store') }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="image">Image Proof <span class="text-danger">*</span>
                                                    </label>
                                                    <input id="image" name="image" type="file"
                                                        class="form-control @error('image') is-invalid @enderror" required
                                                        accept="image/*">
                                                    @error('image')
                                                        <span class="text-danger small">{{ $message }}</span>
                                                    @enderror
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
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="image">Reason (Optional)</label>
                                                    <select name="type" id="type" class="form-control">
                                                        <option value="deposit">Deposit</option>
                                                        <option value="deposit_for_withdrawal">Deposit for Withdrawal
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="form-group w-25 float-end">
                                                    <button class="btn style1" type="submit">Deposit</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>


                                {{-- deposits history --}}
                                <hr>
                                <h4 class="mt-5">Deposits History</h4>
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Proof</th>
                                                <th>Transaction ID</th>
                                                <th>Amount</th>
                                                <th>Status</th>
                                                <th>Type</th>
                                                <th>Created At</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach ($myDeposits as $item)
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
                                                    <td>
                                                        @if ($item->getFirstMediaUrl('image'))
                                                            <img src="{{ $item->getFirstMediaUrl('image') }}"
                                                                class="cursor-pointer" alt="Image" width="50"
                                                                onclick="viewImage('{{ $item->getFirstMediaUrl('image') }}')">
                                                        @else
                                                            N/A
                                                        @endif
                                                    </td>
                                                    <td>{{ $item->transaction_id }}</td>
                                                    <td>{{ formatAmount($item->amount) }}</td>
                                                    <td>
                                                        <span class="badge bg-{{ $badgeClass }}">
                                                            {{ ucfirst($status) }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-primary">
                                                            {{ formatLabel($item->type) }}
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
        <!-- Image Modal -->
        <div id="imageModal"
            style="display:none; position:fixed; z-index:9999; left:0; top:0; width:100%; height:100%; background-color:rgba(0,0,0,0.8); justify-content:center; align-items:center;">
            <span style="position:absolute; top:20px; right:30px; font-size:30px; color:white; cursor:pointer;"
                onclick="closeImage()">&times;</span>
            <img id="modalImage" src="" style="max-width:90%; max-height:90%;">
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function viewImage(url) {
            document.getElementById('modalImage').src = url;
            document.getElementById('imageModal').style.display = 'flex';
        }

        function closeImage() {
            document.getElementById('imageModal').style.display = 'none';
            document.getElementById('modalImage').src = '';
        }
    </script>
@endpush
