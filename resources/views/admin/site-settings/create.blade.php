@extends('admin.layouts.master')

@section('title', 'Create Site Setting')

@section('content')
    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-header">
                <h4>Create Site Setting</h4>
            </div>
            <div class="card-body">
                @include('admin.common.alerts')

                {{-- Create Site Setting Form --}}
                <form action="{{ route('admin.site-settings.store') }}" method="POST">
                    @csrf

                    {{-- Key --}}
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Key</label>
                            <input type="text" name="key"
                                class="form-control @error('key') is-invalid @enderror" value="{{ old('key') }}">
                            @error('key')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Value --}}
                        <div class="col-md-6 form-group">
                            <label>Value</label>
                            <input type="text" name="value"
                                class="form-control @error('value') is-invalid @enderror" value="{{ old('value') }}">
                            @error('value')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Submit Button --}}
                    <button type="submit" class="btn btn-primary">Save Setting</button>
                    <a href="{{ route('admin.site-settings.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
                <hr>
            </div>
        </div>
    </div>
@endsection
