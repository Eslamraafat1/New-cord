@extends('dashboard.layouts.master')

@section('title', 'Edit FAQ')

@section('content')

<div class="main-content">
    <div class="content-wrapper">

        @include('dashboard.components.pages.content-header', ['title' => 'Edit FAQ'])

        <section id="edit-faq">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-12">
                    <div class="card shadow-sm border-0">

                        <!-- Alerts -->
                        <div class="card-header bg-white border-bottom">
                            @include('dashboard.components.alert.failed-alert')
                            @include('dashboard.components.alert.warning-alert')
                            @include('dashboard.components.alert.success-alert')
                        </div>

                        <div class="card-body">

                            <form action="{{ route('faqs.update', $faq->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="row g-3">

                                    <!-- Question EN -->
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Question (EN)</label>
                                        <input type="text"
                                               name="question_en"
                                               value="{{ old('question_en', $faq->question_en) }}"
                                               class="form-control form-control-lg @error('question_en') is-invalid @enderror"
                                               placeholder="Enter question in English"
                                               required>
                                        @error('question_en')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Question AR -->
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Question (AR)</label>
                                        <input type="text"
                                               name="question_ar"
                                               value="{{ old('question_ar', $faq->question_ar) }}"
                                               class="form-control form-control-lg @error('question_ar') is-invalid @enderror"
                                               dir="rtl"
                                               placeholder="اكتب السؤال بالعربي"
                                               required>
                                        @error('question_ar')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Answer EN -->
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Answer (EN)</label>
                                        <textarea name="answer_en"
                                                  rows="5"
                                                  class="form-control @error('answer_en') is-invalid @enderror"
                                                  placeholder="Enter answer in English"
                                                  required>{{ old('answer_en', $faq->answer_en) }}</textarea>
                                        @error('answer_en')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Answer AR -->
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Answer (AR)</label>
                                        <textarea name="answer_ar"
                                                  rows="5"
                                                  class="form-control @error('answer_ar') is-invalid @enderror"
                                                  dir="rtl"
                                                  placeholder="اكتب الإجابة بالعربي"
                                                  required>{{ old('answer_ar', $faq->answer_ar) }}</textarea>
                                        @error('answer_ar')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Order -->
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold">Order</label>
                                        <input type="number"
                                               name="order"
                                               value="{{ old('order', $faq->order) }}"
                                               class="form-control @error('order') is-invalid @enderror"
                                               placeholder="1"
                                               min="0">
                                        @error('order')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Buttons -->
                                    <div class="col-12 d-flex justify-content-between mt-3">
                                        <a href="{{ route('faqs.index') }}"
                                           class="btn btn-light border px-4">
                                            Cancel
                                        </a>

                                        <button type="submit"
                                                class="btn btn-success px-4 shadow-sm">
                                            Update FAQ
                                        </button>
                                    </div>

                                </div>

                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div>
</div>

@stop

@push('styles')
<style>
.card {
    border-radius: 12px;
}
.form-control,
.form-control-lg {
    border-radius: 8px;
}
.btn {
    border-radius: 8px;
    font-weight: 500;
}
</style>
@endpush