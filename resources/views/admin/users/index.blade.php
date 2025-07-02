@extends('admin.layouts.master')

@section('title', 'Manage Users')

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
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($users as $user)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->fields->phone ?? 'N/A' }}</td>
                                    <td>
                                        <span
                                            class="badge badge-{{ $user->fields->status == 'inactive' ? 'danger' : 'success' }}">
                                            {{ ucfirst($user->fields->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="dropdown">
                                            <button class="btn btn-link text-dark p-0 m-0" type="button"
                                                id="dropdownMenu{{ $user->id }}" data-toggle="dropdown"
                                                aria-haspopup="true" aria-expanded="false">
                                                <i class="fas fa-cog fa-lg"></i>
                                            </button>
                                            {{-- <button class="btn btn-link text-dark p-0 m-0 dropdown-toggle" type="button"
                                                id="dropdownMenu{{ $user->id }}" data-toggle="dropdown"
                                                aria-haspopup="true" aria-expanded="false">
                                                <i class="fas fa-cog fa-lg"></i>
                                            </button> --}}

                                            <ul class="dropdown-menu dropdown-menu-right"
                                                aria-labelledby="dropdownMenu{{ $user->id }}">
                                                 <li>
                                                    @csrf
                                                    <a href="{{ route('admin.users.editBalance', $user->id) }}" type="submit"
                                                        class="dropdown-item text-success">
                                                        <i class="fas fa-edit"></i>
                                                        Edit Balance
                                                    </a>
                                                </li>
                                                <li>
                                                    @csrf
                                                    <a href="{{ route('admin.users.edit', $user->id) }}" type="submit"
                                                        class="dropdown-item text-primary">
                                                        <i class="fas fa-edit"></i>
                                                        Edit User
                                                    </a>
                                                </li>
                                                {{-- Activate / Deactivate --}}
                                                <li>
                                                    <form action="{{ route('admin.users.toggleStatus', $user->id) }}"
                                                        method="POST" class="m-0 p-0">
                                                        @csrf
                                                        <button type="submit"
                                                            class="dropdown-item text-{{ $user->fields->status == 'inactive' ? 'success' : 'secondary' }}">
                                                            <i
                                                                class="fas fa-toggle-{{ $user->fields->status == 'inactive' ? 'on' : 'off' }}"></i>
                                                            {{ $user->fields->status == 'inactive' ? 'Activate' : 'Deactivate' }}
                                                        </button>
                                                    </form>
                                                </li>

                                                {{-- Delete --}}
                                                <li>
                                                    <a class="dropdown-item text-danger" href="#"
                                                        onclick="event.preventDefault(); if(confirm('Are you sure you want to delete this user?')) { document.getElementById('delete-form-{{ $user->id }}').submit(); }">
                                                        <i class="fas fa-trash-alt"></i> Delete
                                                    </a>

                                                    <form id="delete-form-{{ $user->id }}"
                                                        action="{{ route('admin.users.destroy', $user->id) }}"
                                                        method="POST" style="display: none;">
                                                        @csrf
                                                        @method('DELETE')
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>


                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
