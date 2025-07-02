@extends('admin.layouts.master')

@section('title', 'Admin - FAQs')

@section('content')
    <div class="container-fluid">
        {{-- Alerts --}}
        @include('admin.common.alerts')

        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">FAQs</h6>
                <a type="submit" class="btn btn-primary" href="{{ route('admin.faqs.create') }}">Add new</a>
            </div>

            <div class="card-body">
                {{-- Table for Site Settings --}}
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Question</th>
                                <th>Answer</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($faqs as $faq)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $faq->question }}</td>
                                    <td>{{ $faq->answer }}</td>
                                    <td>
                                        {{-- Dropdown Menu for Actions --}}
                                        <div class="dropdown">
                                            <button class="btn btn-link text-dark p-0 m-0" type="button"
                                                id="dropdownMenu{{ $faq->id }}" data-toggle="dropdown"
                                                aria-haspopup="true" aria-expanded="false">
                                                <i class="fas fa-cog fa-lg"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-right"
                                                aria-labelledby="dropdownMenu{{ $faq->id }}">

                                                {{-- Edit Link --}}
                                                <li>
                                                    <a class="dropdown-item text-primary"
                                                        href="{{ route('admin.faqs.edit', $faq->id) }}">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </a>
                                                </li>

                                                {{-- Delete Action --}}
                                                <li>
                                                    <a class="dropdown-item text-danger" href="#"
                                                        onclick="event.preventDefault();
                                                       if(confirm('Are you sure you want to delete this faq?')) {
                                                           document.getElementById('delete-form-{{ $faq->id }}').submit(); }">
                                                        <i class="fas fa-trash-alt"></i> Delete
                                                    </a>

                                                    <form id="delete-form-{{ $faq->id }}"
                                                        action="{{ route('admin.faqs.destroy', $faq->id) }}" method="POST"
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
