@extends('admin.layouts.master')

@section('title', 'Manage Users')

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
    <div class="container-fluid">
        @include('admin.common.alerts')
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Users</h6>
                <a href="{{ route('admin.users.create') }}" class="btn btn-primary float-right">Add New</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>TXN ID</th>
                                <th>Image</th>
                                <th>Account user</th>
                                <th>TXN By</th>
                                <th>amount</th>
                                <th>Status</th>
                                <th>Type</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($transactions as $transaction)
                                {{-- @if ($transaction->type == 'add') class="table-success" @else class="table-danger" @endif --}}

                                @php
                                    $status = $transaction->status;
                                    $statusBadgeClass = match ($status) {
                                        'pending' => 'warning',
                                        'approved' => 'success',
                                        'rejected' => 'danger',
                                    };

                                    $type = $transaction->type;
                                    // $typeBadgeClass = match ($type) {
                                    //     'add' => 'secondary',
                                    //     'remove' => 'danger',
                                    //     'deposit' => 'primary',
                                    //     'withdrawal' => 'success',
                                    // };
                                @endphp

                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $transaction->transaction_id }}</td>
                                    <td>
                                        @if ($transaction->getFirstMediaUrl('image'))
                                            <img src="{{ $transaction->getFirstMediaUrl('image') }}" class="cursor-pointer"
                                                alt="Image" width="50"
                                                onclick="viewImage('{{ $transaction->getFirstMediaUrl('image') }}')">
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td>{{ $transaction->accountHolder->name }}</td>
                                    <td>{{ $transaction->user->name }}</td>
                                    <td>{{ formatAmount($transaction->amount) }}</td>
                                    <td>
                                        <span class="badge badge-{{ $statusBadgeClass }}">
                                            {{ formatLabel($status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-primary">
                                            {{ formatLabel($type) }}
                                        </span>
                                    </td>
                                    <td>{{ $transaction->created_at->format('d M Y') }}</td>
                                    <td>
                                        @if ($status == 'pending' && ($type == 'withdrawal' || $type == 'deposit' || $type == 'deposit_for_withdrawal'))
                                            <div class="dropdown">
                                                <button class="btn btn-link text-dark p-0 m-0" type="button"
                                                    id="dropdownMenu{{ $transaction->id }}" data-toggle="dropdown"
                                                    aria-haspopup="true" aria-expanded="false">
                                                    <i class="fas fa-cog fa-lg"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-right"
                                                    aria-labelledby="dropdownMenu{{ $transaction->id }}">
                                                    <li>
                                                        <a class="dropdown-item text-success" href="#"
                                                            onclick="event.preventDefault(); if(confirm('Are you sure you want to do this?')) { document.getElementById('approve-form-{{ $transaction->id }}').submit(); }">
                                                            <i class="fas fa-check"></i> Approve
                                                        </a>

                                                        <form id="approve-form-{{ $transaction->id }}"
                                                            action="{{ route('admin.transactions.approve', $transaction->transaction_id) }}"
                                                            method="POST" style="display: none;">
                                                            @csrf
                                                        </form>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item text-danger" href="#"
                                                            onclick="event.preventDefault(); if(confirm('Are you sure you want to do this?')) { document.getElementById('approve-form-{{ $transaction->id }}').submit(); }">
                                                            <i class="fas fa-times"></i> Reject
                                                        </a>

                                                        <form id="approve-form-{{ $transaction->id }}"
                                                            action="{{ route('admin.transactions.reject', $transaction->transaction_id) }}"
                                                            method="POST" style="display: none;">
                                                            @csrf
                                                        </form>
                                                    </li>

                                                </ul>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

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
