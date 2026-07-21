<?php
$page_title = "SMTP Settings";

include 'includes/auth.php';
include 'includes/header.php';
include 'includes/sidebar.php';

/* ===============================
   Load SMTP Settings
================================ */

$smtp = [
    'smtp_host'     => 'smtp.zoho.in',
    'smtp_port'     => 465,
    'smtp_username' => 'info@criai.org',
    'smtp_password' => 'LB0WJ7ASWAGG',
    'smtp_secure'   => 'ssl',
    'from_email'    => 'info@criai.org',
    'from_name'     => 'CRIAI Official'
];

$q = mysqli_query($conn,"SELECT * FROM smtp_settings ORDER BY id DESC LIMIT 1");

if($q && mysqli_num_rows($q)>0){
    $smtp = mysqli_fetch_assoc($q);
}
?>

<div class="container-fluid">

<!-- Page Header -->

<div class="card shadow border-0 mb-4">

    <div class="card-body">

        <div class="row align-items-center">

            <div class="col-lg-8">

                <h2 class="fw-bold text-primary">

                    📧 SMTP Settings

                </h2>

                <p class="text-muted mb-0">

                    Configure Email Server Settings

                </p>

            </div>

            <div class="col-lg-4 text-end">

                <a href="index.php" class="btn btn-primary">

                    <i class="fa fa-arrow-left"></i>

                    Back Dashboard

                </a>

            </div>

        </div>

    </div>

</div>


<form action="smtp-save.php" method="POST">

<div class="card shadow border-0">

<div class="card-header bg-primary text-white">

SMTP Configuration

</div>

<div class="card-body">

<div class="row">

<!-- SMTP HOST -->

<div class="col-md-6 mb-3">

<label class="form-label fw-bold">

SMTP Host

</label>

<input
type="text"
name="smtp_host"
class="form-control"
required
value="<?=htmlspecialchars($smtp['smtp_host'])?>">

</div>


<!-- SMTP PORT -->

<div class="col-md-6 mb-3">

<label class="form-label fw-bold">

SMTP Port

</label>

<input
type="number"
name="smtp_port"
class="form-control"
required
value="<?=htmlspecialchars($smtp['smtp_port'])?>">

</div>


<!-- USERNAME -->

<div class="col-md-6 mb-3">

<label class="form-label fw-bold">

SMTP Username

</label>

<input
type="email"
name="smtp_username"
class="form-control"
required
value="<?=htmlspecialchars($smtp['smtp_username'])?>">

</div>


<!-- PASSWORD -->

<div class="col-md-6 mb-3">

<label class="form-label fw-bold">

SMTP Password

</label>

<div class="input-group">

<input
type="password"
id="smtpPassword"
name="smtp_password"
class="form-control"
required
value="<?=htmlspecialchars($smtp['smtp_password'])?>">

<button
class="btn btn-outline-secondary"
type="button"
onclick="togglePassword()">

<i class="fa fa-eye"></i>

</button>

</div>

</div>
<!-- ===============================
SMTP Security
================================ -->

<div class="col-md-6 mb-3">

<label class="form-label fw-bold">

SMTP Security

</label>

<select
name="smtp_secure"
class="form-select"
required>

<option value="ssl"
<?=($smtp['smtp_secure']=='ssl')?'selected':'';?>>

SSL

</option>

<option value="tls"
<?=($smtp['smtp_secure']=='tls')?'selected':'';?>>

TLS

</option>

<option value="none"
<?=($smtp['smtp_secure']=='none')?'selected':'';?>>

None

</option>

</select>

</div>


<!-- FROM EMAIL -->

<div class="col-md-6 mb-3">

<label class="form-label fw-bold">

From Email

</label>

<input
type="email"
name="from_email"
class="form-control"
required
value="<?=htmlspecialchars($smtp['from_email'])?>">

</div>


<!-- FROM NAME -->

<div class="col-md-6 mb-3">

<label class="form-label fw-bold">

From Name

</label>

<input
type="text"
name="from_name"
class="form-control"
required
value="<?=htmlspecialchars($smtp['from_name'])?>">

</div>


<!-- TEST EMAIL -->

<div class="col-md-6 mb-3">

<label class="form-label fw-bold">

Test Email Address

</label>

<div class="input-group">

<input
type="email"
id="testEmail"
class="form-control"
placeholder="Enter Test Email">

<button
type="button"
class="btn btn-warning"
onclick="testSMTP()">

<i class="fa fa-paper-plane"></i>

Test SMTP

</button>

</div>

<small class="text-muted">

A test email will be sent using current SMTP settings.

</small>

</div>

</div>

<hr>

<div class="row">

<div class="col-md-6">

<button
type="submit"
class="btn btn-success btn-lg">

<i class="fa fa-save"></i>

Save SMTP Settings

</button>

</div>

<div class="col-md-6 text-end">

<a
href="index.php"
class="btn btn-secondary btn-lg">

