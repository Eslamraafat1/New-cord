@php
    $faqs = \App\Models\Faq::orderBy('order')->get();
    $faqSection = \App\Models\FaqSection::first();

    $title = app()->getLocale() == 'ar'
        ? ($faqSection->title_ar ?? 'FAQs')
        : ($faqSection->title_en ?? 'FAQs');

    $image = $faqSection && $faqSection->image
        ? asset('storage/' . $faqSection->image)
        : 'https://corddigital.com/storage/methodologies/t2vxNPr6y8RJe4YkjBjXggme0IEpwTsEbwRTJqY9.jpg';
@endphp

@if($faqs->count() > 0)
<section class="zxqv9-faqSplitSection">
  <div class="zxqv9-wrapperFlex">

    <!-- Image Side -->
    <div class="zxqv9-imageSide">
      <img src="{{ $image }}" alt="FAQ Image">
    </div>

    <!-- FAQ Carousel -->
    <div class="zxqv9-faqSide">
      <h2 class="zxqv9-sectionTitle">{{ $title }}</h2>

      <div class="zxqv9-faqCarousel">
        <div class="zxqv9-faqTrack">
          @php $faqChunks = $faqs->chunk(5); @endphp
          @foreach($faqChunks as $chunkIndex => $chunk)
            <div class="zxqv9-faqPage" data-page="{{ $chunkIndex }}" style="{{ $chunkIndex > 0 ? 'display:none;' : '' }}">
              @foreach($chunk as $faq)
                @php
                    $question = app()->getLocale() == 'ar' ? $faq->question_ar : $faq->question_en;
                    $answer = app()->getLocale() == 'ar' ? $faq->answer_ar : $faq->answer_en;
                    $answerHtml = preg_replace('/(\+\d{10,15})/','<a class="zxqv9-callBtn" dir="ltr" href="tel:$1"><i class="fas fa-phone-alt"></i> $1</a>', e($answer));
                @endphp
                @if($question && $answer)
                <div class="zxqv9-faqItem">
                  <button class="zxqv9-faqQuestion">
                    {{ $question }}
                    <span class="zxqv9-icon"></span>
                  </button>
                  <div class="zxqv9-faqAnswer">
                    <p>{!! $answerHtml !!}</p>
                  </div>
                </div>
                @endif
              @endforeach
            </div>
          @endforeach
        </div>

        @if($faqChunks->count() > 1)
        <div class="zxqv9-faqNav">
          <button class="zxqv9-faqArrow zxqv9-faqPrev" disabled>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
          </button>
          <div class="zxqv9-faqDots">
            @foreach($faqChunks as $i => $chunk)
              <span class="zxqv9-faqDot {{ $i === 0 ? 'active' : '' }}" data-dot="{{ $i }}"></span>
            @endforeach
          </div>
          <button class="zxqv9-faqArrow zxqv9-faqNext">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
          </button>
        </div>
        @endif
      </div>

    </div>

  </div>
</section>
@endif

@push('js')
<script>
document.addEventListener("DOMContentLoaded", function () {
  // FAQ accordion
  const faqItems = document.querySelectorAll(".zxqv9-faqItem");
  faqItems.forEach(item => {
    const button = item.querySelector(".zxqv9-faqQuestion");
    button.addEventListener("click", () => {
      if (item.classList.contains("active")) {
        item.classList.remove("active");
        return;
      }
      faqItems.forEach(el => el.classList.remove("active"));
      item.classList.add("active");
    });
  });

  // FAQ Carousel
  const pages = document.querySelectorAll(".zxqv9-faqPage");
  const dots = document.querySelectorAll(".zxqv9-faqDot");
  const prevBtn = document.querySelector(".zxqv9-faqPrev");
  const nextBtn = document.querySelector(".zxqv9-faqNext");
  if (pages.length <= 1) return;

  let current = 0;
  const total = pages.length;

  function goToPage(n) {
    pages[current].style.display = "none";
    pages[current].classList.remove("zxqv9-fadeIn");
    if (dots[current]) dots[current].classList.remove("active");

    current = n;
    pages[current].style.display = "block";
    void pages[current].offsetWidth;
    pages[current].classList.add("zxqv9-fadeIn");
    if (dots[current]) dots[current].classList.add("active");

    faqItems.forEach(el => el.classList.remove("active"));

    prevBtn.disabled = current === 0;
    nextBtn.disabled = current === total - 1;
  }

  prevBtn.addEventListener("click", () => { if (current > 0) goToPage(current - 1); });
  nextBtn.addEventListener("click", () => { if (current < total - 1) goToPage(current + 1); });
  dots.forEach(dot => {
    dot.addEventListener("click", () => goToPage(parseInt(dot.dataset.dot)));
  });

  // Swipe support for mobile
  let startX = 0;
  const track = document.querySelector(".zxqv9-faqCarousel");
  if (track) {
    track.addEventListener("touchstart", e => { startX = e.touches[0].clientX; }, {passive: true});
    track.addEventListener("touchend", e => {
      const diff = startX - e.changedTouches[0].clientX;
      if (Math.abs(diff) > 50) {
        if (diff > 0 && current < total - 1) goToPage(current + 1);
        else if (diff < 0 && current > 0) goToPage(current - 1);
      }
    }, {passive: true});
  }
});
</script>
@endpush
