@php($other = app('translator')->getLocale() === 'ar' ? 'en' : 'ar')
<a class="adm-lang" href="{{ route('admin.language', $other) }}" lang="{{ $other }}"><bdi>{{ $other === 'ar' ? 'عربي' : 'English' }}</bdi></a>
