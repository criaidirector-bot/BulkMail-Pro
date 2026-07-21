<?php
session_start();
date_default_timezone_set('Asia/Kolkata');

mysqli_query($conn, "SET time_zone = '+05:30'");

if (!isset($_SESSION['bulkmail_admin'])) {
    header("Location: login.php");
    exit;
}

require '../vendor/autoload.php';
include("../config-inc.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/* =====================================================
   REQUEST VALIDATION
===================================================== */

if($_SERVER['REQUEST_METHOD']!='POST'){
    die("Invalid Request");
}

$type    = trim($_POST['type'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = $_POST['message'] ?? '';

if($subject==""){
    $subject="CRIAI Official Communication";
}

if($type=="" || $message==""){
    die("Required fields missing.");
}

/* =====================================================
   ATTACHMENT
===================================================== */

$attachment_path="";

if(
    isset($_FILES['attachment']) &&
    $_FILES['attachment']['error']==0
){

    if(!is_dir("uploads")){
        mkdir("uploads",0777,true);
    }

    $filename=time()."_".basename($_FILES['attachment']['name']);

    $attachment_path="uploads/".$filename;

    move_uploaded_file(
        $_FILES['attachment']['tmp_name'],
        $attachment_path
    );
}

/* =====================================================
   LOAD SMTP SETTINGS
===================================================== */

$smtpQuery=mysqli_query($conn,"
SELECT *
FROM smtp_settings
ORDER BY id DESC
LIMIT 1
");

if(
    !$smtpQuery ||
    mysqli_num_rows($smtpQuery)==0
){
    die("SMTP Settings Not Found.");
}

$smtp=mysqli_fetch_assoc($smtpQuery);

/* =====================================================
   EMAIL VALIDATOR
===================================================== */

function validEmail($email){

    return filter_var(
        trim($email),
        FILTER_VALIDATE_EMAIL
    );

}

/* =====================================================
   VARIABLE PARSER
===================================================== */

function parseTemplate($html,$row){

    $replace = [

    '{{name}}' =>
        trim(($row['first_name'] ?? '').' '.($row['last_name'] ?? '')),

    '{{first_name}}' => $row['first_name'] ?? '',

    '{{last_name}}'  => $row['last_name'] ?? '',

    '{{member_id}}'  => $row['member_id'] ?? '',

    '{{email}}'      => $row['email'] ?? '',

    '{{mobile}}'     => $row['mobile'] ?? '',

    '{{post}}'=> $row['post'] ?? '',
    '{{cell}}'=> $row['cell'] ?? '',

    '{{state}}'      => $row['state'] ?? '',

    '{{district}}'   => $row['district'] ?? '',

    '{{submit_date}}'=> $row['date1'] ?? '',

    '{{validity_date}}'=> $row['validity_date'] ?? '',

    '{{website}}'    => 'https://criai.org',

    '{{helpline}}'   => '8800304800'

];

    return str_replace(

        array_keys($replace),

        array_values($replace),

        $html

    );

}
/* =====================================================
   CATEGORY QUERY
===================================================== */

switch($type){

    /* ================= MEMBERS ================= */

    case "all_members":
        $sql="SELECT * FROM member
              WHERE email<>''";
    break;

    case "active_members":
        $sql="SELECT * FROM member
              WHERE payment_status='Paid'
              AND suspend_status!=1";
    break;

    case "unpaid_members":
        $sql="SELECT * FROM member
              WHERE payment_status='Not Paid'";
    break;

    case "expired_members":

        $today=date("Y-m-d");

        $sql="SELECT *
              FROM member
              WHERE validity_date<'$today'";
    break;

    case "suspended_members":

        $sql="SELECT *
              FROM member
              WHERE suspend_status=1";
    break;

    /* ================= EMPLOYEE ================= */

    case "all_employee":

        $sql="SELECT *
              FROM employee
              WHERE email<>''";
    break;

    case "paid_employee":

        $sql="SELECT *
              FROM employee
              WHERE payment_status='Paid'";
    break;

    case "unpaid_employee":

        $sql="SELECT *
              FROM employee
              WHERE payment_status='Not Paid'";
    break;

    /* ================= VOLUNTEER ================= */

    case "all_volunteer":

        $sql="SELECT *
              FROM volunteer
              WHERE email<>''";
    break;

    case "paid_volunteer":

        $sql="SELECT *
              FROM volunteer
              WHERE payment_status='Paid'";
    break;

    case "unpaid_volunteer":

        $sql="SELECT *
              FROM volunteer
              WHERE payment_status='Not Paid'";
    break;

    /* ================= INTERNSHIP ================= */

    case "all_internship":

        $sql="SELECT *
              FROM internship
              WHERE email<>''";
    break;

    case "paid_internship":

        $sql="SELECT *
              FROM internship
              WHERE payment_status='Paid'";
    break;

    case "unpaid_internship":

        $sql="SELECT *
              FROM internship
              WHERE payment_status='Not Paid'";
    break;

    default:

        die("Invalid Category Selected.");

}

/* =====================================================
   LOAD EMAIL LIST
===================================================== */

$result=mysqli_query($conn,$sql);

if(
    !$result ||
    mysqli_num_rows($result)==0
){
    die("<h2>No Email Records Found.</h2>");
}

/* =====================================================
   REMOVE DUPLICATE EMAILS
===================================================== */

$emailList=[];

while($row=mysqli_fetch_assoc($result)){

    $email=trim($row['email']);

    if(!validEmail($email)){
        continue;
    }

    $email=strtolower($email);

    if(isset($emailList[$email])){
        continue;
    }

    $emailList[$email]=$row;

}

$totalRecipients=count($emailList);

if($totalRecipients==0){

    die("<h2>No Valid Email Found.</h2>");

}

/* =====================================================
   COUNTERS
===================================================== */

$totalSent=0;

$totalFailed=0;

$totalSkipped=0;

$totalProcessed=0;

$campaignStart=date("Y-m-d H:i:s");

/* =====================================================
   SMTP SEND FUNCTION
===================================================== */

function sendMailSMTP(
    $smtp,
    $to,
    $subject,
    $message,
    $attachment=""
){

    $mail=new PHPMailer(true);

    try{

        $mail->isSMTP();

        $mail->Host=trim($smtp['smtp_host']);

        $mail->SMTPAuth=true;

        $mail->Username=trim($smtp['smtp_username']);

        $mail->Password=trim($smtp['smtp_password']);

        if(
            strtolower(trim($smtp['smtp_secure']))=="ssl"
        ){

            $mail->SMTPSecure=PHPMailer::ENCRYPTION_SMTPS;

        }else{

            $mail->SMTPSecure=PHPMailer::ENCRYPTION_STARTTLS;

        }

        $mail->Port=(int)$smtp['smtp_port'];

        $mail->setFrom(

            trim($smtp['from_email']),

            trim($smtp['from_name'])

        );

        $mail->addAddress($to);

        if(
            $attachment!="" &&
            file_exists($attachment)
        ){

            $mail->addAttachment($attachment);

        }

        $mail->isHTML(true);

        $mail->CharSet="UTF-8";

        $mail->Encoding="base64";

        $mail->Subject=$subject;

        $mail->Body=$message;

        $mail->AltBody=strip_tags($message);

        $mail->send();

        return "Success";

    }catch(Exception $e){

        return "Failed : ".$mail->ErrorInfo;

    }

}
/* =====================================================
   BULK MAIL ENGINE
===================================================== */

$campaignLogs = [];

foreach($emailList as $row){

    $totalProcessed++;

    $email = trim($row['email']);

    if(!validEmail($email)){

        $totalSkipped++;

        continue;

    }

    /* Personalize Template */

    $finalMessage = parseTemplate(
        $message,
        $row
    );

    /* Send Mail */

    $status = sendMailSMTP(

        $smtp,

        $email,

        $subject,

        $finalMessage,

        $attachment_path

    );

    /* Success / Failed Counter */

    if($status=="Success"){

        $totalSent++;

    }else{

        $totalFailed++;

    }

    /* Save Campaign Log */

    mysqli_query($conn,"

        INSERT INTO mail_logs
        (
            type,
            email,
            subject,
            message,
            status,
            date_time
        )

        VALUES
        (

            '".mysqli_real_escape_string($conn,$type)."',

            '".mysqli_real_escape_string($conn,$email)."',

            '".mysqli_real_escape_string($conn,$subject)."',

            '".mysqli_real_escape_string($conn,$finalMessage)."',

            '".mysqli_real_escape_string($conn,$status)."',

            '".date('Y-m-d H:i:s')."'

        )

    ");

    /* Store Summary */

    $campaignLogs[]=[

        'email'=>$email,

        'status'=>$status

    ];

    /* Refresh Progress */

    if(ob_get_level()==0){

        ob_start();

    }

    echo "<script>

        if(document.getElementById('progressBar')){

            document.getElementById('progressBar').style.width='".

            round(($totalProcessed/$totalRecipients)*100).

            "%';

            document.getElementById('progressText').innerHTML='".

            $totalProcessed." / ".$totalRecipients."

            Emails Processed';

            document.getElementById('sentCount').innerHTML='".$totalSent."';

            document.getElementById('failedCount').innerHTML='".$totalFailed."';

        }

    </script>";

    @ob_flush();

    flush();

    /* Delay */

    usleep(300000);

}

/* =====================================================
   CAMPAIGN FINISHED
===================================================== */

$campaignEnd = date("Y-m-d H:i:s");

$campaignDuration =

strtotime($campaignEnd)

-

strtotime($campaignStart);
?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Bulk Mail Campaign</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

<style>

body{
    background:#eef3f8;
    font-family:Arial,Helvetica,sans-serif;
}

.main-card{

    max-width:900px;

    margin:40px auto;

    border-radius:15px;

    overflow:hidden;

    box-shadow:0 5px 25px rgba(0,0,0,.15);

}

.header{

    background:#003366;

    color:#fff;

    padding:25px;

}

.progress{

    height:28px;

}

.stat-card{

    border-radius:10px;

    text-align:center;

    color:#fff;

    padding:20px;

}

.bg-success2{

    background:#198754;

}

.bg-danger2{

    background:#dc3545;

}

.bg-info2{

    background:#0dcaf0;

}

.bg-warning2{

    background:#fd7e14;

}

table td{

    vertical-align:middle;

}

.badge{

    padding:8px 12px;

}

</style>

</head>

<body>

<div class="main-card">

<div class="header">

<h2>

<i class="fa fa-paper-plane"></i>

Bulk Mail Campaign Completed

</h2>

<p class="mb-0">

Campaign Type :

<b><?=htmlspecialchars($type)?></b>

</p>

</div>

<div class="card-body p-4">

<h5 class="mb-3">

Campaign Progress

</h5>

<div class="progress mb-2">

<div
class="progress-bar progress-bar-striped progress-bar-animated bg-success"

id="progressBar"

style="width:100%">

100%

</div>

</div>

<div
id="progressText"
class="mb-4 fw-bold">

<?=$totalProcessed?>

/

<?=$totalRecipients?>

Emails Processed

</div>

<div class="row">

<div class="col-md-3 mb-3">

<div class="stat-card bg-info2">

<h3>

<?=$totalRecipients?>

</h3>

<div>

Recipients

</div>

</div>

</div>

<div class="col-md-3 mb-3">

<div class="stat-card bg-success2">

<h3 id="sentCount">

<?=$totalSent?>

</h3>

<div>

Sent

</div>

</div>

</div>

<div class="col-md-3 mb-3">

<div class="stat-card bg-danger2">

<h3 id="failedCount">

<?=$totalFailed?>

</h3>

<div>

Failed

</div>

</div>

</div>

<div class="col-md-3 mb-3">

<div class="stat-card bg-warning2">

<h3>

<?=$totalSkipped?>

</h3>

<div>

Skipped

</div>

</div>

</div>

</div>

<hr>

<h5>

Campaign Summary

</h5>

<table class="table table-bordered">

<tr>

<th width="220">

Campaign Started

</th>

<td>

<?=$campaignStart?>

</td>

</tr>

<tr>

<th>

Campaign Finished

</th>

<td>

<?=$campaignEnd?>

</td>

</tr>

<tr>

<th>

Duration

</th>

<td>

<?=$campaignDuration?>

 Seconds

</td>

</tr>

<tr>

<th>

Email Subject

</th>

<td>

<?=htmlspecialchars($subject)?>

</td>

</tr>

<tr>

<th>

Attachment

</th>

<td>

<?=($attachment_path!="")?"Yes":"No"?>

</td>

</tr>

</table>
<hr>

<h5 class="mb-3">

<i class="fa fa-list-check"></i>

Delivery Report

</h5>

<div class="table-responsive">

<table class="table table-striped table-bordered">

<thead class="table-dark">

<tr>

<th width="70">

#

</th>

<th>

Email Address

</th>

<th width="180">

Status

</th>

</tr>

</thead>

<tbody>

<?php

$sn=1;

foreach($campaignLogs as $log){

?>

<tr>

<td>

<?=$sn++?>

</td>

<td>

<?=htmlspecialchars($log['email'])?>

</td>

<td>

<?php

if($log['status']=="Success"){

?>

<span class="badge bg-success">

<i class="fa fa-check-circle"></i>

Success

</span>

<?php

}else{

?>

<span class="badge bg-danger">

<i class="fa fa-times-circle"></i>

Failed

</span>

<br>

<small class="text-danger">

<?=htmlspecialchars($log['status'])?>

</small>

<?php

}

?>

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>

<hr>

<div class="row mt-4">

<div class="col-md-4 mb-2">

<a
href="index.php"

class="btn btn-primary w-100">

<i class="fa fa-house"></i>

Back Dashboard

</a>

</div>

<div class="col-md-4 mb-2">

<a
href="campaign-history.php"

class="btn btn-success w-100">

<i class="fa fa-clock-rotate-left"></i>

Campaign History

</a>

</div>

<div class="col-md-4 mb-2">

<button
onclick="window.print()"

class="btn btn-dark w-100">

<i class="fa fa-print"></i>

Print Report

</button>

</div>

</div>

<hr>

<div class="alert alert-info">

<b>

Campaign Completed Successfully.

</b>

<br><br>

<b>Total Recipients :</b>

<?=$totalRecipients?>

<br>

<b>Emails Sent :</b>

<?=$totalSent?>

<br>

<b>Failed :</b>

<?=$totalFailed?>

<br>

<b>Skipped :</b>

<?=$totalSkipped?>

<br>

<b>Duration :</b>

<?=$campaignDuration?>

 Seconds

</div>

</div>

</div>
<style>

.table td{
    vertical-align:middle;
}

.table th{
    white-space:nowrap;
}

.badge{
    font-size:13px;
    padding:8px 12px;
}

@media(max-width:768px){

    .main-card{
        margin:15px;
    }

    .header{
        text-align:center;
    }

    .stat-card{
        margin-bottom:15px;
    }

    table{
        font-size:13px;
    }

}

@media print{

    .btn,
    button{
        display:none !important;
    }

    body{
        background:#fff;
    }

    .main-card{
        box-shadow:none;
        border:1px solid #ddd;
    }

    .header{
        background:#003366 !important;
        color:#fff !important;
        -webkit-print-color-adjust:exact;
        print-color-adjust:exact;
    }

    .progress{
        display:none;
    }

}

</style>

<script>

/* Auto Scroll Top */

window.onload=function(){

    window.scrollTo({
        top:0,
        behavior:'smooth'
    });

};

</script>

</body>
</html>