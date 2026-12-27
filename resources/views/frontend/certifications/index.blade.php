@extends('frontend.layouts.master')

@section('title', app()->getLocale() == 'ar' ? 'التقارير' : 'Reports')
@section('meta')
    <meta name="description" content="{{ app()->getLocale() == 'ar' ? 'جميع التقارير والشهادات الصادرة عن كورد ديجيتال.' : 'All reports and certifications published by Cord Digital.' }}">
@stop

@push('studio-styles')
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/polish-pages.css') . '?v=' . substr(md5_file(public_path('assets/frontend/css/polish-pages.css')), 0, 10) }}">
@endpush

@section('content')
    @php($isAr = app()->getLocale() == 'ar')
    <header class="editorial-hero kh">
        <div class="editorial-hero__inner">
            <span class="editorial-hero__eyebrow"><i></i> {{ $isAr ? 'شهادات وتقارير' : 'CERTIFICATIONS & REPORTS' }}</span>
            <h1>{{ $isAr ? 'التقارير' : 'Reports' }}</h1>
            <p>{{ $isAr ? 'جميع التقارير والشهادات الصادرة عن كورد ديجيتال.' : 'All reports and certifications published by Cord Digital.' }}</p>
        </div>
    </header>

    <section class="editorial-listing certs" aria-label="{{ $isAr ? 'جميع التقارير' : 'All reports' }}">
        @if($certifications->count())
            <div class="editorial-listing__head"><span>{{ $isAr ? 'جميع التقارير' : 'ALL REPORTS' }}</span><i></i><span>{{ $certifications->total() }}</span></div>
            <div class="certs__wall">
                @foreach($certifications as $certification)
                    <article class="cert">
                        <a class="cert__frame" href="{{ $certification->certification_image }}" title="{{ $certification->name }}" data-effect="mfp-move-horizontal">
                            <span class="cert__seal" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <img loading="lazy" decoding="async" src="{{ $certification->certification_image }}" alt="{{ $certification->name }}">
                        </a>
                        <h2 class="cert__name">{{ $certification->name }}</h2>
                        @if($certification->certification_file)
                            <a class="cert__link" href="{{ $certification->certification_file }}" target="_blank" rel="noopener"><span>{{ $isAr ? 'تفاصيل التقرير' : 'View report' }}</span><i aria-hidden="true">↗</i></a>
                        @endif
                    </article>
                @endforeach
            </div>
            <div class="editorial-pagination">{{ $certifications->links() }}</div>
        @else
            <div class="polish-empty" role="status">
                <span class="polish-empty__mark" aria-hidden="true"><svg viewBox="0 0 120 120" focusable="false"><circle cx="60" cy="60" r="44" /><circle cx="60" cy="60" r="28" /><path d="M60 16 A44 44 0 0 1 104 60" /></svg></span>
                <p class="polish-empty__title">{{ $isAr ? 'لا توجد تقارير منشورة حالياً.' : 'There are no published reports yet.' }}</p>
                <div class="polish-empty__actions">
                    <a class="polish-btn polish-btn--solid" href="{{ url($isAr ? '/ar/case-study' : '/case-study') }}"><span>{{ $isAr ? 'شاهد أعمالنا' : 'Explore our work' }}</span><i aria-hidden="true">↗</i></a>
                    <a class="polish-btn polish-btn--line" href="{{ url($isAr ? '/ar' : '/') }}"><span>{{ $isAr ? 'الصفحة الرئيسية' : 'Home' }}</span><i aria-hidden="true">↗</i></a>
                </div>
            </div>
        @endif
    </section>
@endsection
