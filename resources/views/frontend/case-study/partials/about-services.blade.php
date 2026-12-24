@php
    $isAr = app()->getLocale() === 'ar';
    $aboutOffers = \App\Models\Offer::whereNotIn('id', [7])->orderByRaw('id = 11 DESC, id ASC')->get();
@endphp
@if($aboutOffers->count())
    <div class="csd-offers">
        <h5>{{ $isAr ? 'خدماتنا' : 'Our Services' }}</h5>
        <div class="csd-offers__list">
            @foreach($aboutOffers as $offer)
                <a href="{{ route($isAr ? 'front.offer.product.index.ar' : 'front.offer.product.index', ['slug' => $offer->slug]) }}">{{ $isAr ? $offer->name_ar : $offer->name_en }}</a>
            @endforeach
        </div>
    </div>
@endif
