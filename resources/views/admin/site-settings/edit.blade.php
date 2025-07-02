@extends('admin.layouts.master')

@section('title', 'Edit Site Setting')

@section('content')
    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-header">
                <h4>Edit Site Setting</h4>
            </div>
            <div class="card-body">
                @include('admin.common.alerts')

                {{-- Edit Site Setting Form --}}
                <form action="{{ route('admin.site-settings.update', $siteSetting->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Key --}}
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <label>Key</label>
                            <input type="text" name="key"
                                class="form-control @error('key') is-invalid @enderror" value="{{ old('key', $siteSetting->key) }}"  disabled>
                            @error('key')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Value --}}
                        <div class="col-md-12 form-group">
                            <label>Value</label>
                            <textarea name="value" id="" cols="30" rows="10" class="form-control">
                                {{ old('value', $siteSetting->value) }}
                            </textarea>
                            @error('value')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Submit Button --}}
                    <button type="submit" class="btn btn-primary">Update Setting</button>
                    <a href="{{ route('admin.site-settings.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
                <hr>
            </div>
        </div>
    </div>
@endsection
