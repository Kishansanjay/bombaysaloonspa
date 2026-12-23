<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bombay Salon &amp; Spa</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            mso-line-height-rule: exactly;
            min-width: 100%;
            background-color: #f4f4f6;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
        }
        table {
            border-collapse: collapse;
            border-spacing: 0;
        }
        td {
            padding: 0;
            vertical-align: top;
        }
        img {
            border: 0;
            -ms-interpolation-mode: bicubic;
        }
        a {
            color: #85050b;
        }
        @media only screen and (max-width: 620px) {
            table.center {
                width: 100% !important;
            }
            td.padded {
                padding: 20px 18px !important;
            }
        }
    </style>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f4f6;">

<table width="100%" border="0" cellspacing="0" cellpadding="0" bgcolor="#f4f4f6" style="background-color: #f4f4f6; width: 100%;">
    <tr>
        <td align="center" style="padding: 24px 12px;">
            <table class="center" width="602" border="0" cellspacing="0" cellpadding="0" style="margin: 0 auto; width: 602px; max-width: 602px;">
                <tr>
                    <td align="center" style="padding: 8px 0 18px;">
                        <img src="http://bombaysalonspa.com/website/images/logo.png" alt="Bombay Salon &amp; Spa" style="display: block; max-width: 180px; height: auto; border: 0;" loading="lazy" />
                    </td>
                </tr>
            </table>

            <table class="top-panel center" width="602" border="0" cellspacing="0" cellpadding="0" style="margin: 0 auto; width: 602px; max-width: 602px;">
                <tbody>
                <tr>
                    <td class="title" width="301" align="left" style="padding: 8px 4px; color: #616161; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 12px; line-height: 16px;">
                        <strong>Bombay Salon &amp; Spa</strong>
                    </td>
                    <td class="subject" width="301" align="right" style="padding: 8px 4px; color: #616161; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 12px; line-height: 16px;">
                        <a href="http://bombaysalonspa.com/" target="_blank" style="color: #85050b; font-weight: 700; text-decoration: none;">www.bombaysalonspa.com</a>
                    </td>
                </tr>
                </tbody>
            </table>

            <?php
                $t_type = "";
                if($type=="Cancel"){
                    $t_type = "Your Appointment Is Cancelled Due To Below Reason";
                }else if($type=="Confirm"){
                    $t_type = "Your Appointment is Successfully Confirmed";
                }else if($type=="Change"){
                    $t_type = "Your Appointment has been Changed Due To Below Reason";
                }
            ?>

            <table class="main center" width="602" border="0" cellspacing="0" cellpadding="0" bgcolor="#ffffff" style="margin: 0 auto; width: 602px; max-width: 602px; background-color: #ffffff; border: 1px solid #e5e5e5; border-radius: 4px;">
                <tbody>
                <tr>
                    <td style="background-color: #85050b; height: 6px; font-size: 1px; line-height: 6px;">&nbsp;</td>
                </tr>
                <tr>
                    <td class="padded" style="padding: 28px 32px;">
                        <h1 style="margin: 0 0 18px; color: #212121; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-weight: 600; font-size: 21px; line-height: 28px;">
                            Bombay Salon &amp; Spa
                        </h1>

                        <p style="margin: 0 0 14px; color: #333333; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 15px; line-height: 24px;">
                            Hi <b><?php echo $name;?></b>, welcome to Bombay Salon &amp; Spa!
                        </p>

                        <p style="margin: 0 0 14px; color: #333333; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 15px; line-height: 24px;">
                            <?php echo $t_type; ?>
                        </p>

                        <?php if($type=="Confirm"){ ?>
                        <p style="margin: 0 0 14px; padding: 10px 14px; background-color: #fdf6f6; border-left: 3px solid #85050b; color: #212121; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 15px; line-height: 22px;">
                            Your Appointment Time is <b><?php echo $restime;?></b>
                        </p>
                        <?php } ?>

                        <p style="margin: 0 0 18px; color: #333333; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 15px; line-height: 24px;">
                            <?php
                                if($type=="Change"){
                                    echo $c_reason;
                                }else{
                                    echo $msg;
                                }
                            ?>
                        </p>

                        <p style="margin: 0 0 8px; color: #212121; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 14px; line-height: 20px;">
                            <b>Please Visit Below Link To Change Appointment:</b>
                        </p>
                        <?php $id = $id; ?>
                        <p style="margin: 0; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 14px; line-height: 22px; word-break: break-all;">
                            <a href="http://bombaysalonspa.test/reservation/edit/{{$id}}" style="color: #85050b; text-decoration: underline;">http://bombaysalonspa.test/reservation/edit/{{$id}}</a>
                        </p>
                    </td>
                </tr>
                </tbody>
            </table>

            <table class="footer center" width="602" border="0" cellspacing="0" cellpadding="0" style="margin: 16px auto 0; width: 602px; max-width: 602px;">
                <tbody>
                <tr>
                    <td class="signature" style="padding: 12px 4px; color: #616161; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 12px; line-height: 19px; text-align: left;">
                        <p style="margin: 0 0 6px; color: #616161;">
                            With best regards,<br>
                            <strong>Bombay Salon &amp; Spa</strong>
                        </p>
                        <p style="margin: 0 0 6px; color: #616161;">
                            Support: <a href="mailto:info@bombaysalonspa.com" target="_blank" style="color: #85050b; font-weight: 700; text-decoration: none;">info@bombaysalonspa.com</a>
                        </p>
                        <p style="margin: 0; color: #8c8c8c; font-size: 11px;">
                            &copy; {{ date('Y') }} Bombay Salon &amp; Spa. All rights reserved.
                        </p>
                    </td>
                </tr>
                </tbody>
            </table>
        </td>
    </tr>
</table>

</body>
</html>
