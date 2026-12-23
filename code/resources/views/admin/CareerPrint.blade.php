<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Career Application</title>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            padding: 24px;
            font-family: 'Open Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            font-size: 13px;
            line-height: 1.5;
            color: #212529;
            background-color: #f4f5f7;
        }
        .no-print {
            max-width: 820px;
            margin: 0 auto 14px;
            text-align: right;
        }
        .btn-print {
            display: inline-block;
            padding: 8px 18px;
            font-size: 13px;
            font-weight: 600;
            color: #ffffff;
            background-color: #85050b;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .sheet {
            max-width: 820px;
            margin: 0 auto;
            padding: 28px 32px;
            background-color: #ffffff;
            border: 1px solid #dee2e6;
        }
        .doc-header {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 2px solid #85050b;
            margin-bottom: 18px;
        }
        .doc-header td {
            padding: 0 0 14px 0;
            vertical-align: top;
        }
        .doc-title {
            margin: 0 0 4px 0;
            font-size: 20px;
            font-weight: 700;
            color: #85050b;
            letter-spacing: 0.3px;
        }
        .doc-subtitle {
            margin: 0;
            font-size: 12px;
            color: #6c757d;
        }
        .applicant-address {
            text-align: right;
            font-size: 13px;
            line-height: 1.5;
        }
        .MainCareer {
            width: 100%;
            border-collapse: collapse;
        }
        .MainCareer > tbody > tr > td {
            padding: 7px 10px;
            border: 1px solid #dee2e6;
            vertical-align: top;
        }
        .MainCareer > tbody > tr {
            page-break-inside: avoid;
        }
        .label-cell {
            width: 36%;
            font-weight: 600;
            background-color: #f8f9fa;
            color: #343a40;
        }
        .value-cell {
            width: 64%;
            color: #212529;
        }
        .sub-table {
            width: 100%;
            border-collapse: collapse;
        }
        .sub-table td {
            padding: 4px 6px;
            border-bottom: 1px solid #edf0f2;
            vertical-align: top;
        }
        .sub-table tr:last-child td {
            border-bottom: none;
        }
        .sub-label {
            width: 45%;
            font-weight: 600;
            color: #495057;
        }
        .sub-value {
            width: 55%;
        }
        .signature-img {
            max-width: 160px;
            height: 65px;
            object-fit: contain;
            display: block;
        }
        @page {
            size: auto;
            margin: 12mm 14mm;
        }
        @media print {
            body {
                padding: 0;
                background-color: #ffffff;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .no-print {
                display: none !important;
            }
            .sheet {
                max-width: 100%;
                border: none;
                padding: 0;
            }
        }
    </style>
</head>
<body>

<div class="no-print">
    <button type="button" class="btn-print" onclick="window.print();">Print Application</button>
</div>

