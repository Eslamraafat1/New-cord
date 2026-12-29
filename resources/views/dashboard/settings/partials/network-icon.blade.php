@if($network === 'tiktok')<svg viewBox="0 0 24 24"><path fill="currentColor" d="M16.6 2h-3.4v13.4a2.9 2.9 0 1 1-2.9-2.9c.3 0 .6 0 .9.1V9.1a6.4 6.4 0 1 0 5.4 6.3V8.6a8 8 0 0 0 4.6 1.5V6.7a4.7 4.7 0 0 1-4.6-4.7z"/></svg>
@elseif($network === 'twitter')<svg viewBox="0 0 24 24"><path fill="currentColor" d="M18.2 2.5h3.4l-7.4 8.4 8.7 11.6h-6.8l-5.4-7-6.1 7H1.2l7.9-9L.8 2.500h7l4.900 6.400 5.500-6.400zm-1.200 18h1.900L6.900 4.400h-2L17 20.500z"/></svg>
@else<i class="fa fa-{{ $icon }}"></i>@endif
