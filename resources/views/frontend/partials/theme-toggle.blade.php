{{-- Day / night switch. Every [data-cord-theme] button on the page stays in sync
     (see partials/theme-head). The compact copy lives in the strip for small screens. --}}
@php($themeAr = app()->getLocale() === 'ar')
<button type="button" class="cx-theme{{ ($themeCompact ?? false) ? ' cx-theme--strip' : '' }}" data-cord-theme aria-pressed="false" aria-label="{{ $themeAr ? 'الوضع الليلي' : 'Night mode' }}" title="{{ $themeAr ? 'الوضع الليلي' : 'Night mode' }}">
    <svg class="cx-theme__sun" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="4.2"/><path d="M12 2.6v2.2M12 19.2v2.2M2.6 12h2.2M19.2 12h2.2M5.35 5.35l1.56 1.56M17.09 17.09l1.56 1.56M5.35 18.65l1.56-1.56M17.09 6.91l1.56-1.56"/></svg>
    <svg class="cx-theme__moon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M20.4 14.1A8.6 8.6 0 1 1 9.9 3.6a6.8 6.8 0 0 0 10.5 10.5z"/></svg>
</button>
