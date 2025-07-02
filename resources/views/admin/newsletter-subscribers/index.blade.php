@extends('admin.layouts.master')

@section('title', 'Admin - Newsletter Subscribers')

@section('content')
    <div class="container-fluid">
        {{-- Alerts --}}
        @include('admin.common.alerts')

        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Newsletter Subscribers</h6>
            </div>

            <div class="card-body">
                {{-- Table for Site Settings --}}
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Email</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($subscribers as $subscriber)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $subscriber->email }}</td>
                                    <td>
                                        {{-- Dropdown Menu for Actions --}}
                                        <div class="dropdown">
                                            <button class="btn btn-link text-dark p-0 m-0" type="button"
                                                id="dropdownMenu{{ $subscriber->id }}" data-toggle="dropdown"
                                                aria-haspopup="true" aria-expanded="false">
                                                <i class="fas fa-cog fa-lg"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-right"
                                                aria-labelledby="dropdownMenu{{ $subscriber->id }}">

                                                {{-- Delete Action --}}
                                                <li>
                                                    <a class="dropdown-item text-danger" href="#"
                                                        onclick="event.preventDefault();
                                                       if(confirm('Are you sure you want to delete this subscriber?')) {
                                                           document.getElementById('delete-form-{{ $subscriber->id }}').submit(); }">
                                                        <i class="fas fa-trash-alt"></i> Delete
                                                    </a>

                                                    <form id="delete-form-{{ $subscriber->id }}"
                                                        action="{{ route('admin.newsletter.subscribers.delete', $subscriber->id) }}" method="POST"
                                                        style="display: none;">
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
