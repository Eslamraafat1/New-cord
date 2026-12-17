@php
    $isAr = app()->getLocale() === 'ar';
    $aboutOffers = \App\Models\Offer::whereNotIn('id', [7])->orderByRaw('id = 11 DESC, id ASC')->get();
@endphp
@if($aboutOffers->count())
    <div class="about-services" style="margin-top: 18px;">
        <h5 style="color: #062842; font-weight: bold; font-size: 15px; margin-bottom: 10px;">{{ $isAr ? 'خدماتنا' : 'Our Services' }}</h5>
        <div>
            @foreach($aboutOffers as $offer)
                <a href="{{ route($isAr ? 'front.offer.product.index.ar' : 'front.offer.product.index', ['slug' => $offer->slug]) }}"
                   style="display: inline-block; margin: 3px 4px; padding: 5px 14px; border: 1px solid #C3622A; border-radius: 20px; color: #C3622A; font-size: 13px; text-decoration: none; background: #fff;">
                    {{ $isAr ? $offer->name_ar : $offer->name_en }}
                </a>
            @endforeach
        </div>
    </div>
@endif
