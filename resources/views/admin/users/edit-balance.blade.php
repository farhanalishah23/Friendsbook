@extends('admin.layouts.master')

@section('title', 'Edit User')

@section('content')
    <div class="container-fluid">
        @include('admin.common.alerts')

        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Edit ({{ $user->name }}) Balance</h6>
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-secondary">Back to Users</a>
            </div>
            <div class="card-body">

                <form action="{{ route('admin.users.updateBalance', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="mb-3 col-md-4">
                            <label for="balance" class="form-label">Balance</label>
                            <input type="number" class="form-control @error('balance') is-invalid @enderror"
                                id="balance" name="balance"
                                value="{{ old('balance', $user->fields->balance) }}"
                                placeholder="Enter payable amount" readonly disabled>
                            @error('balance')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3 col-md-4">
                            <label for="type" class="form-label">Type</label>
                            <select class="form-control @error('type') is-invalid @enderror" id="type" name="type">
                                <option value="add" {{ old('type', $user->fields->type) == 'add' ? 'selected' : '' }}>Add</option>
                                <option value="remove" {{ old('type', $user->fields->type) == 'remove' ? 'selected' : '' }}>Remove</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3 col-md-4">
                            <label for="amount" class="form-label">Amount</label>
                            <input type="number" class="form-control @error('amount') is-invalid @enderror"
                                id="amount" name="amount"
                                value="{{ old('amount', $user->fields->amount) }}"
                                placeholder="Enter payable amount">
                            @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save me-1"></i> Save Transaction
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
@endsection
