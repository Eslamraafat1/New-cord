@php($say = fn (string $text) => \App\Support\SiteParts::email($text))
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>New De-Puzzle Lead</title>
</head>
<body style="margin:0;padding:0;background:#eef1f6;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,'Helvetica Neue',Arial,sans-serif;color:#1b2432;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#eef1f6;padding:32px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0"
                       style="max-width:600px;width:100%;background:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 10px 40px rgba(6,40,66,.08);">

                    {{-- Header --}}
                    <tr>
                        <td style="background:linear-gradient(135deg,#062842 0%,#0b3a5f 100%);padding:36px 32px 44px;text-align:center;color:#ffffff;">
                            <div style="display:inline-block;padding:6px 14px;background:rgba(209,111,43,.18);border:1px solid rgba(209,111,43,.55);border-radius:999px;color:#d16f2b;font-size:11px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;margin-bottom:16px;">
                                {{ $say('New Lead') }}
                            </div>
                            <h1 style="margin:0;font-size:24px;font-weight:700;letter-spacing:-.01em;">{{ $say('De-Puzzle Game Submission') }}</h1>
                            <p style="margin:8px 0 0;font-size:13px;color:rgba(255,255,255,.7);">{{ $say('A customer just completed the game') }}</p>
                        </td>
                    </tr>

                    {{-- Reward hero --}}
                    @if($reward)
                    <tr>
                        <td style="padding:0 32px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
                                   style="margin-top:-24px;background:linear-gradient(135deg,#d16f2b 0%,#d16f2b 100%);border-radius:14px;box-shadow:0 10px 28px rgba(209,111,43,.28);">
                                <tr>
                                    <td style="padding:22px 24px;text-align:center;color:#ffffff;">
                                        <div style="font-size:11px;letter-spacing:.12em;text-transform:uppercase;opacity:.85;margin-bottom:4px;">{{ $say('Discount granted') }}</div>
                                        <div style="font-size:48px;font-weight:800;line-height:1;letter-spacing:-.02em;">{{ $reward->discount_percentage }}%</div>
                                        @if($reward->bonus_type && $reward->bonus_type !== 'none')
                                            <div style="margin-top:10px;display:inline-block;padding:5px 12px;background:rgba(255,255,255,.18);border-radius:999px;font-size:12px;font-weight:600;">
                                                + {{ ucfirst(str_replace('_',' ',$reward->bonus_type)) }}
                                            </div>
                                        @endif
                                        @if(!empty($reward->bonus_payload['code']))
                                            <div style="margin-top:10px;font-size:12px;opacity:.85;">
                                                {{ $say('Coupon code:') }}
                                                <span style="display:inline-block;padding:3px 10px;margin-inline-start:4px;background:rgba(0,0,0,.22);border-radius:6px;font-family:'SF Mono','Courier New',monospace;font-weight:700;letter-spacing:.08em;">
                                                    {{ $reward->bonus_payload['code'] }}
                                                </span>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    @endif

                    {{-- Customer details --}}
                    <tr>
                        <td style="padding:32px;">
                            <div style="font-size:11px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:#8a97a9;margin-bottom:14px;">{{ $say('Customer') }}</div>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
                                   style="background:#f6f8fb;border-radius:12px;padding:6px 18px;">
                                <tr>
                                    <td style="padding:14px 0;border-bottom:1px solid #e3e8ef;">
                                        <div style="color:#8a97a9;font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.08em;margin-bottom:3px;">{{ $say('Full name') }}</div>
                                        <div style="color:#1b2432;font-size:16px;font-weight:600;">{{ $lead->full_name }}</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:14px 0;border-bottom:1px solid #e3e8ef;">
                                        <div style="color:#8a97a9;font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.08em;margin-bottom:3px;">{{ $say('Phone') }}</div>
                                        <div style="color:#1b2432;font-size:16px;font-weight:600;direction:ltr;">
                                            <a href="tel:{{ $lead->phone_number }}" style="color:#d16f2b;text-decoration:none;">{{ $lead->phone_number }}</a>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:14px 0;">
                                        <div style="color:#8a97a9;font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.08em;margin-bottom:3px;">{{ $say('Email') }}</div>
                                        <div style="color:#1b2432;font-size:16px;font-weight:600;">
                                            @if($lead->email)
                                                <a href="mailto:{{ $lead->email }}" style="color:#d16f2b;text-decoration:none;">{{ $lead->email }}</a>
                                            @else
                                                <span style="color:#8a97a9;font-weight:400;">{{ $say('— not provided') }}</span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            </table>

                            {{-- Game details --}}
                            <div style="font-size:11px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:#8a97a9;margin:28px 0 14px;">{{ $say('Game session') }}</div>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
                                   style="background:#f6f8fb;border-radius:12px;padding:6px 18px;">
                                @if($session?->campaign)
                                <tr>
                                    <td style="padding:12px 0;border-bottom:1px solid #e3e8ef;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                            <tr>
                                                <td style="color:#6a7689;font-size:13px;">{{ $say('Campaign') }}</td>
                                                <td style="color:#1b2432;font-size:14px;font-weight:600;text-align:right;">{{ $session->campaign->name_en ?? $session->campaign->name }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                @endif
                                @if($reward && $reward->bonus_description_en)
                                <tr>
                                    <td style="padding:12px 0;border-bottom:1px solid #e3e8ef;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                            <tr>
                                                <td style="color:#6a7689;font-size:13px;">{{ $say('Bonus') }}</td>
                                                <td style="color:#1b2432;font-size:14px;font-weight:600;text-align:right;">{{ $reward->bonus_description_en }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                @endif
                                <tr>
                                    <td style="padding:12px 0;border-bottom:1px solid #e3e8ef;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                            <tr>
                                                <td style="color:#6a7689;font-size:13px;">{{ $say('Attempts used') }}</td>
                                                <td style="color:#1b2432;font-size:14px;font-weight:600;text-align:right;">{{ $session?->attempts_used ?? '—' }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:12px 0;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                            <tr>
                                                <td style="color:#6a7689;font-size:13px;">{{ $say('Submitted') }}</td>
                                                <td style="color:#1b2432;font-size:14px;font-weight:600;text-align:right;">{{ $lead->created_at?->format('M j, Y · H:i') }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td style="padding:20px 32px 32px;text-align:center;border-top:1px solid #e3e8ef;background:#fafbfd;">
                            <div style="color:#8a97a9;font-size:12px;line-height:1.6;">
                                <strong style="color:#1b2432;">{{ $say('Cord Digital') }}</strong> &middot; {{ $say('De-Puzzle Game') }}<br>
                                {{ $say('Automated lead notification') }} &middot; {{ $say('Do not reply') }}
                            </div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
