@extends('admin.layouts.master')

@section('title', 'Profile')

@section('content')
    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-header">
                <h4>Update Profile</h4>
            </div>
            <div class="card-body">
                @include('admin.common.alerts')
                <form action="{{ route('admin.updateProfile') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    {{-- Profile Picture --}}
                    <div class="d-flex flex-column align-items-center mb-4">
                        <div>
                            <img src="{{ $user->getFirstMediaUrl('profile_picture') ?: asset('admin/img/undraw_profile.svg') }}"
                                alt="Profile Picture" class="rounded-circle mb-3" width="120" height="120"
                                id="preview">
                        </div>
                        <div>
                            <input type="file" name="profile_picture"
                                class="form-control-file @error('profile_picture') is-invalid @enderror"
                                onchange="previewImage(this)" accept=".png, .jpg, .jpeg">
                            @error('profile_picture')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="row">
                        {{-- Name --}}
                        <div class=" col-md-4 form-group">
                            <label>Name</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}"
                                class="form-control @error('name') is-invalid @enderror">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div class=" col-md-4 form-group">
                            <label>Email</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}"
                                class="form-control @error('email') is-invalid @enderror">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Phone --}}
                        <div class=" col-md-4 form-group">
                            <label>Phone</label>
                            <input type="text" name="phone"
                                value="{{ old('phone', $user->fields->phone ?? '') }}"
                                class="form-control @error('phone') is-invalid @enderror">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Submit --}}
                    <button type="submit" class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>
    </div>

    {{-- JS for preview --}}
    <script>
        function previewImage(input) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview').src = e.target.result;
            };
            if (input.files[0]) {
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endsection
