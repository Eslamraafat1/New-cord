@php
    $faqs = \App\Models\Faq::orderBy('order')->get();
    $faqSection = \App\Models\FaqSection::first();

    $faqIsAr = app()->getLocale() == 'ar';
    $title = $faqIsAr ? trim((string) ($faqSection->title_ar ?? '')) : trim((string) ($faqSection->title_en ?? ''));
    // An untranslated (Latin-only) Arabic title falls back to the Arabic UI label.
    if ($title === '' || ($faqIsAr && !preg_match('/\p{Arabic}/u', $title))) {
        $title = $faqIsAr ? 'الأسئلة الشائعة' : 'FAQs';
    }

    $image = $faqSection && $faqSection->image
        ? asset('storage/' . $faqSection->image)
        : asset('storage/methodologies/t2vxNPr6y8RJe4YkjBjXggme0IEpwTsEbwRTJqY9.jpg');
    $faqRows = $faqs->filter(fn ($faq) => ($faqIsAr ? $faq->question_ar : $faq->question_en) && ($faqIsAr ? $faq->answer_ar : $faq->answer_en))->values();
@endphp

@if($faqRows->count() > 0)
{{-- FAQ index: every answer stays in the DOM (the FAQPage schema mirrors it); the
     About motion module turns it into a keyboard-friendly accordion. --}}
<section class="abx-faq" data-abx-faq aria-labelledby="abx-faq-title">
  <div class="abx-faq__grid">
    <div class="abx-faq__aside">
      <div class="abx-faq__sticky">
        <span class="abx-eyebrow"><i></i>{{ $faqIsAr ? 'أسئلة وأجوبة' : 'QUESTIONS & ANSWERS' }}</span>
        <h2 id="abx-faq-title" class="abx-faq__title"><bdi>{{ $title }}</bdi></h2>
        <div class="abx-faq__visual">
          <img src="{{ $image }}" alt="{{ $faqIsAr ? 'رسم توضيحي للأسئلة الشائعة' : 'Frequently asked questions illustration' }}" width="560" height="560" loading="lazy" decoding="async">
          <span class="abx-faq__now" aria-hidden="true"><span class="abx-roll"><b data-abx-faq-now>01</b></span><em>/ {{ str_pad($faqRows->count(), 2, '0', STR_PAD_LEFT) }}</em></span>
        </div>
      </div>
    </div>

    <div class="abx-faq__list">
      @foreach($faqRows as $faq)
        @php
            $question = $faqIsAr ? $faq->question_ar : $faq->question_en;
            $answer = $faqIsAr ? $faq->answer_ar : $faq->answer_en;
            $answerHtml = preg_replace('/(\+\d{10,15})/','<a class="zxqv9-callBtn abx-faq__call" dir="ltr" href="tel:$1"><i class="fas fa-phone-alt"></i> $1</a>', e($answer));
        @endphp
        <div class="abx-q {{ $loop->first ? 'is-open' : '' }}" data-abx-q>
          <h3 class="abx-q__h">
            <button type="button" class="abx-q__btn" id="abx-q-{{ $faq->id }}" aria-expanded="{{ $loop->first ? 'true' : 'false' }}" aria-controls="abx-a-{{ $faq->id }}">
              <span class="abx-q__n" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
              <span class="abx-q__text">{{ $question }}</span>
              <span class="abx-q__icon" aria-hidden="true"><i></i><i></i></span>
            </button>
          </h3>
          <div class="abx-q__panel" id="abx-a-{{ $faq->id }}" role="region" aria-labelledby="abx-q-{{ $faq->id }}">
            <div class="abx-q__clip">
              <div class="abx-q__inner"><p>{!! $answerHtml !!}</p></div>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>
@endif
