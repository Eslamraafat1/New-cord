@extends('dashboard.layouts.master')

@section('title', 'FAQ Section')

@section('content')

<!-- Styles -->
<style>
.faq-container{
    background:#fff;
    border-radius:12px;
    box-shadow:0 4px 20px rgba(0,0,0,0.05);
    padding:25px;
}

.faq-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
    flex-wrap:wrap;
    gap:10px;
}

.faq-title{
    font-size:22px;
    font-weight:700;
    color:#333;
}

.btn-create{
    background:#22c55e;
    color:#fff;
    padding:10px 16px;
    border-radius:8px;
    text-decoration:none;
    font-weight:600;
    transition:0.2s;
}

.btn-create:hover{
    background:#16a34a;
}

.faq-table{
    width:100%;
    border-collapse:collapse;
    overflow:hidden;
    border-radius:10px;
}

.faq-table thead{
    background:#f8fafc;
}

.faq-table th{
    padding:14px;
    text-align:left;
    font-size:13px;
    color:#555;
    text-transform:uppercase;
}

.faq-table td{
    padding:14px;
    border-top:1px solid #eee;
    color:#444;
}

.faq-table tbody tr:hover{
    background:#f1f7ff;
}

.badge-number{
    background:#e0edff;
    color:#2563eb;
    padding:5px 10px;
    border-radius:20px;
    font-size:12px;
    font-weight:600;
}

.actions{
    display:flex;
    justify-content:center;
    gap:8px;
}

.btn-edit{
    background:#3b82f6;
    color:#fff;
    padding:6px 12px;
    border-radius:6px;
    font-size:12px;
    text-decoration:none;
}

.btn-edit:hover{
    background:#2563eb;
}

.btn-delete{
    background:#ef4444;
    color:#fff;
    padding:6px 12px;
    border-radius:6px;
    font-size:12px;
    border:none;
}

.btn-delete:hover{
    background:#dc2626;
}

.empty-state{
    text-align:center;
    padding:40px;
    color:#888;
    font-style:italic;
}
</style>

<div class="main-content">
    <div class="content-wrapper">

        @include('dashboard.components.pages.content-header', ['title' => 'FAQ Section'])

        <section id="faq-section">
            <div class="faq-container">

                <!-- Alerts -->
                @include('dashboard.components.alert.failed-alert')
                @include('dashboard.components.alert.warning-alert')
                @include('dashboard.components.alert.success-alert')

                <!-- Header -->
                <div class="faq-header">
                    <div>
                        <div class="faq-title">Frequently Asked Questions</div>
                        @if($section ?? false)
                            <div style="color:#777;margin-top:5px;">
                                {{ $section->title_en }}
                            </div>
                        @endif
                    </div>

                    <a href="{{ route('faqs.create') }}" class="btn-create">
                        + Create FAQ
                    </a>
                </div>

                <!-- Table -->
                @include('dashboard.components.search', ['found' => $faqs])
                @if($faqs->count() > 0)
                    <table class="faq-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Question</th>
                                <th>Answer</th>
                                <th style="text-align:center;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($faqs as $index => $faq)
                                <tr>
                                    <td><span class="badge-number">{{ $index + 1 }}</span></td>
                                    <td style="font-weight:600;">{{ $faq->question_en }}</td>
                                    <td>{!! \Illuminate\Support\Str::limit(strip_tags($faq->answer_en), 120) !!}</td>
                                    <td>
                                        <div class="actions">
                                            <a href="{{ route('faqs.edit', $faq->id) }}" class="btn-edit">Edit</a>

                                            <form action="{{ route('faqs.destroy', $faq->id) }}" method="POST" class="delete-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-delete">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="empty-state">
                        This section has no FAQs yet, so it will not appear on the frontend FAQ section.
                    </div>
                @endif

            </div>
        </section>

    </div>
</div>

@stop

@push('js')
<!-- SweetAlert2 for Delete Confirmation -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@php($arabic = app('translator')->getLocale() === 'ar')
<script>
document.querySelectorAll('.delete-form').forEach(function(form){
    form.addEventListener('submit', function(e){
        e.preventDefault();
        Swal.fire({
            title: @json($arabic ? 'متأكد؟' : 'Are you sure?'),
            text: @json($arabic ? 'السؤال هيتمسح ومش هينفع يرجع.' : 'You won\'t be able to revert this!'),
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            cancelButtonText: @json($arabic ? 'إلغاء' : 'Cancel'),
            confirmButtonText: @json($arabic ? 'أيوه، امسحه' : 'Yes, delete it!')
        }).then((result) => {
            if(result.isConfirmed){
                form.submit();
            }
        });
    });
});
</script>
@endpush