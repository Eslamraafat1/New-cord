@extends('dashboard.layouts.master')

@section('title', 'Create FAQ')

@section('content')

<style>
.faq-form-card{
    border-radius:12px;
    box-shadow:0 6px 25px rgba(0,0,0,0.05);
    border:none;
}

.faq-form-header{
    font-size:20px;
    font-weight:700;
    color:#333;
}

.form-section{
    margin-bottom:18px;
}

.form-label{
    font-weight:600;
    margin-bottom:6px;
}

.form-control{
    border-radius:8px;
    border:1px solid #ddd;
}

.form-control:focus{
    border-color:#3b82f6;
    box-shadow:0 0 0 2px rgba(59,130,246,0.1);
}

.input-error{
    border-color:#ef4444 !important;
}

.error-text{
    color:#ef4444;
    font-size:13px;
    margin-top:5px;
}

.btn-create-faq{
    background:#2563eb;
    color:#fff;
    padding:10px 18px;
    border-radius:8px;
    font-weight:600;
    border:none;
    transition:0.2s;
}

.btn-create-faq:hover{
    background:#1d4ed8;
}
</style>

<div class="main-content">
    <div class="content-wrapper">

        @include('dashboard.components.pages.content-header', ['title' => 'Create FAQ'])

        <section id="create-faq">
            <div class="row">
                <div class="col-12">
                    <div class="card faq-form-card">

                        <!-- Alerts -->
                        <div class="card-header bg-white">
                            @include('dashboard.components.alert.failed-alert')
                            @include('dashboard.components.alert.warning-alert')
                            @include('dashboard.components.alert.success-alert')
                        </div>

                        <div class="card-body">

                            <div class="faq-form-header mb-4">
                                Add New FAQ
                            </div>

                            <form action="{{ route('faqs.store') }}" method="POST">
                                @csrf

                                <div class="row">

                                    <!-- Question EN -->
                                    <div class="col-md-6 form-section">
                                        <label class="form-label">Question (English)</label>
                                        <input
                                            type="text"
                                            name="question_en"
                                            value="{{ old('question_en') }}"
                                            class="form-control @error('question_en') input-error @enderror"
                                            placeholder="Enter question in English">

                                        @error('question_en')
                                            <div class="error-text">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Question AR -->
                                    <div class="col-md-6 form-section">
                                        <label class="form-label">Question (Arabic)</label>
                                        <input
                                            type="text"
                                            name="question_ar"
                                            value="{{ old('question_ar') }}"
                                            class="form-control @error('question_ar') input-error @enderror"
                                            dir="rtl"
                                            placeholder="اكتب السؤال بالعربي">

                                        @error('question_ar')
                                            <div class="error-text">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Answer EN -->
                                    <div class="col-md-6 form-section">
                                        <label class="form-label">Answer (English)</label>
                                        <textarea
                                            name="answer_en"
                                            rows="5"
                                            class="form-control @error('answer_en') input-error @enderror"
                                            placeholder="Enter answer in English">{{ old('answer_en') }}</textarea>

                                        @error('answer_en')
                                            <div class="error-text">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Answer AR -->
                                    <div class="col-md-6 form-section">
                                        <label class="form-label">Answer (Arabic)</label>
                                        <textarea
                                            name="answer_ar"
                                            rows="5"
                                            class="form-control @error('answer_ar') input-error @enderror"
                                            dir="rtl"
                                            placeholder="اكتب الإجابة بالعربي">{{ old('answer_ar') }}</textarea>

                                        @error('answer_ar')
                                            <div class="error-text">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Order -->
                                    <div class="col-md-3 form-section">
                                        <label class="form-label">Order</label>
                                        <input
                                            type="number"
                                            name="order"
                                            value="{{ old('order') }}"
                                            class="form-control @error('order') input-error @enderror"
                                            placeholder="1">

                                        @error('order')
                                            <div class="error-text">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Submit -->
                                    <div class="col-12 d-flex justify-content-end mt-3">
                                        <button type="submit" class="btn-create-faq">
                                            Create FAQ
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