<div class="sheet">
    <table class="doc-header">
        <tr>
            <td width="60%">
                <h1 class="doc-title">Bombay Salon &amp; Spa</h1>
                <p class="doc-subtitle">Career Application Summary</p>
            </td>
            <td width="40%" class="applicant-address">
                <strong><?php if(isset($data['fname'])){echo $data['fname']." ".$data['lname'];}?></strong><br>
                <?php echo $data['address'];?><br>
                <?php echo $data['city'].", ".$data['state'];?><br>
                <?php echo $data['zipcode'];?>
            </td>
        </tr>
    </table>

    <table class="MainCareer">
        <tbody>
            <tr>
                <td class="label-cell">Applied Position :</td>
                <td class="value-cell"><?php echo $data['position'];?></td>
            </tr>
            <tr>
                <td class="label-cell">Applied Date :</td>
                <td class="value-cell"><?php echo date('m / d / Y',strtotime($data['currentdate']));?></td>
            </tr>
            <tr>
                <td class="label-cell">Reason To Choose Salon :</td>
                <td class="value-cell"><?php echo $data['whychoose'];?></td>
            </tr>
            <tr>
                <td class="label-cell">Asset To :</td>
                <td class="value-cell"><?php echo $data['feelasset'];?></td>
            </tr>
            <tr>
                <td class="label-cell">Contact Information :</td>
                <td class="value-cell">
                    <?php echo $data['homephone'];?> - <?php echo $data['otherphone'];?><br>
                    <?php echo $data['contactinfo'];?>
                </td>
            </tr>
            <?php if($data['barber'] != ""){ ?>
            <tr>
                <td class="label-cell">Licensed Cosmetologist / Barber :</td>
                <td class="value-cell"><?php echo $data['barber'];?><br><?php echo $data['barber2'];?> <?php echo "- ".$data['barberstate'];?></td>
            </tr>
            <?php } ?>
            <?php if($data['advancetraining'] != ""){ ?>
            <tr>
                <td class="label-cell">Advance Training :</td>
                <td class="value-cell"><?php echo $data['advancetraining'];?><br><?php echo $data['listadvancetrain']; ?></td>
            </tr>
            <?php } ?>
            <tr>
                <td class="label-cell">Leadership :</td>
                <td class="value-cell"><?php echo $data['leaderposition'];?></td>
            </tr>
            <tr>
                <td class="label-cell">Goals :</td>
                <td class="value-cell"><?php echo $data['goal'];?></td>
            </tr>
            <tr>
                <td class="label-cell">Scheduled Problems And Reasons :</td>
                <td class="value-cell">
                    <table class="sub-table">
                        <tr>
                            <td class="sub-label">Working weekends :</td>
                            <td class="sub-value"><?php echo $data['weekend'];?> <?php if($data['weekendwhy']!= ""){echo " - ".$data['weekendwhy'];}?></td>
                        </tr>
                        <tr>
                            <td class="sub-label">Working evenings :</td>
                            <td class="sub-value"><?php echo $data['evening'];?> <?php if($data['eveningwhy']!= ""){echo " - ".$data['eveningwhy'];}?></td>
                        </tr>
                        <tr>
                            <td class="sub-label">Show up to work on time? :</td>
                            <td class="sub-value"><?php echo $data['workontime'];?> <?php if($data['workontimewhy']!= ""){echo " - ".$data['workontimewhy'];}?></td>
                        </tr>
                        <tr>
                            <td class="sub-label">Training classes outside of working hours? :</td>
                            <td class="sub-value"><?php echo $data['classesoutside'];?> <?php if($data['classesoutsidewhy']!= ""){echo " - ".$data['classesoutsidewhy'];}?></td>
                        </tr>
                        <tr>
                            <td class="sub-label">Providing own model for classes? :</td>
                            <td class="sub-value"><?php echo $data['ownmodel'];?> <?php if($data['ownmodelwhy']!= ""){echo " - ".$data['ownmodelwhy'];}?></td>
                        </tr>
                        <tr>
                            <td class="sub-label">Standing on feet? :</td>
                            <td class="sub-value"><?php echo $data['Standing'];?> <?php if($data['Standingwhy']!= ""){echo " - ".$data['Standingwhy'];}?></td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr>
                <td class="label-cell">If Licensed, Not feel qualified to perform :</td>
                <td class="value-cell"><?php echo $data['qualifiedperform'];?></td>
            </tr>
            <tr>
                <td class="label-cell">Strongest Point :</td>
                <td class="value-cell"><?php echo $data['strongestpoint'];?></td>
            </tr>
            <tr>
                <td class="label-cell">Weakest Point :</td>
                <td class="value-cell"><?php echo $data['weakestpoint'];?></td>
            </tr>
            <tr>
                <td class="label-cell">Transportation Method :</td>
                <td class="value-cell"><?php echo $data['transportation'];?></td>
            </tr>
            <tr>
                <td class="label-cell">Education :</td>
                <td class="value-cell"><?php echo $data['Education'];?></td>
            </tr>
            <tr>
                <td class="label-cell">High School :</td>
                <td class="value-cell"><?php echo $data['highschool']." - ".$data['highschoolyear'];?></td>
            </tr>
            <tr>
                <td class="label-cell">Graduate :</td>
                <td class="value-cell"><?php echo $data['Graduate']." - ".$data['Graduateyear'];?></td>
            </tr>
            <tr>
                <td class="label-cell">Complete Graduate :</td>
                <td class="value-cell"><?php echo $data['passgraduate']." - ".$data['passgraduatemyear'].$data['passgraduateifnot'];?></td>
            </tr>
            <tr>
                <td class="label-cell">College/trade/other :</td>
                <td class="value-cell"><?php echo $data['Collegetradeother'];?></td>
            </tr>
            <tr>
                <td class="label-cell">Employment Details :</td>
                <td class="value-cell">
                    <strong><?php echo $data['Business'];?></strong><br>
                    <?php echo $data['BAddress'];?><br>
                    <?php echo $data['startemployed']." - ".$data['endemployed'];?><br>
                    <strong>Supervisor:</strong> <?php echo $data['Supervisorsname'];?><br>
                    <strong>Job Title:</strong> <?php echo $data['jobtitle'];?><br>
                    <strong>Final Rate to Pay:</strong> <?php echo $data['finalrate'];?><br>
                    <strong>Responsibilities:</strong> <?php echo $data['Responsibilitie'];?><br>
                    <strong>Reason for leaving:</strong> <?php echo $data['reasonforleaving'];?><br>
                    <strong>Employed Now:</strong> <?php echo $data['employednow'];?><br>
                    <strong>Contact Employer:</strong> <?php echo $data['contactemployer'];?>
                </td>
            </tr>
            <tr>
                <td class="label-cell">References :</td>
                <td class="value-cell">
                    <?php echo $data['References1'];?><br>
                    <?php echo $data['References2'];?><br>
                    <?php echo $data['References3'];?>
                </td>
            </tr>
            <tr>
                <td class="label-cell">Signature :</td>
                <td class="value-cell">
                    @if($data->signature != "")
                        <img src="{{asset('uploads/career')}}/{{$data->signature}}" class="signature-img" alt="Signature" loading="lazy" />
                    @endif
                </td>
            </tr>
        </tbody>
    </table>
</div>

<script>window.print();</script>
</body>
</html>
