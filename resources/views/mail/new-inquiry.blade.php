<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>New website enquiry</title>
</head>
<body style="margin:0;padding:0;background:#edf4ff;font-family:Arial,Helvetica,sans-serif;color:#001233;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#edf4ff;padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:#ffffff;border-radius:16px;overflow:hidden;">
                    <tr>
                        <td style="background:#001233;padding:28px 32px;">
                            <p style="margin:0;font-size:20px;font-weight:bold;color:#ffffff;letter-spacing:-0.02em;">JBSD International</p>
                            <p style="margin:6px 0 0;font-size:11px;letter-spacing:0.18em;text-transform:uppercase;color:#3fb4ff;">New website enquiry</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px;">
                            <p style="margin:0 0 6px;font-size:12px;text-transform:uppercase;letter-spacing:0.14em;color:#55698c;">Service needed</p>
                            <p style="margin:0 0 24px;font-size:20px;font-weight:bold;color:#002060;">{{ $inquiry->service }}</p>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:14px;line-height:1.6;">
                                <tr>
                                    <td style="padding:8px 0;color:#55698c;width:90px;">Name</td>
                                    <td style="padding:8px 0;font-weight:bold;">{{ $inquiry->name }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 0;color:#55698c;">Phone</td>
                                    <td style="padding:8px 0;"><a href="tel:{{ $inquiry->phone }}" style="color:#0b6fe8;text-decoration:none;">{{ $inquiry->phone }}</a></td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 0;color:#55698c;">Email</td>
                                    <td style="padding:8px 0;">
                                        @if ($inquiry->email)
                                            <a href="mailto:{{ $inquiry->email }}" style="color:#0b6fe8;text-decoration:none;">{{ $inquiry->email }}</a>
                                        @else
                                            <span style="color:#55698c;">Not provided</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>

                            <div style="margin:24px 0;border-top:1px solid #e2edf5;"></div>

                            <p style="margin:0 0 8px;font-size:12px;text-transform:uppercase;letter-spacing:0.14em;color:#55698c;">Project details</p>
                            <p style="margin:0;font-size:15px;line-height:1.7;color:#253746;">{!! nl2br(e($inquiry->message)) !!}</p>

                            <div style="margin:28px 0 0;padding:16px;border-radius:12px;background:#f2f7ff;font-size:12px;line-height:1.6;color:#55698c;">
                                Received {{ $inquiry->created_at->format('j M Y, g:ia') }} via the JBSD website contact form.
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="background:#f2f7ff;padding:20px 32px;font-size:11px;line-height:1.6;color:#55698c;">
                            JBSD International Engineering Services · CAC BN 2527854<br>
                            Lagos: 12 Oriade Street, Ajao Estate · Abuja: No. 25 Waziri Ibrahim Crescent, Kudu-District · Ibadan: EFCC Complex, New Garage, Akala Expressway
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
