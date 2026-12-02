<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Your book from JBSD International</title>
</head>
<body style="margin:0;padding:0;background:#edf4ff;font-family:Arial,Helvetica,sans-serif;color:#001233;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#edf4ff;padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:#ffffff;border-radius:16px;overflow:hidden;">
                    <tr>
                        <td style="background:#001233;padding:28px 32px;">
                            <p style="margin:0;font-size:20px;font-weight:bold;color:#ffffff;letter-spacing:-0.02em;">JBSD International</p>
                            <p style="margin:6px 0 0;font-size:11px;letter-spacing:0.18em;text-transform:uppercase;color:#3fb4ff;">Your book is attached</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px;">
                            <p style="margin:0 0 6px;font-size:12px;text-transform:uppercase;letter-spacing:0.14em;color:#55698c;">Thank you for your purchase</p>
                            <p style="margin:0 0 20px;font-size:22px;font-weight:bold;color:#002060;line-height:1.3;">{{ $order->book->title }}</p>

                            @if ($order->book->author)
                                <p style="margin:0 0 20px;font-size:13px;color:#55698c;">By {{ $order->book->author }}</p>
                            @endif

                            <p style="margin:0 0 16px;font-size:15px;line-height:1.7;color:#253746;">
                                Hi{{ $order->name ? ' '.$order->name : '' }},
                            </p>
                            <p style="margin:0 0 16px;font-size:15px;line-height:1.7;color:#253746;">
                                Your payment has been confirmed. Your copy of <strong>{{ $order->book->title }}</strong> is attached to this email as a PDF.
                            </p>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:24px 0;padding:16px;border-radius:12px;background:#f2f7ff;font-size:13px;line-height:1.8;">
                                <tr>
                                    <td style="color:#55698c;width:130px;padding:4px 0;">Order reference</td>
                                    <td style="font-weight:bold;font-family:monospace;padding:4px 0;">{{ $order->reference }}</td>
                                </tr>
                                <tr>
                                    <td style="color:#55698c;padding:4px 0;">Amount paid</td>
                                    <td style="font-weight:bold;padding:4px 0;">{{ $order->formatted_amount ?: $order->book->formatted_price ?: '—' }}</td>
                                </tr>
                                <tr>
                                    <td style="color:#55698c;padding:4px 0;">Approved</td>
                                    <td style="font-weight:bold;padding:4px 0;">{{ $order->approved_at?->format('j M Y, g:ia') }}</td>
                                </tr>
                            </table>

                            <p style="margin:0 0 16px;font-size:15px;line-height:1.7;color:#253746;">
                                If you have any trouble opening the attachment, simply reply to this email and we will help.
                            </p>

                            <p style="margin:24px 0 0;font-size:15px;line-height:1.7;color:#253746;">
                                Enjoy the read,<br>
                                <strong>JBSD International</strong>
                            </p>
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
