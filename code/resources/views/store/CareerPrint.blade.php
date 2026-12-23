<html>
<head>
    <title>Career</title>
    <link href="https://fonts.googleapis.com/css?family=OpenSans:100700" rel="stylesheet">
</head>
<body>


<table width="100%" border="0" cellspacing="0" class="MainCareer">

    <tr>
        <td height="75" valign="top"><table width="100%" border="0" cellspacing="0">
                <tr>
                    <td width="71%" height="41" valign="top">&nbsp;</td>
                    <td width="29%" align="right" valign="top"><div align="right" style="text-align:right"><?php if(isset($data['fname'])){echo $data['fname']." ".$data['lname'];}?><br><?php echo $data['address'];?><br><?php echo $data['city']."' ".$data['state'];?><br><?php echo $data['zipcode'];?></div></td>
                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <td><table width="100%" border="0" cellspacing="0">
                <tr>
                    <td width="40%">&nbsp;Applied Position : </td>
                    <td width="60%">&nbsp;<?php echo $data['position'];?></td>
                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <td><table width="100%" border="0" cellspacing="0">
                <tr>
                    <td width="40%">&nbsp;Applied Date : </td>
                    <td width="60%">&nbsp;<?php echo date('m / d / Y',strtotime($data['currentdate']));?></td>
                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <td><table width="100%" border="0" cellspacing="0">
                <tr>
                    <td width="40%">&nbsp;Reason To choose Salon : </td>
                    <td width="60%">&nbsp;<?php echo $data['whychoose'];?></td>
                </tr>
            </table> </td>
    </tr>
    <tr>
        <td><table width="100%" border="0" cellspacing="0">
                <tr>
                    <td width="40%">&nbsp;Asset To : </td>
                    <td width="60%">&nbsp;<?php echo $data['feelasset'];?></td>
                </tr>
            </table> </td>
    </tr>
    <tr>
        <td><table width="100%" border="0" cellspacing="0">
                <tr>
                    <td width="40%">&nbsp;Contact Information :</td>
                    <td width="60%"><?php echo $data['homephone'];?> - <?php echo $data['otherphone'];?></td>
                </tr>
                <tr>
                    <td>&nbsp;</td>
                    <td><?php echo $data['contactinfo'];?></td>
                </tr>

            </table>
        </td>
    </tr>
    <tr>
        <td><table width="100%" border="0" cellspacing="0">
                <tr>
                    <td width="40%" valign="top">&nbsp;<?php if($data['barber'] != ""){ ?>Licensed Cosmetologist / Barber : <?php } ?></td>
                    <td width="60%" valign="top">&nbsp;<?php if($data['barber'] != ""){echo $data['barber'];?><br> <?php echo $data['barber2'];?> <?php echo "-". $data['barberstate'];?><?php }?></td>
                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <td><table width="100%" border="0" cellspacing="0">
                <tr>
                    <td width="40%" valign="top">&nbsp;<?php if($data['advancetraining'] != ""){ ?>Advance Training : <?php } ?></td>
                    <td width="60%" valign="top">&nbsp;<?php if($data['advancetraining'] != ""){echo $data['advancetraining'];?><br> <?php echo $data['listadvancetrain']; }?></td>
                </tr>
            </table></td>
    </tr>
    <tr>
        <td><table width="100%" border="0" cellspacing="0">
                <tr>
                    <td width="40%">&nbsp;Leadership :</td>
                    <td width="60%">&nbsp;<?php echo $data['leaderposition'];?></td>
                </tr>
                <tr>
                    <td>&nbsp;Goals</td>
                    <td>&nbsp;<?php echo $data['goal'];?></td>
                </tr>
                <tr>
                    <td valign="top">&nbsp;Scheduled Problems And Reasons</td>
                    <td><table width="100%" border="0" cellspacing="0">
                            <tr>
                                <td width="35%">Working weekends&nbsp; : </td>
                                <td width="65%" valign="top">&nbsp;<?php echo $data['weekend'];?> <?php if($data['weekendwhy']!= ""){echo " - ".$data['weekendwhy'];}?></td>
                            </tr>
                            <tr>
                                <td>Working evenings : </td>
                                <td valign="top">&nbsp;<?php echo $data['evening'];?> <?php if($data['eveningwhy']!= ""){echo " - ".$data['eveningwhy'];}?></td>
                            </tr>
                            <tr>
                                <td>Show up to work on time ? : </td>
                                <td valign="top">&nbsp;<?php echo $data['workontime'];?> <?php if($data['workontimewhy']!= ""){echo " - ".$data['workontimewhy'];}?></td>
                            </tr>
                            <tr>
                                <td>Training classes outside of working hours? : </td>
                                <td valign="top">&nbsp;<?php echo $data['classesoutside'];?> <?php if($data['classesoutsidewhy']!= ""){echo " - ".$data['classesoutsidewhy'];}?></td>
                            </tr>
                            <tr>
                                <td>Providing own model for classes? : </td>
                                <td valign="top">&nbsp;<?php echo $data['ownmodel'];?> <?php if($data['ownmodelwhy']!= ""){echo " - ".$data['ownmodelwhy'];}?></td>
                            </tr>
                            <tr>
                                <td>Standing on feet? : </td>
                                <td valign="top">&nbsp;<?php echo $data['Standing'];?> <?php if($data['Standingwhy']!= ""){echo " - ".$data['Standingwhy'];}?></td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td>&nbsp;If Licensed, Not feel qualified to perform : </td>
                    <td>&nbsp;<?php echo $data['qualifiedperform'];?></td>
                </tr>
                <tr>
                    <td>&nbsp;Storngest Point : </td>
                    <td>&nbsp;<?php echo $data['strongestpoint'];?></td>
                </tr>
                <tr>
                    <td>&nbsp;Weakest Point : </td>
                    <td>&nbsp;<?php echo $data['weakestpoint'];?></td>
                </tr>
                <tr>
                    <td>&nbsp;Transportation Method : </td>
                    <td>&nbsp;<?php echo $data['transportation'];?></td>
                </tr>
                <tr>
                    <td>&nbsp;Education : </td>
                    <td>&nbsp;<?php echo $data['Education'];?></td>
                </tr>
                <tr>
                    <td>&nbsp;High School : </td>
                    <td>&nbsp;<?php echo $data['highschool']." - ".$data['highschoolyear'];?></td>
                </tr>
                <tr>
                    <td>&nbsp;Graduate :</td>
                    <td>&nbsp;<?php echo $data['Graduate']." - ".$data['Graduateyear'];?></td>
                </tr>
                <tr>
                    <td>&nbsp;Complete Graduate : </td>
                    <td>&nbsp;<?php echo $data['passgraduate']." - ".$data['passgraduatemyear'].$data['passgraduateifnot'];?></td>
                </tr>
                <tr>
                    <td>&nbsp;College/trade/other :</td>
                    <td>&nbsp;<?php echo $data['Collegetradeother'];?></td>
                </tr>
                <tr>
                    <td valign="top">&nbsp;Emploment Details</td>
                    <td>&nbsp;<?php echo $data['Business'];?><br><?php echo $data['BAddress'];?><br><?php echo $data['startemployed']." - ".$data['endemployed'];?><br>Supervisor - <?php echo $data['Supervisorsname'];?><br>Job Title - <?php echo $data['jobtitle'];?> <br>Final Rate to Pay - <?php echo $data['finalrate'];?><br>Responsibilities - <?php echo $data['Responsibilitie'];?><br>Reason for leaving - <?php echo $data['reasonforleaving'];?><br>Employed Now - <?php echo $data['employednow'];?><br>contact employer - <?php echo $data['contactemployer'];?></td>
                </tr> <tr>
                    <td valign="top">&nbsp;References :</td>
                    <td>&nbsp;<?php echo $data['References1'];?><br><?php echo $data['References2'];?><br><?php echo $data['References3'];?></td>
                </tr>
                <tr>
                    <td valign="top">&nbsp;Signature : </td>
                    <td>&nbsp;@if($data->signature != "") <img src="{{asset('uploads/career')}}/{{$data->signature}}" width="90" height="60" loading="lazy" /> @endif</td>
            </table>
        </td>
    </tr>
</table>

<script>window.print();</script>

</body>
</html>
