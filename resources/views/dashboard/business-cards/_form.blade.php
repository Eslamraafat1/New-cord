<div class="form-body">
    <h4 class="form-section"><i class="fa fa-user"></i> Personal Info</h4>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="name">Name *</label>
                <input type="text" name="name" id="name" value="{{ old('name', $card->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" required>
                @error('name') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="job_title">Job Title</label>
                <input type="text" name="job_title" id="job_title" value="{{ old('job_title', $card->job_title ?? '') }}" class="form-control">
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="company">Company</label>
                <input type="text" name="company" id="company" value="{{ old('company', $card->company ?? '') }}" class="form-control">
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email', $card->email ?? '') }}" class="form-control">
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="photo">Profile Photo</label>
                <input type="file" name="photo" id="photo" class="form-control" accept="image/*">
                @if(isset($card) && $card->photo)
                    <img src="{{ asset($card->photo) }}" alt="" width="80" class="mt-1" style="border-radius:8px;">
                @endif
            </div>
        </div>
    </div>

    <h4 class="form-section"><i class="fa fa-map-marker"></i> Addresses</h4>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="address_us"><img src="https://flagcdn.com/20x15/us.png" alt="US"> USA Address</label>
                <textarea name="address_us" id="address_us" class="form-control" rows="3">{{ old('address_us', $card->address_us ?? '') }}</textarea>
                <input type="url" name="address_us_link" class="form-control mt-1" placeholder="Google Maps link (optional)" value="{{ old('address_us_link', $card->address_us_link ?? '') }}">
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="address_eg"><img src="https://flagcdn.com/20x15/eg.png" alt="EG"> Egypt Address</label>
                <textarea name="address_eg" id="address_eg" class="form-control" rows="3">{{ old('address_eg', $card->address_eg ?? '') }}</textarea>
                <input type="url" name="address_eg_link" class="form-control mt-1" placeholder="Google Maps link (optional)" value="{{ old('address_eg_link', $card->address_eg_link ?? '') }}">
            </div>
        </div>
    </div>

    <h4 class="form-section"><i class="fa fa-phone"></i> Phone Numbers</h4>
    <div id="phones-container">
        @php $phones = old('phone_number', isset($card) && $card->phones ? array_column($card->phones, 'number') : ['']); @endphp
        @php $countries = old('phone_country', isset($card) && $card->phones ? array_column($card->phones, 'country_code') : ['']); @endphp
        @foreach($phones as $i => $phone)
        <div class="row phone-row mb-1">
            <div class="col-md-3">
                <select name="phone_country[]" class="form-control">
                    <option value="+1" {{ ($countries[$i] ?? '') == '+1' ? 'selected' : '' }}>+1 (US)</option>
                    <option value="+20" {{ ($countries[$i] ?? '') == '+20' ? 'selected' : '' }}>+20 (Egypt)</option>
                    <option value="+44" {{ ($countries[$i] ?? '') == '+44' ? 'selected' : '' }}>+44 (UK)</option>
                    <option value="+49" {{ ($countries[$i] ?? '') == '+49' ? 'selected' : '' }}>+49 (Germany)</option>
                    <option value="+33" {{ ($countries[$i] ?? '') == '+33' ? 'selected' : '' }}>+33 (France)</option>
                    <option value="+966" {{ ($countries[$i] ?? '') == '+966' ? 'selected' : '' }}>+966 (Saudi)</option>
                    <option value="+971" {{ ($countries[$i] ?? '') == '+971' ? 'selected' : '' }}>+971 (UAE)</option>
                    <option value="+974" {{ ($countries[$i] ?? '') == '+974' ? 'selected' : '' }}>+974 (Qatar)</option>
                    <option value="+965" {{ ($countries[$i] ?? '') == '+965' ? 'selected' : '' }}>+965 (Kuwait)</option>
                    <option value="+973" {{ ($countries[$i] ?? '') == '+973' ? 'selected' : '' }}>+973 (Bahrain)</option>
                    <option value="+968" {{ ($countries[$i] ?? '') == '+968' ? 'selected' : '' }}>+968 (Oman)</option>
                    <option value="+962" {{ ($countries[$i] ?? '') == '+962' ? 'selected' : '' }}>+962 (Jordan)</option>
                    <option value="+91" {{ ($countries[$i] ?? '') == '+91' ? 'selected' : '' }}>+91 (India)</option>
                    <option value="+86" {{ ($countries[$i] ?? '') == '+86' ? 'selected' : '' }}>+86 (China)</option>
                    <option value="+81" {{ ($countries[$i] ?? '') == '+81' ? 'selected' : '' }}>+81 (Japan)</option>
                </select>
            </div>
            <div class="col-md-7">
                <input type="text" name="phone_number[]" value="{{ $phone }}" class="form-control" placeholder="Phone number">
            </div>
            <div class="col-md-2">
                @if($i > 0)
                    <button type="button" class="btn btn-danger btn-sm remove-phone"><i class="fa fa-times"></i></button>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    <button type="button" class="btn btn-sm btn-success mb-2" id="add-phone"><i class="fa fa-plus"></i> Add Phone</button>

    <h4 class="form-section"><i class="fa fa-globe"></i> Websites</h4>
    <div id="websites-container">
        @php $urls = old('website_url', isset($card) && $card->websites ? array_column($card->websites, 'url') : ['']); @endphp
        @php $titles = old('website_title', isset($card) && $card->websites ? array_column($card->websites, 'title') : ['']); @endphp
        @foreach($urls as $i => $url)
        <div class="row website-row mb-1">
            <div class="col-md-4">
                <input type="text" name="website_title[]" value="{{ $titles[$i] ?? '' }}" class="form-control" placeholder="Title (e.g. Portfolio)">
            </div>
            <div class="col-md-6">
                <input type="url" name="website_url[]" value="{{ $url }}" class="form-control" placeholder="https://example.com">
            </div>
            <div class="col-md-2">
                @if($i > 0)
                    <button type="button" class="btn btn-danger btn-sm remove-website"><i class="fa fa-times"></i></button>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    <button type="button" class="btn btn-sm btn-success mb-2" id="add-website"><i class="fa fa-plus"></i> Add Website</button>
</div>

@push('js')
<script>
document.getElementById('add-phone').addEventListener('click', function() {
    var container = document.getElementById('phones-container');
    var row = container.querySelector('.phone-row').cloneNode(true);
    row.querySelector('input[name="phone_number[]"]').value = '';
    if (!row.querySelector('.remove-phone')) {
        var col = row.querySelector('.col-md-2');
        col.innerHTML = '<button type="button" class="btn btn-danger btn-sm remove-phone"><i class="fa fa-times"></i></button>';
    }
    container.appendChild(row);
    bindRemoveButtons();
});

document.getElementById('add-website').addEventListener('click', function() {
    var container = document.getElementById('websites-container');
    var row = container.querySelector('.website-row').cloneNode(true);
    row.querySelectorAll('input').forEach(function(input) { input.value = ''; });
    if (!row.querySelector('.remove-website')) {
        var col = row.querySelector('.col-md-2');
        col.innerHTML = '<button type="button" class="btn btn-danger btn-sm remove-website"><i class="fa fa-times"></i></button>';
    }
    container.appendChild(row);
    bindRemoveButtons();
});

function bindRemoveButtons() {
    document.querySelectorAll('.remove-phone').forEach(function(btn) {
        btn.onclick = function() { this.closest('.phone-row').remove(); };
    });
    document.querySelectorAll('.remove-website').forEach(function(btn) {
        btn.onclick = function() { this.closest('.website-row').remove(); };
    });
}
bindRemoveButtons();
</script>
@endpush
