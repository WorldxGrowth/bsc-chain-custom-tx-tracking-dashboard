<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Transaction Alert</title>
</head>
<body style="margin:0;padding:0;background:#f3f4f6;font-family:Arial,Helvetica,sans-serif;">

<div style="max-width:600px;margin:30px auto;background:#ffffff;border-radius:10px;overflow:hidden;box-shadow:0 8px 20px rgba(0,0,0,0.08)">

    {{-- HEADER --}}
    <div style="
        padding:18px;
        text-align:center;
        background:{{ $data['direction']=='RECEIVED' ? '#16a34a' : '#dc2626' }};
        color:#ffffff;
    ">
        <h2 style="margin:0;font-size:22px;letter-spacing:1px;">
            {{ $data['direction']=='RECEIVED' ? 'TRANSACTION RECEIVED' : 'TRANSACTION SENT' }}
        </h2>
    </div>

    {{-- BODY --}}
    <div style="padding:22px;color:#111827;">

        {{-- TOKEN + AMOUNT --}}
        <div style="text-align:center;margin-bottom:20px;">
            <div style="font-size:14px;color:#6b7280;">{{ strtoupper($data['chain']) }} • {{ $data['token'] }}</div>
            <div style="
                font-size:32px;
                font-weight:bold;
                margin-top:6px;
                color:{{ $data['direction']=='RECEIVED' ? '#16a34a' : '#dc2626' }};
            ">
                {{ $data['amount'] }}
            </div>
        </div>

        {{-- DETAILS TABLE --}}
        <table width="100%" cellpadding="8" cellspacing="0" style="font-size:14px;">
            <tr>
                <td width="90"><b>From</b></td>
                <td style="word-break:break-all;line-height:1.5;">
                    {{ $data['from_address'] }}
                </td>
            </tr>
            <tr>
                <td><b>To</b></td>
                <td style="word-break:break-all;line-height:1.5;">
                    {{ $data['to_address'] }}
                </td>
            </tr>
            <tr>
                <td><b>Time</b></td>
                <td>{{ $data['time'] }}</td>
            </tr>
        </table>

        {{-- EXPLORER BUTTON --}}
        <div style="text-align:center;margin:25px 0;">
            <a href="{{ $data['tx_url'] }}" target="_blank"
               style="
                   display:inline-block;
                   padding:12px 22px;
                   background:#2563eb;
                   color:#ffffff;
                   text-decoration:none;
                   border-radius:6px;
                   font-size:14px;
                   font-weight:bold;
               ">
                🔗 View on Explorer
            </a>
        </div>

        <hr style="border:none;border-top:1px solid #e5e7eb;margin:20px 0;">

        <p style="font-size:12px;color:#6b7280;text-align:center;">
            Auto-generated alert • Address Tracker
        </p>
    </div>
</div>

</body>
</html>