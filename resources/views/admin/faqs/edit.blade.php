@extends('admin.layouts.master')

@section('title', 'Edit FAQ')

@section('content')
    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-header">
                <h4>Edit FAQ</h4>
            </div>
            <div class="card-body">
                @include('admin.common.alerts')

                <form action="{{ route('admin.faqs.update', $faq->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        {{-- Question (EN) --}}
                        <div class="col-md-6 mb-3">
                            <label for="question_en">Question (English)</label>
                            <input type="text" name="question[en]" id="question_en"
                                class="form-control @error('question.en') is-invalid @enderror"
                                value="{{ old('question.en', $faq->question['en'] ?? '') }}">
                            @error('question.en')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Question (AR) --}}
                        <div class="col-md-6 mb-3">
                            <label for="question_ar">السؤال (عربي)</label>
                            <input type="text" name="question[ar]" id="question_ar"
                                class="form-control @error('question.ar') is-invalid @enderror"
                                value="{{ old('question.ar', $faq->question['ar'] ?? '') }}">
                            @error('question.ar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Answer (EN) --}}
                        <div class="col-md-6 mb-3">
                            <label for="answer_en">Answer (English)</label>
                            <textarea name="answer[en]" id="answer_en" rows="4"
                                class="form-control @error('answer.en') is-invalid @enderror"
                                placeholder="Enter answer in English">{{ old('answer.en', $faq->answer['en'] ?? '') }}</textarea>
                            @error('answer.en')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Answer (AR) --}}
                        <div class="col-md-6 mb-3">
                            <label for="answer_ar">الإجابة (عربي)</label>
                            <textarea name="answer[ar]" id="answer_ar" rows="4"
                                class="form-control @error('answer.ar') is-invalid @enderror"
                                placeholder="أدخل الإجابة بالعربية">{{ old('answer.ar', $faq->answer['ar'] ?? '') }}</textarea>
                            @error('answer.ar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Buttons --}}
                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('admin.faqs.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
