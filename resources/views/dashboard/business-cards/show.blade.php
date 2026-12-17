@extends('dashboard.layouts.master')
@section('title', 'Business Card - ' . $card->name)
@section('content')
<div class="main-content">
    <div class="content-wrapper">
        <section>
            @include('dashboard.components.pages.content-header', ['title' => 'QR Code - ' . $card->name])
            <div class="row">
                <div class="col-md-5">
                    <div class="card">
                        <div class="card-header"><h4 class="card-title">QR Code</h4></div>
                        <div class="card-content">
                            <div class="card-body text-center">
                                <div id="qrcode" style="display:inline-block;"></div>
                                <br><br>
                                <button class="btn btn-primary" onclick="downloadQR()"><i class="fa fa-download"></i> Download QR Code (PNG)</button>
                                <a href="{{ route('business-cards.download-vcard', $card->id) }}" class="btn btn-success"><i class="fa fa-address-card-o"></i> Download vCard</a>
                                <a href="{{ url('/card/' . $card->slug) }}" target="_blank" class="btn btn-info"><i class="fa fa-external-link"></i> View Public Card</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="card">
                        <div class="card-header"><h4 class="card-title">Card Details</h4></div>
                        <div class="card-content">
                            <div class="card-body">
                                <div class="row">
                                    @if($card->photo)
                                    <div class="col-md-3 text-center mb-2">
                                        <img src="{{ asset($card->photo) }}" alt="{{ $card->name }}" style="width:120px;height:120px;border-radius:50%;object-fit:cover;border:3px solid #ddd;">
                                    </div>
                                    @endif
                                    <div class="col-md-{{ $card->photo ? '9' : '12' }}">
                                        <h3>{{ $card->name }}</h3>
                                        @if($card->job_title)<p class="text-muted"><i class="fa fa-briefcase"></i> {{ $card->job_title }}</p>@endif
                                        @if($card->company)<p><i class="fa fa-building"></i> {{ $card->company }}</p>@endif
                                        @if($card->email)<p><i class="fa fa-envelope"></i> {{ $card->email }}</p>@endif
                                    </div>
                                </div>
                                <hr>
                                @if($card->phones && count($card->phones))
                                <h5><i class="fa fa-phone"></i> Phone Numbers</h5>
                                <ul class="list-unstyled">
                                    @foreach($card->phones as $phone)
                                    <li><strong>{{ $phone['country_code'] }}</strong> {{ $phone['number'] }}</li>
                                    @endforeach
                                </ul>
                                @endif

                                @if($card->address_us || $card->address_eg)
                                <h5><i class="fa fa-map-marker"></i> Addresses</h5>
                                @if($card->address_us)
                                <p><img src="https://flagcdn.com/20x15/us.png" alt="US"> <strong>USA:</strong> {{ $card->address_us }}</p>
                                @endif
                                @if($card->address_eg)
                                <p><img src="https://flagcdn.com/20x15/eg.png" alt="EG"> <strong>Egypt:</strong> {{ $card->address_eg }}</p>
                                @endif
                                @endif

                                @if($card->websites && count($card->websites))
                                <h5><i class="fa fa-globe"></i> Websites</h5>
                                <ul class="list-unstyled">
                                    @foreach($card->websites as $website)
                                    <li><strong>{{ $website['title'] ?: 'Website' }}:</strong> <a href="{{ $website['url'] }}" target="_blank">{{ $website['url'] }}</a></li>
                                    @endforeach
                                </ul>
                                @endif

                                <hr>
                                <a href="{{ route('business-cards.edit', $card->id) }}" class="btn btn-warning"><i class="fa fa-pencil"></i> Edit</a>
                                <a href="{{ route('business-cards.index') }}" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Back</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection

@push('js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
var cardUrl = '{{ url("/card/" . $card->slug) }}';
var qr = new QRCode(document.getElementById("qrcode"), {
    text: cardUrl,
    width: 300,
    height: 300,
    colorDark: "#000000",
    colorLight: "#ffffff",
    correctLevel: QRCode.CorrectLevel.L
});

function downloadQR() {
    var canvas = document.querySelector('#qrcode canvas');
    if (canvas) {
        var link = document.createElement('a');
        link.download = '{{ str_replace(" ", "_", $card->name) }}_qr.png';
        link.href = canvas.toDataURL('image/png');
        link.click();
    }
}
</script>
@endpush
