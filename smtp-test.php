<?php
session_start();

if (!isset($_SESSION['bulkmail_admin'])) {
    exit("<div class='alert alert-danger'>Unauthorized Access</div>");
}

require '../vendor/autoload.php';
include("../config-inc.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/* =====================================
   GET FORM DATA
===================================== */

$host      = trim($_POST['smtp_host'] ?? '');
$port      = (int)($_POST['smtp_port'] ?? 465);
$username  = trim($_POST['smtp_username'] ?? '');
$password  = trim($_POST['smtp_password'] ?? '');
$secure    = trim($_POST['smtp_secure'] ?? 'ssl');
$fromEmail = trim($_POST['from_email'] ?? '');
$fromName  = trim($_POST['from_name'] ?? 'CRIAI Official');
$testEmail = trim($_POST['test_email'] ?? '');

/* =====================================
   VALIDATION
===================================== */

if (
    empty($host) ||
    empty($username) ||
    empty($password) ||
    empty($fromEmail) ||
    empty($fromName) ||
    empty($testEmail)
) {

    exit("
    <div class='alert alert-danger'>
        Please fill all required fields.
    </div>
    ");

}

if (!filter_var($testEmail, FILTER_VALIDATE_EMAIL)) {

    exit("
    <div class='alert alert-danger'>
        Invalid Test Email Address.
    </div>
    ");

}

/* =====================================
   MAIL SEND
===================================== */

$mail = new PHPMailer(true);

try{

    $mail->isSMTP();

    $mail->Host = $host;

    $mail->SMTPAuth = true;

    $mail->Username = $username;

    $mail->Password = $password;

    if($secure=="ssl"){

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;

    }elseif($secure=="tls"){

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;

    }

    $mail->Port = $port;

    $mail->CharSet="UTF-8";

    $mail->Encoding="base64";

    $mail->setFrom($fromEmail,$fromName);

    $mail->addAddress($testEmail);

    $mail->isHTML(true);

    $mail->Subject="SMTP Test Successful - CRIAI BulkMail";

    $mail->Body='
    <div style="font-family:Arial;padding:30px">

        <h2 style="color:#0d6efd;">
        SMTP Test Successful
        </h2>

        <p>

        Congratulations!

        </p>

        <p>

        Your SMTP configuration is working successfully.

        </p>

        <table cellpadding="8" cellspacing="0"
        border="1"
        style="border-collapse:collapse;width:100%;">

        <tr>

        <th align="left">SMTP Host</th>

        <td>'.$host.'</td>

        </tr>

        <tr>

        <th align="left">SMTP Port</th>

        <td>'.$port.'</td>

        </tr>

        <tr>

        <th align="left">Security</th>

        <td>'.strtoupper($secure).'</td>

        </tr>

        <tr>

        <th align="left">From</th>

        <td>'.$fromEmail.'</td>

        </tr>

        </table>

        <br>

        <p>

        Regards,<br>

        <b>'.$fromName.'</b>

        </p>

    </div>';

    $mail->AltBody="SMTP Test Successful";

    $mail->send();

    echo '

    <div class="alert alert-success">

    <h4>

    SMTP Connected Successfully

    </h4>

    <hr>

    <b>Test Email Sent To:</b>

    '.$testEmail.'

    <br><br>

    <b>SMTP Host:</b>

    '.$host.'

    <br>

    <b>Port:</b>

    '.$port.'

    <br>

    <b>Security:</b>

    '.strtoupper($secure).'

    </div>

    ';

}catch(Exception $e){

    echo '

    <div class="alert alert-danger">

    <h4>

    SMTP Connection Failed

    </h4>

    <hr>

    <b>Error:</b><br>

    '.htmlspecialchars($mail->ErrorInfo).'

    </div>

    ';

}
?>