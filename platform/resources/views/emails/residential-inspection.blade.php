<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
</head>
<body style="margin:0;padding:0;background-color:#ffffff">
<div style="display:none;font-size:1px;line-height:1px;max-height:0;max-width:0;opacity:0;overflow:hidden;mso-hide:all">{{ $preheader }}</div>
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" bgcolor="#ffffff">
    <tr>
        <td align="center" style="padding:20px 0">
            <!--[if mso]><table role="presentation" width="580" align="center"><tr><td><![endif]-->
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width:580px">
                <tr>
                    <td style="border-top:4px solid #113958;padding:22px 20px 18px;color:#113958;font:bold 15px/21px Arial,sans-serif;letter-spacing:1.3px">CORE FOUR ROOFING</td>
                </tr>
                <tr>
                    <td align="left" style="padding:8px 20px 24px;font:17px/26px Arial,Helvetica,sans-serif;color:#202930">
                        <p style="margin:0 0 17px">Hi {{ $firstName }},</p>
                        {!! $bodyHtml !!}
                        @if($ctaUrl)
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0">
                                <tr>
                                    <td bgcolor="#113958" style="border-radius:5px;mso-padding-alt:15px 18px">
                                        <a href="{{ $ctaUrl }}" style="display:inline-block;padding:15px 18px;color:#ffffff;text-decoration:none;font:bold 16px/21px Arial,sans-serif;text-align:center">{{ $ctaLabel }}</a>
                                    </td>
                                </tr>
                            </table>
                        @endif
                        <p style="margin:20px 0 0">{{ $repName }}<br>Core Four Roofing</p>
                    </td>
                </tr>
                <tr>
                    <td align="left" style="padding:16px 20px;border-top:1px solid #dce2e7;font:12px/19px Arial,sans-serif;color:#586673">
                        Core Four Roofing<br>
                        22955 State Highway 249, Suite 26, Tomball, TX 77375<br>
                        <a href="{{ $unsubscribeUrl }}" style="color:#495c6b;text-decoration:underline">Unsubscribe</a>
                    </td>
                </tr>
            </table>
            <!--[if mso]></td></tr></table><![endif]-->
        </td>
    </tr>
</table>
</body>
</html>
