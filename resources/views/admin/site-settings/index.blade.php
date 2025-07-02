@extends('admin.layouts.master')

@section('title', 'Admin - Site Settings')

@section('content')
    <div class="container-fluid">
        {{-- Alerts --}}
        @include('admin.common.alerts')

        {{-- Card for Site Settings Table --}}
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Site Settings</h6>
                {{-- <a type="submit" class="btn btn-primary" href="{{ route('admin.site-settings.create') }}">Add new</a> --}}
            </div>

            <div class="card-body">
                {{-- Table for Site Settings --}}
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Key</th>
                                <th>Value</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            {{-- Loop through the Site Settings --}}
                            @foreach ($siteSettings as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->key }}</td>
                                    <td>{{ substr($item->value, 0, 60) }} {{ strlen($item->value) > 60 ? '...' : '' }}</td>
                                    <td>
                                        {{-- Dropdown Menu for Actions --}}
                                        <div class="dropdown">
                                            <button class="btn btn-link text-dark p-0 m-0" type="button"
                                                id="dropdownMenu{{ $item->id }}" data-toggle="dropdown"
                                                aria-haspopup="true" aria-expanded="false">
                                                <i class="fas fa-cog fa-lg"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-right"
                                                aria-labelledby="dropdownMenu{{ $item->id }}">

                                                {{-- Edit Link --}}
                                                <li>
                                                    <a class="dropdown-item text-primary"
                                                       href="{{ route('admin.site-settings.edit', $item->id) }}">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </a>
                                                </li>

                                                {{-- Delete Action --}}
                                                <li>
                                                    <a class="dropdown-item text-danger"
                                                       href="#"
                                                       onclick="event.preventDefault();
                                                       if(confirm('Are you sure you want to delete this setting?')) {
                                                           document.getElementById('delete-form-{{ $item->id }}').submit(); }">
                                                        <i class="fas fa-trash-alt"></i> Delete
                                                    </a>

                                                    <form id="delete-form-{{ $item->id }}"
                                                          action="{{ route('admin.site-settings.destroy', $item->id) }}"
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
