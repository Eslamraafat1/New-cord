<nav class="pd-crumbs" aria-label="{{ $ar ? 'مسار التنقل' : 'Breadcrumb' }}">
    <ol>
        <li><a href="{{ $homeUrl }}">{{ $ar ? 'الرئيسية' : 'Home' }}</a></li>
        <li><a href="{{ $backUrl }}">{{ $catName }}</a></li>
        <li aria-current="page"><span>{{ $brand }}</span></li>
    </ol>
</nav>
