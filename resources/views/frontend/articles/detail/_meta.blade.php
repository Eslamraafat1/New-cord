<ul class="pd-meta {{ $metaClass ?? '' }}" data-pd-rv>
    <li><span>{{ $ar ? 'التخصص' : 'Discipline' }}</span><b>{{ $catName }}</b></li>
    <li><span>{{ $ar ? 'تاريخ النشر' : 'Published' }}</span><b><time datetime="{{ $date->toDateString() }}">{{ $date->translatedFormat('d M Y') }}</time></b></li>
    <li><span>{{ $ar ? 'مدة القراءة' : 'Reading' }}</span><b>{{ $readLabel }}</b></li>
</ul>
