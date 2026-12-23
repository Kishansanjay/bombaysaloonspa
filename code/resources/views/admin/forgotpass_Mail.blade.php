<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Recovery</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f4f6; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #333333;">

<table width="100%" border="0" cellspacing="0" cellpadding="0" bgcolor="#f4f4f6" style="background-color: #f4f4f6; width: 100%; border-collapse: collapse;">
    <tr>
        <td align="center" style="padding: 28px 12px;">
            <table width="600" border="0" cellspacing="0" cellpadding="0" bgcolor="#ffffff" style="width: 600px; max-width: 100%; background-color: #ffffff; border: 1px solid #e5e5e5; border-radius: 4px; border-collapse: collapse;">
                <tr>
                    <td style="background-color: #85050b; height: 6px; font-size: 1px; line-height: 6px;">&nbsp;</td>
                </tr>
                <tr>
                    <td style="padding: 24px 32px 16px; border-bottom: 1px solid #eeeeee;">
                        <h2 style="margin: 0; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 20px; font-weight: 700; color: #212121;">
                            Merchant Square
                        </h2>
                    </td>
                </tr>
                <tr>
                    <td style="padding: 24px 32px;">
                        <p style="margin: 0 0 16px; font-size: 15px; line-height: 24px; color: #212121;">
                            <strong>Click the button or link below to reset your password:</strong>
                        </p>

                        @if(isset($token))
                        <table border="0" cellspacing="0" cellpadding="0" style="margin: 0 0 16px; border-collapse: collapse;">
                            <tr>
                                <td align="center" bgcolor="#85050b" style="border-radius: 4px;">
                                    <a href="{{ route('reset_password', $token) }}" target="_blank" style="display: inline-block; padding: 11px 24px; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 14px; font-weight: 600; color: #ffffff; text-decoration: none;">
                                        Reset Password
                                    </a>
                                </td>
                            </tr>
                        </table>
                        <p style="margin: 0 0 16px; font-size: 13px; line-height: 20px; color: #616161; word-break: break-all;">
                            Or copy this link into your browser:<br>
                            <a href="{{ route('reset_password', $token) }}" style="color: #85050b; text-decoration: underline;">{{ route('reset_password', $token) }}</a>
                        </p>
                        @endif

                        <p style="margin: 0 0 22px; padding: 10px 14px; background-color: #fff8e6; border-left: 3px solid #f0ad4e; font-size: 14px; line-height: 20px; color: #555555;">
                            <strong>Note: This link will expire in 24 hours.</strong>
                        </p>

                        <hr style="border: 0; border-top: 1px solid #eeeeee; margin: 0 0 20px;">

                        <p style="margin: 0 0 12px; font-size: 14px; line-height: 22px; color: #555555;">
                            Xira-Tms is a Transport Management System mainly designed to perform aspects of transportation transactions while providing efficiency in maintaining records.
                        </p>

                        <p style="margin: 0 0 8px; font-size: 14px; line-height: 22px; color: #212121;">
                            <u>The key features of the software include:</u>
                        </p>

                        <ul style="margin: 0 0 18px; padding-left: 20px; font-size: 14px; line-height: 24px; color: #333333;">
                            <li><strong>Hassle free compliance.</strong></li>
                            <li><strong>Streamlined operations.</strong></li>
                            <li><strong>Cash flow transactions.</strong></li>
                            <li><strong>Real time monitoring.</strong></li>
                            <li><strong>Documents and reports management.</strong></li>
                        </ul>

                        <p style="margin: 0; font-size: 14px; line-height: 22px; color: #555555;">
                            For any queries regarding the software, feel free to contact us on <strong>+91-99671 18022</strong>.
                        </p>
                    </td>
                </tr>
            </table>

            <table width="600" border="0" cellspacing="0" cellpadding="0" style="width: 600px; max-width: 100%; margin-top: 14px; border-collapse: collapse;">
                <tr>
                    <td align="center" style="padding: 8px 12px; font-size: 11px; line-height: 18px; color: #8c8c8c;">
                        &copy; {{ date('Y') }} Merchant Square. All rights reserved.
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>

</body>
</html>
