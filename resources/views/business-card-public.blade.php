<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $card->name }} - Digital Business Card</title>
    <meta name="description" content="{{ $card->job_title ? $card->job_title . ' at ' : '' }}{{ $card->company ?? 'Cord Digital' }}">
    <meta property="og:title" content="{{ $card->name }}">
    <meta property="og:description" content="{{ $card->job_title ?? '' }} {{ $card->company ? '| ' . $card->company : '' }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: #040e18;
            height: 100vh;
            display: flex;
            padding: 0;
            overflow: hidden;
        }

        /* ===== LANDSCAPE CARD ===== */
        .bcard {
            width: 100%;
            height: 100vh;
            background: #0b1a2a;
            border-radius: 0;
            overflow: hidden;
            box-shadow: none;
            display: flex;
            flex-direction: row;
        }

        /* Left Panel */
        .bcard-left {
            width: 38%;
            background: linear-gradient(160deg, #062842 0%, #0a3d5c 60%, #0e5a80 100%);
            padding: 30px 24px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            position: relative;
            overflow: hidden;
            min-height: 100%;
        }
        .bcard-left::before {
            content: '';
            position: absolute;
            top: -60px;
            right: -60px;
            width: 180px;
            height: 180px;
            background: radial-gradient(circle, rgba(195,98,42,0.12) 0%, transparent 70%);
            border-radius: 50%;
        }
        .bcard-left::after {
            content: '';
            position: absolute;
            bottom: -40px;
            left: -40px;
            width: 140px;
            height: 140px;
            background: radial-gradient(circle, rgba(195,98,42,0.08) 0%, transparent 70%);
            border-radius: 50%;
        }

        .photo-ring {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            padding: 3px;
            background: linear-gradient(135deg, #C3622A, #e8944d, #C3622A);
            margin-bottom: 14px;
            box-shadow: 0 0 40px rgba(195,98,42,0.25);
            position: relative;
            z-index: 1;
        }
        .photo-ring img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #062842;
        }
        .photo-ring .initials {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: #062842;
            border: 3px solid #062842;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 44px;
            font-weight: 800;
            color: #C3622A;
        }

        .hero-name {
            font-size: 26px;
            font-weight: 800;
            color: #fff;
            margin-bottom: 6px;
            position: relative;
            z-index: 1;
        }
        .hero-title {
            font-size: 14px;
            color: #C3622A;
            font-weight: 600;
            margin-bottom: 4px;
            position: relative;
            z-index: 1;
        }
        .hero-company {
            font-size: 12px;
            color: rgba(255,255,255,0.4);
            font-weight: 400;
            letter-spacing: 2px;
            
            position: relative;
            z-index: 1;
        }

        .accent-line {
            width: 50px;
            height: 3px;
            background: linear-gradient(90deg, #C3622A, #e8944d);
            border-radius: 2px;
            margin: 14px auto;
            position: relative;
            z-index: 1;
        }

        /* Quick action icons on left panel */
        .left-actions {
            display: flex;
            gap: 12px;
            margin-top: 4px;
            position: relative;
            z-index: 1;
        }
        .left-action {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: #fff;
            font-size: 16px;
            border: 1.5px solid rgba(255,255,255,0.15);
            transition: all 0.3s;
        }
        .left-action:hover {
            transform: scale(1.1);
            border-color: rgba(255,255,255,0.4);
        }
        .left-action.call { background: rgba(37,211,102,0.15); color: #25D366; }
        .left-action.mail { background: rgba(195,98,42,0.15); color: #e8944d; }
        .left-action.web { background: rgba(59,130,246,0.15); color: #60a5fa; }

        /* Right Panel */
        .bcard-right {
            flex: 1;
            padding: 28px 36px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow-y: auto;
            height: 100vh;
        }

        .info-block {
            margin-bottom: 14px;
        }
        .info-block:last-of-type {
            margin-bottom: 0;
        }
        .block-label {
            font-size: 10px;
            font-weight: 700;
            color: #C3622A;
            text-transform: uppercase;
            letter-spacing: 2.5px;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .block-label i {
            font-size: 12px;
            opacity: 0.85;
        }

        .detail-row {
            display: flex;
            align-items: center;
            padding: 5px 0;
            text-decoration: none;
            color: #fff;
            transition: opacity 0.2s;
        }
        a.detail-row:hover { opacity: 0.75; }
        .detail-row + .detail-row {
            border-top: 1px solid rgba(255,255,255,0.04);
        }
        .detail-icon {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            flex-shrink: 0;
            font-size: 15px;
        }
        .detail-icon.ph { background: rgba(37,211,102,0.12); color: #25D366; }
        .detail-icon.em { background: rgba(195,98,42,0.12); color: #e8944d; }
        .detail-icon.ad { background: rgba(59,130,246,0.12); color: #60a5fa; }
        .detail-icon.wb { background: rgba(139,92,246,0.12); color: #a78bfa; }

        .detail-text { flex: 1; min-width: 0; }
        .detail-sub {
            font-size: 10px;
            color: rgba(255,255,255,0.35);
            margin-bottom: 1px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .detail-val {
            font-size: 14px;
            font-weight: 500;
            color: rgba(255,255,255,0.9);
            word-break: break-word;
        }
        .detail-arrow {
            color: rgba(255,255,255,0.15);
            font-size: 12px;
            margin-left: 8px;
        }

        /* Address with flag */
        .addr-row {
            display: flex;
            align-items: flex-start;
            padding: 6px 0;
            color: #fff;
        }
        .addr-row + .addr-row {
            border-top: 1px solid rgba(255,255,255,0.04);
        }
        .addr-flag {
            width: 32px;
            height: 22px;
            border-radius: 4px;
            object-fit: cover;
            box-shadow: 0 3px 10px rgba(0,0,0,0.3);
            border: 1.5px solid rgba(255,255,255,0.12);
            margin-right: 10px;
            flex-shrink: 0;
        }
        .addr-info { flex: 1; }
        a.addr-row {
            text-decoration: none;
            color: inherit;
            transition: opacity 0.2s;
        }
        a.addr-row:hover {
            opacity: 0.75;
        }
        .addr-country {
            font-size: 10px;
            font-weight: 600;
            color: rgba(255,255,255,0.4);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 3px;
        }
        .addr-text {
            font-size: 13px;
            color: rgba(255,255,255,0.8);
            line-height: 1.4;
        }

                .phone-flag-wrap {
            width: 28px;
            height: 20px;
            margin-right: 10px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .phone-flag {
            width: 24px;
            height: 16px;
            border-radius: 3px;
            object-fit: cover;
            box-shadow: 0 3px 8px rgba(0,0,0,0.3);
            border: 1.5px solid rgba(255,255,255,0.12);
        }
        /* Save button */
        .save-row {
            margin-top: 16px;
            padding-top: 14px;
            border-top: 1px solid rgba(255,255,255,0.06);
        }
        .save-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 11px 18px;
            background: linear-gradient(135deg, #C3622A, #e07a3a);
            color: #fff;
            border: none;
            border-radius: 14px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            font-family: 'Inter', sans-serif;
            box-shadow: 0 6px 24px rgba(195,98,42,0.3);
        }
        .save-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 32px rgba(195,98,42,0.4);
        }

        /* Footer */
        .bcard-footer {
            text-align: center;
            margin-top: 10px;
        }
        .footer-text {
            font-size: 10px;
            color: rgba(255,255,255,0.2);
            letter-spacing: 1px;
        }
        .footer-text a {
            color: #C3622A;
            text-decoration: none;
            font-weight: 600;
        }

        .hero-info {
            display: contents;
        }

        /* ===== MOBILE: compact vertical ===== */
        @media (max-width: 640px) {
            body { padding: 0; align-items: stretch; overflow: hidden; }
            .bcard {
                flex-direction: column;
                height: 100vh;
                border-radius: 0;
            }
            /* Header: photo + info side by side */
            .bcard-left {
                width: 100%;
                padding: 12px 16px 8px;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                text-align: center;
                gap: 3px;
                flex-shrink: 0;
                min-height: 0;
            }
            .bcard-left::before, .bcard-left::after { display: none; }
            .photo-ring {
                width: 68px;
                height: 68px;
                margin-bottom: 0;
                flex-shrink: 0;
                box-shadow: 0 0 20px rgba(195,98,42,0.2);
            }
            .photo-ring img { border-width: 2px; }
            .photo-ring .initials { font-size: 22px; border-width: 2px; }
            .photo-ring .initials { font-size: 26px; border-width: 2px; }

            .hero-info {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
            }
            .hero-name { font-size: 16px; margin-bottom: 1px; }
            .hero-title { font-size: 11px; margin-bottom: 1px; }
            .hero-company { font-size: 9px; letter-spacing: 1px; }
            .accent-line { display: none; }
            .left-actions {
                margin-top: 0;
                gap: 10px;
                flex-direction: row;
                justify-content: center;
            }
            .left-action {
                width: 30px;
                height: 30px;
                font-size: 12px;
            }
            /* Right panel */
            .bcard-right {
                padding: 10px 16px;
                flex: 1;
                min-height: 0;
                overflow-y: auto;
                justify-content: flex-start;
            }
            .info-block { margin-bottom: 16px; }
            .block-label {
                font-size: 9px;
                margin-bottom: 6px;
                letter-spacing: 2px;
            }
            .block-label i { font-size: 10px; }
            .detail-row { padding: 8px 0; }
            .detail-icon { width: 26px; height: 26px; margin-right: 8px; font-size: 12px; }
            .detail-val { font-size: 12px; }
            .detail-sub { font-size: 9px; }
            .phone-flag-wrap { width: 24px; height: 18px; margin-right: 8px; }
            .phone-flag { width: 22px; height: 15px; }
            .addr-row { padding: 8px 0; }
            .addr-flag { width: 28px; height: 19px; margin-right: 8px; }
            .addr-country { font-size: 9px; margin-bottom: 1px; }
            .addr-text { font-size: 11px; line-height: 1.25; }
            .save-row { margin-top: 6px; padding-top: 6px; }
            .save-btn {
                padding: 8px 14px;
                font-size: 13px;
                border-radius: 10px;
                gap: 6px;
            }
            .bcard-footer { margin-top: 4px; }
            .footer-text { font-size: 9px; }
        }
    </style>
</head>
<body>
@php
$codeToFlag = [
    '+1'=>'us','+20'=>'eg','+44'=>'gb','+49'=>'de','+33'=>'fr','+39'=>'it','+34'=>'es',
    '+966'=>'sa','+971'=>'ae','+974'=>'qa','+973'=>'bh','+968'=>'om','+965'=>'kw','+962'=>'jo',
    '+961'=>'lb','+964'=>'iq','+963'=>'sy','+967'=>'ye','+218'=>'ly','+216'=>'tn','+213'=>'dz',
    '+212'=>'ma','+249'=>'sd','+251'=>'et','+254'=>'ke','+234'=>'ng','+27'=>'za',
    '+91'=>'in','+92'=>'pk','+90'=>'tr','+86'=>'cn','+81'=>'jp','+82'=>'kr','+62'=>'id',
    '+60'=>'my','+63'=>'ph','+66'=>'th','+84'=>'vn','+7'=>'ru','+380'=>'ua','+48'=>'pl',
    '+31'=>'nl','+46'=>'se','+47'=>'no','+45'=>'dk','+358'=>'fi','+41'=>'ch','+43'=>'at',
    '+32'=>'be','+351'=>'pt','+30'=>'gr','+36'=>'hu','+420'=>'cz','+40'=>'ro',
    '+55'=>'br','+52'=>'mx','+54'=>'ar','+56'=>'cl','+57'=>'co','+58'=>'ve',
    '+61'=>'au','+64'=>'nz','+65'=>'sg','+852'=>'hk','+886'=>'tw','+353'=>'ie',
];
@endphp
    <div class="bcard">

        <!-- LEFT: Photo + Identity -->
        <div class="bcard-left">
            <div class="photo-ring">
                @if($card->photo)
                    <img src="{{ asset($card->photo) }}" alt="{{ $card->name }}">
                @else
                    <div class="initials">{{ strtoupper(substr($card->name, 0, 1)) }}</div>
                @endif
            </div>
            <div class="hero-info">
                <div class="hero-name">{{ $card->name }}</div>
                @if($card->job_title)
                    <div class="hero-title">{{ $card->job_title }}</div>
                @endif
                @if($card->company)
                    <div class="hero-company">{{ $card->company }}</div>
                @endif
                <div class="accent-line"></div>
            </div>
            <div class="left-actions">
                @if($card->phones && count($card->phones) > 0)
                    <a href="tel:{{ $card->phones[0]['country_code'] . $card->phones[0]['number'] }}" class="left-action call" title="Call"><i class="fas fa-phone"></i></a>
                @endif
                @if($card->email)
                    <a href="mailto:{{ $card->email }}" class="left-action mail" title="Email"><i class="fas fa-envelope"></i></a>
                @endif
                @if($card->websites && count($card->websites) > 0)
                    <a href="{{ $card->websites[0]['url'] }}" target="_blank" class="left-action web" title="Website"><i class="fas fa-globe"></i></a>
                @endif
            </div>
        </div>

        <!-- RIGHT: Contact Details -->
        <div class="bcard-right">

            @if($card->phones && count($card->phones) > 0)
            <div class="info-block">
                <div class="block-label"><i class="fas fa-phone"></i> Phone</div>
                @foreach($card->phones as $phone)
                @php $flagCode = $codeToFlag[$phone['country_code']] ?? null; @endphp
                <a href="tel:{{ $phone['country_code'] . $phone['number'] }}" class="detail-row">
                    <div class="phone-flag-wrap">
                        @if($flagCode)
                            <img src="https://flagcdn.com/w40/{{ $flagCode }}.png" srcset="https://flagcdn.com/w80/{{ $flagCode }}.png 2x" alt="" class="phone-flag">
                        @else
                            <div class="detail-icon ph"><i class="fas fa-phone"></i></div>
                        @endif
                    </div>
                    <div class="detail-text">
                        <div class="detail-val">{{ $phone['country_code'] }} {{ $phone['number'] }}</div>
                    </div>
                    <div class="detail-arrow"><i class="fas fa-chevron-right"></i></div>
                </a>
                @endforeach
            </div>
            @endif

            @if($card->email)
            <div class="info-block">
                <div class="block-label"><i class="fas fa-envelope"></i> Email</div>
                <a href="mailto:{{ $card->email }}" class="detail-row">
                    <div class="detail-icon em"><i class="fas fa-envelope"></i></div>
                    <div class="detail-text">
                        <div class="detail-val">{{ $card->email }}</div>
                    </div>
                    <div class="detail-arrow"><i class="fas fa-chevron-right"></i></div>
                </a>
            </div>
            @endif

            @if($card->address_us || $card->address_eg)
            <div class="info-block">
                <div class="block-label"><i class="fas fa-location-dot"></i> Addresses</div>
                @if($card->address_us)
                @if($card->address_us_link)
                <a href="{{ $card->address_us_link }}" target="_blank" class="addr-row addr-link">
                @else
                <div class="addr-row">
                @endif
                    <img src="https://flagcdn.com/w80/us.png" srcset="https://flagcdn.com/w160/us.png 2x" alt="US" class="addr-flag">
                    <div class="addr-info">
                        <div class="addr-country">United States</div>
                        <div class="addr-text">{{ $card->address_us }}</div>
                    </div>
                    @if($card->address_us_link)
                    <div class="detail-arrow"><i class="fas fa-arrow-up-right-from-square"></i></div>
                @endif
                @if($card->address_us_link)
                </a>
                @else
                </div>
                @endif
                @endif
                @if($card->address_eg)
                @if($card->address_eg_link)
                <a href="{{ $card->address_eg_link }}" target="_blank" class="addr-row addr-link">
                @else
                <div class="addr-row">
                @endif
                    <img src="https://flagcdn.com/w80/eg.png" srcset="https://flagcdn.com/w160/eg.png 2x" alt="Egypt" class="addr-flag">
                    <div class="addr-info">
                        <div class="addr-country">Egypt</div>
                        <div class="addr-text">{{ $card->address_eg }}</div>
                    </div>
                    @if($card->address_eg_link)
                    <div class="detail-arrow"><i class="fas fa-arrow-up-right-from-square"></i></div>
                @endif
                @if($card->address_eg_link)
                </a>
                @else
                </div>
                @endif
                @endif
            </div>
            @endif

            @if($card->websites && count($card->websites) > 0)
            <div class="info-block">
                <div class="block-label"><i class="fas fa-globe"></i> Websites</div>
                @foreach($card->websites as $website)
                <a href="{{ $website['url'] }}" target="_blank" class="detail-row">
                    <div class="detail-icon wb"><i class="fas fa-globe"></i></div>
                    <div class="detail-text">
                        <div class="detail-sub">{{ $website['title'] ?: 'Website' }}</div>
                        <div class="detail-val">{{ $website['url'] }}</div>
                    </div>
                    <div class="detail-arrow"><i class="fas fa-arrow-up-right-from-square"></i></div>
                </a>
                @endforeach
            </div>
            @endif

            <div class="save-row">
                <a href="{{ url('/card/' . $card->slug . '/save') }}" class="save-btn">
                    <i class="fas fa-user-plus"></i>
                    Save Contact
                </a>
            </div>

            <div class="bcard-footer">
                <div class="footer-text">Powered by <a href="https://corddigital.com" target="_blank">CORD DIGITAL</a></div>
            </div>
        </div>
    </div>
</body>
</html>
