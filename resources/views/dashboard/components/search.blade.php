{{-- Search box of a list. $found: the records or the paginator the list shows. --}}
@php
    $q = \App\Support\AdminSearch::text();
    $paged = $found instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;
    $total = $paged ? $found->total() : $found->count();
    $paged && $q !== '' && $found->appends('q', $q);
    $ar = app('translator')->getLocale() === 'ar';
@endphp
@if($q !== '' || $total > 0)
    <form class="adm-search" method="get" action="{{ url()->current() }}" role="search">
        <input type="search" name="q" class="form-control" dir="auto" value="{{ $q }}" maxlength="100" autocomplete="off"
               placeholder="{{ \App\Support\AdminSearch::hint() }}" aria-label="{{ \App\Support\AdminSearch::hint() }}">
        <button type="submit" class="btn btn-primary"><i class="fa fa-search" aria-hidden="true"></i> {{ $ar ? 'بحث' : 'Search' }}</button>
        @if($q !== '')
            <a class="btn btn-secondary" href="{{ url()->current() }}">{{ $ar ? 'عرض الكل' : 'Show all' }}</a>
            <p role="status">{{ $ar ? ($total ? 'عدد النتائج: ' . number_format($total) : 'مفيش نتايج. جرّب كلمة تانية.') : ($total ? 'Results: ' . number_format($total) : 'No results. Try another word.') }}</p>
        @endif
    </form>
@endif
