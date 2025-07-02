@extends('admin.layouts.master')

@section('title', 'Edit Privacy Policy')

@section('content')
    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-header">
                <h4>Edit Privacy Policy</h4>
            </div>
            <div class="card-body">
                @include('admin.common.alerts')

                <form action="{{ route('admin.updatePrivacyPolicy') }}" method="POST">
                    @csrf

                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <textarea name="privacy" id="privacy" rows="4" class="form-control rte " placeholder="Enter privacy">{{ siteSetting('privacy') }}</textarea>
                        </div>

                    </div>

                    {{-- Buttons --}}
                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
