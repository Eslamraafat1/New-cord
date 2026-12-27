{{-- Day / night switch. Every [data-cord-theme] button on the page stays in sync
     (see partials/theme-head). The compact copy lives in the strip for small screens. --}}
@php($themeAr = app()->getLocale() === 'ar')
<button type="button" class="cx-theme{{ ($themeCompact ?? false) ? ' cx-theme--strip' : '' }}" data-cord-theme aria-pressed="false" aria-label="{{ $themeAr ? 'الوضع الليلي' : 'Night mode' }}" title="{{ $themeAr ? 'الوضع الليلي' : 'Night mode' }}">
    <span class="cx-theme__sky" aria-hidden="true"><i></i><i></i><i></i></span>
    <span class="cx-theme__orb" aria-hidden="true"></span>
</button>