<i class="fa fa-arrow-left"></i>

Cancel

</a>

</div>

</div>

</div>

</div>

</form>


<!-- ===============================
TEST RESULT MODAL
================================ -->

<div
class="modal fade"
id="smtpModal"
tabindex="-1">

<div class="modal-dialog">

<div class="modal-content">

<div class="modal-header bg-primary text-white">

<h5 class="modal-title">

SMTP Test Result

</h5>

<button
type="button"
class="btn-close btn-close-white"
data-bs-dismiss="modal">

</button>

</div>

<div
class="modal-body"
id="smtpResult">

Please wait...

</div>

</div>

</div>

</div>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>

/* ===============================
Show / Hide Password
=============================== */

function togglePassword(){

    let p = document.getElementById("smtpPassword");

    if(p.type=="password"){

        p.type="text";

    }else{

        p.type="password";

    }

}


/* ===============================
SMTP Test
=============================== */

function testSMTP(){

    let email = document.getElementById("testEmail").value.trim();

    if(email==""){

        alert("Please enter test email.");

        return;

    }

    let fd = new FormData();

    fd.append("smtp_host",
        document.querySelector("[name='smtp_host']").value);

    fd.append("smtp_port",
        document.querySelector("[name='smtp_port']").value);

    fd.append("smtp_username",
        document.querySelector("[name='smtp_username']").value);

    fd.append("smtp_password",
        document.querySelector("[name='smtp_password']").value);

    fd.append("smtp_secure",
        document.querySelector("[name='smtp_secure']").value);

    fd.append("from_email",
        document.querySelector("[name='from_email']").value);

    fd.append("from_name",
        document.querySelector("[name='from_name']").value);

    fd.append("test_email",email);

    document.getElementById("smtpResult").innerHTML =

    "<div class='text-center p-4'>"+
    "<div class='spinner-border text-primary'></div><br><br>"+
    "<b>Testing SMTP...</b>"+
    "</div>";

    let modal = new bootstrap.Modal(
        document.getElementById("smtpModal")
    );

    modal.show();

    fetch("smtp-test.php",{

        method:"POST",

        body:fd

    })

    .then(res=>res.text())

    .then(data=>{

        document.getElementById("smtpResult").innerHTML=data;

    })

    .catch(()=>{

        document.getElementById("smtpResult").innerHTML=

        "<div class='alert alert-danger'>SMTP Test Failed.</div>";

    });

}


/* ===============================
Form Validation
=============================== */

document.querySelector("form").addEventListener("submit",function(e){

    let host=document.querySelector("[name='smtp_host']").value.trim();

    let user=document.querySelector("[name='smtp_username']").value.trim();

    let pass=document.querySelector("[name='smtp_password']").value.trim();

    let email=document.querySelector("[name='from_email']").value.trim();

    let name=document.querySelector("[name='from_name']").value.trim();

    if(host=="" || user=="" || pass=="" || email=="" || name==""){

        alert("Please fill all required fields.");

        e.preventDefault();

        return false;

    }

});


</script>
<!-- ==========================================
CSS
========================================== -->

<style>

body{
    background:#f4f7fb;
}

.card{
    border-radius:12px;
}

.card-header{
    font-weight:600;
}

.form-control,
.form-select{
    border-radius:8px;
}

.btn{
    border-radius:8px;
}

.modal-content{
    border-radius:12px;
}

.input-group .btn{
    min-width:55px;
}

@media(max-width:768px){

    .btn-lg{
        width:100%;
        margin-bottom:10px;
    }

    .card-body{
        padding:15px;
    }

}

</style>

<!-- ==========================================
HELP CARD
========================================== -->

<div class="card shadow border-0 mt-4">

<div class="card-header bg-info text-white">

<i class="fa fa-circle-info"></i>

SMTP Configuration Guide

</div>

<div class="card-body">

<div class="row">

<div class="col-md-6">

<h6 class="fw-bold">

Zoho Mail

</h6>

<ul class="mb-3">

<li>Host : <b>smtp.zoho.in</b></li>

<li>Port : <b>465</b></li>

<li>Security : <b>SSL</b></li>

<li>Username : Your Zoho Email</li>

<li>Password : Zoho App Password</li>

</ul>

</div>

<div class="col-md-6">

<h6 class="fw-bold">

Gmail

</h6>

<ul class="mb-3">

<li>Host : <b>smtp.gmail.com</b></li>

<li>Port : <b>587</b></li>

<li>Security : <b>TLS</b></li>

<li>Username : Gmail Address</li>

<li>Password : Gmail App Password</li>

</ul>

</div>

</div>

<div class="alert alert-warning mb-0">

<b>Security Tip:</b>

Never use your normal email password.

Always use an <b>App Password</b> for SMTP.

</div>

</div>

</div>


<!-- ==========================================
FOOTER
========================================== -->

<?php
include 'includes/footer.php';
?>