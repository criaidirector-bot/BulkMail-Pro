<?php
$page_title = "CRIAI BulkMail Pro";

include 'includes/auth.php';
include 'includes/header.php';
include 'includes/sidebar.php';

/* =====================================
   Dashboard Statistics
===================================== */

$totalMembers = 0;
$totalTemplates = 0;
$todaySent = 0;
$failedMail = 0;

$q = mysqli_query($conn,"SELECT COUNT(*) total FROM member");
if($r=mysqli_fetch_assoc($q)){
    $totalMembers = $r['total'];
}

$q = mysqli_query($conn,"SELECT COUNT(*) total FROM email_templates");
if($r=mysqli_fetch_assoc($q)){
    $totalTemplates = $r['total'];
}

$q = mysqli_query($conn,"
SELECT COUNT(*) total
FROM mail_logs
WHERE DATE(date_time)=CURDATE()
");

if($r=mysqli_fetch_assoc($q)){
    $todaySent = $r['total'];
}

$q = mysqli_query($conn,"
SELECT COUNT(*) total
FROM mail_logs
WHERE status NOT LIKE 'Success%'
");

if($r=mysqli_fetch_assoc($q)){
    $failedMail = $r['total'];
}
?>

<div class="container-fluid">

<!-- Welcome Banner -->

<div class="card border-0 shadow mb-4"
style="background:linear-gradient(135deg,#003366,#0d6efd);">

<div class="card-body text-white">

<div class="row align-items-center">

<div class="col-lg-8">

<h2 class="fw-bold mb-2">

📧 CRIAI BulkMail Pro

</h2>

<p class="mb-0">

Professional Email Campaign Management System

</p>

</div>

<div class="col-lg-4 text-end">

<a href="campaign-history.php"
class="btn btn-light">

<i class="fa fa-history"></i>

Campaign History

</a>

</div>

</div>

</div>

</div>


<!-- Statistics -->

<div class="row">

<div class="col-lg-3 col-md-6 mb-4">

<div class="card border-0 shadow">

<div class="card-body">

<div class="d-flex justify-content-between">

<div>

<h6 class="text-muted">

Total Members

</h6>

<h2>

<?=number_format($totalMembers)?>

</h2>

</div>

<i class="fa fa-users fa-3x text-primary"></i>

</div>

</div>

</div>

</div>

<div class="col-lg-3 col-md-6 mb-4">

<div class="card border-0 shadow">

<div class="card-body">

<div class="d-flex justify-content-between">

<div>

<h6 class="text-muted">

Today's Emails

</h6>

<h2>

<?=number_format($todaySent)?>

</h2>

</div>

<i class="fa fa-paper-plane fa-3x text-success"></i>

</div>

</div>

</div>

</div>

<div class="col-lg-3 col-md-6 mb-4">

<div class="card border-0 shadow">

<div class="card-body">

<div class="d-flex justify-content-between">

<div>

<h6 class="text-muted">

Templates

</h6>

<h2>

<?=number_format($totalTemplates)?>

</h2>

</div>

<i class="fa fa-envelope-open-text fa-3x text-warning"></i>

</div>

</div>

</div>

</div>

<div class="col-lg-3 col-md-6 mb-4">

<div class="card border-0 shadow">

<div class="card-body">

<div class="d-flex justify-content-between">

<div>

<h6 class="text-muted">

Failed

</h6>

<h2 class="text-danger">

<?=number_format($failedMail)?>

</h2>

</div>

<i class="fa fa-circle-xmark fa-3x text-danger"></i>

</div>

</div>

</div>

</div>

</div>


<!-- Quick Actions -->

<div class="card shadow border-0 mb-4">

<div class="card-header bg-primary text-white">

⚡ Quick Actions

</div>

<div class="card-body">

<div class="row g-3">

<div class="col-md-3">

<a href="#singleMail"
class="btn btn-primary w-100 p-3">

<i class="fa fa-paper-plane fa-2x"></i>

<br><br>

Single Mail

</a>

</div>

<div class="col-md-3">

<a href="#bulkMail"
class="btn btn-success w-100 p-3">

<i class="fa fa-envelope fa-2x"></i>

<br><br>

Bulk Mail

</a>

</div>

<div class="col-md-3">

<a href="template-add.php"
class="btn btn-warning w-100 p-3">

<i class="fa fa-file-circle-plus fa-2x"></i>

<br><br>

New Template

</a>

</div>

<div class="col-md-3">

<a href="logs.php"
class="btn btn-danger w-100 p-3">

<i class="fa fa-list fa-2x"></i>

<br><br>

Mail Logs

</a>

</div>

</div>

</div>

</div>


<!-- Quick Templates -->

<div class="card shadow border-0 mb-4">

<div class="card-header bg-dark text-white">

⚡ Quick Templates

</div>

<div class="card-body">

<div class="row g-3">

<div class="col-lg-3 col-md-6">

<div class="card template-card h-100 text-center p-4">

<i class="fa fa-id-card fa-3x text-primary mb-3"></i>

<h5>Membership Renewal</h5>

<p class="text-muted">

Renewal Reminder

</p>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="card template-card h-100 text-center p-4">

<i class="fa fa-gift fa-3x text-success mb-3"></i>

<h5>Happy New Year</h5>

<p class="text-muted">

Festival Wishes

</p>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="card template-card h-100 text-center p-4">

<i class="fa fa-award fa-3x text-warning mb-3"></i>

<h5>Certificate Ready</h5>

<p class="text-muted">

Certificate Mail

</p>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="card template-card h-100 text-center p-4">

<i class="fa fa-user-graduate fa-3x text-danger mb-3"></i>

<h5>Internship</h5>

<p class="text-muted">

Internship Update

</p>

</div>

</div>

</div>

</div>

</div>
<!-- ==========================================
RECENT CAMPAIGNS
========================================== -->

<div class="card shadow border-0 mb-4">

    <div class="card-header bg-primary text-white d-flex justify-content-between">

        <span>
            <i class="fa fa-history"></i>
            Recent Campaigns
        </span>

        <a href="campaign-history.php" class="btn btn-sm btn-light">
            View All
        </a>

    </div>

    <div class="card-body p-0">

        <table class="table table-hover table-striped mb-0">

            <thead class="table-light">

                <tr>

                    <th width="60">#</th>

                    <th>Subject</th>

                    <th>Email</th>

                    <th>Status</th>

                    <th>Date</th>

                </tr>

            </thead>

            <tbody>

            <?php

            $i=1;

            $q=mysqli_query($conn,"
                SELECT *
                FROM mail_logs
                ORDER BY id DESC
                LIMIT 10
            ");

            while($row=mysqli_fetch_assoc($q)){

            ?>

                <tr>

                    <td><?=$i++?></td>

                    <td><?=$row['subject']?></td>

                    <td><?=$row['email']?></td>

                    <td>

                    <?php

                    if(strpos($row['status'],'Success')===0){

                        echo '<span class="badge bg-success">Success</span>';

                    }else{

                        echo '<span class="badge bg-danger">Failed</span>';

                    }

                    ?>

                    </td>

                    <td>
<?php
$dt = new DateTime($row['date_time'], new DateTimeZone('UTC'));
$dt->setTimezone(new DateTimeZone('Asia/Kolkata'));
echo $dt->format("d M Y h:i A");
?>
</td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>


<!-- ==========================================
MAIL COMPOSER
========================================== -->

<ul class="nav nav-pills mb-4">

<li class="nav-item">

<button
class="nav-link active"
data-bs-toggle="pill"
data-bs-target="#singleMail">

📧 Single Mail

</button>

</li>

<li class="nav-item ms-2">

<button
class="nav-link"
data-bs-toggle="pill"
data-bs-target="#bulkMail">

📨 Bulk Mail

</button>

</li>

</ul>

<div class="tab-content">

<!-- ==========================================
SINGLE MAIL
========================================== -->

<div class="tab-pane fade show active"
id="singleMail">

<div class="card shadow border-0">

<div class="card-header bg-primary text-white">

📧 Send Single Email

</div>

<div class="card-body">

<form
action="send-single.php"
method="post"
enctype="multipart/form-data">

<div class="row">

<div class="col-md-6 mb-3">

<label class="fw-bold">

Recipient Email

</label>

<input
type="email"
name="single_email"
class="form-control"
placeholder="example@gmail.com"
required>

</div>

<div class="col-md-6 mb-3">

<label class="fw-bold">

Subject

</label>

<input
type="text"
name="subject"
class="form-control"
placeholder="Enter Subject"
required>

</div>

</div>


<div class="mb-3">

<label class="fw-bold">

Message

</label>

<textarea
id="editor_single"
name="message">

</textarea>

</div>


<div class="row">

<div class="col-md-6">

<label class="fw-bold">

Attachment

</label>

<input
type="file"
name="attachment"
class="form-control">

</div>

<div class="col-md-6 d-flex align-items-end">

<button
type="submit"
class="btn btn-primary w-100">

<i class="fa fa-paper-plane"></i>

Send Email

</button>

</div>

</div>

</form>

</div>

</div>

</div>


<!-- ==========================================
BULK MAIL START
========================================== -->

<div class="tab-pane fade"
id="bulkMail">

<div class="card shadow border-0">

<div class="card-header bg-success text-white">

📨 Send Bulk Email

</div>

<div class="card-body">

<form
method="POST"
action="send.php"
enctype="multipart/form-data">
<!-- ===========================
Category
=========================== -->

<div class="row">

<div class="col-md-6 mb-3">

<label class="fw-bold">

Select Category

</label>

<select name="type" class="form-select" required>

<option value="">-- Select Category --</option>

<optgroup label="Members">

<option value="all_members">All Members</option>
<option value="active_members">Active Members</option>
<option value="unpaid_members">Unpaid Members</option>
<option value="suspended_members">Suspended Members</option>
<option value="expired_members">Expired Members</option>
<option value="valid_2025">Valid Till 2025</option>

</optgroup>

<optgroup label="Employee">

<option value="all_employee">All Employee</option>
<option value="paid_employee">Paid Employee</option>
<option value="unpaid_employee">Unpaid Employee</option>

</optgroup>

<optgroup label="Volunteer">

<option value="all_volunteer">All Volunteer</option>
<option value="paid_volunteer">Paid Volunteer</option>
<option value="unpaid_volunteer">Unpaid Volunteer</option>

</optgroup>

<optgroup label="Internship">

<option value="all_internship">All Internship</option>
<option value="paid_internship">Paid Internship</option>
<option value="unpaid_internship">Unpaid Internship</option>

</optgroup>

</select>

</div>


<div class="col-md-6 mb-3">

<label class="fw-bold">

Email Template

</label>

<select
id="templateSelect"
class="form-select">

<option value="">-- Select Template --</option>

<?php

$tp=mysqli_query($conn,"
SELECT id,template_name
FROM email_templates
ORDER BY id DESC
");

while($t=mysqli_fetch_assoc($tp)){

?>

<option value="<?=$t['id']?>">

<?=$t['template_name']?>

</option>

<?php } ?>

</select>

</div>

</div>


<!-- Subject -->

<div class="mb-3">

<label class="fw-bold">

Subject

</label>

<input
type="text"
name="subject"
id="bulkSubject"
class="form-control"
required>

</div>


<!-- Editor -->

<div class="mb-3">

<label class="fw-bold">

Email Message

</label>

<textarea
id="editor_bulk"
name="message"
rows="10">

</textarea>

</div>


<!-- Variables -->

<div class="alert alert-primary">

<b>

Available Variables

</b>

<hr>

<div class="row">

<div class="col-md-4">

{{name}}<br>

{{first_name}}<br>

{{last_name}}

</div>

<div class="col-md-4">

{{member_id}}<br>

{{email}}<br>

{{designation}}

</div>

<div class="col-md-4">

{{mobile}}<br>

{{joining_date}}<br>

{{validity_date}}

</div>

</div>

</div>


<!-- Attachment -->

<div class="mb-3">

<label class="fw-bold">

Attachment

</label>

<input
type="file"
name="attachment"
class="form-control">

</div>


<div class="row">

<div class="col-md-6">

<button
type="button"
class="btn btn-secondary w-100"
onclick="previewBulk()">

👁 Preview Email

</button>

</div>

<div class="col-md-6">

<div class="input-group">

<input
type="email"
id="bulkTestEmail"
class="form-control"
placeholder="Enter Test Email">

<button
type="button"
class="btn btn-warning"
onclick="sendBulkTestMail()">

📧 Test Mail

</button>

</div>

</div>

</div>

<hr>

<div class="text-center">

<button
type="submit"
class="btn btn-success btn-lg px-5">

<i class="fa fa-paper-plane"></i>

Send Bulk Mail

</button>

</div>

</form>

</div>

</div>

</div>

</div>


<!-- Preview Modal -->

<div class="modal fade"
id="previewModal">

<div class="modal-dialog modal-xl modal-dialog-scrollable">

<div class="modal-content">

<div class="modal-header bg-primary text-white">

<h5>

📧 Email Preview

</h5>

<button
class="btn-close btn-close-white"
data-bs-dismiss="modal">

</button>

</div>

<div
class="modal-body"
id="previewBody">

</div>

</div>

</div>

</div>
<!-- ==========================================
Progress Modal
========================================== -->

<div class="modal fade" id="sendingModal" tabindex="-1">

<div class="modal-dialog modal-sm modal-dialog-centered">

<div class="modal-content">

<div class="modal-header bg-success text-white">

<h5 class="modal-title">
Sending Emails
</h5>

</div>

<div class="modal-body text-center">

<div class="spinner-border text-primary mb-3"></div>

<h5 id="progressText">
Preparing...
</h5>

<div class="progress">

<div id="mailProgress"
class="progress-bar progress-bar-striped progress-bar-animated"
style="width:0%">

0%

</div>

</div>

</div>

</div>

</div>

</div>


<!-- Bootstrap -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- CKEditor -->

<script src="https://cdn.jsdelivr.net/npm/@ckeditor/ckeditor5-build-classic@41.4.2/build/ckeditor.js"></script>

<script>

let editorSingle;
let editorBulk;


/* =============================
Load Editors
============================= */

document.addEventListener("DOMContentLoaded",()=>{

ClassicEditor

.create(document.querySelector("#editor_single"))

.then(e=>{

editorSingle=e;

})

.catch(console.error);


ClassicEditor

.create(document.querySelector("#editor_bulk"))

.then(e=>{

editorBulk=e;

bindTemplateLoader();

loadDraft();

})

.catch(console.error);

});


/* =============================
Template Loader
============================= */

function bindTemplateLoader(){

let tpl=document.getElementById("templateSelect");

if(!tpl) return;

tpl.onchange=function(){

let id=this.value;

if(id=="") return;

fetch("template-load.php?id="+id)

.then(r=>r.json())

.then(d=>{

document.getElementById("bulkSubject").value=d.subject;

editorBulk.setData(d.message);

});

};

}


/* =============================
Preview
============================= */

function previewBulk(){

if(!editorBulk) return;

let html=editorBulk.getData();

let vars={

name:"Test User",

first_name:"Test",

last_name:"User",

member_id:"CRIAI0001",

designation:"Member",

email:"demo@gmail.com",

mobile:"9999999999",

joining_date:"01 Jan 2026",

validity_date:"31 Dec 2026"

};

Object.keys(vars).forEach(function(k){

html=html.replace(

new RegExp("{{"+k+"}}","g"),

vars[k]

);

});

document.getElementById("previewBody").innerHTML=html;

new bootstrap.Modal(

document.getElementById("previewModal")

).show();

}


/* =============================
Test Mail
============================= */

function sendBulkTestMail(){

let fd=new FormData();

fd.append(

"email",

document.getElementById("bulkTestEmail").value

);

fd.append(

"subject",

document.getElementById("bulkSubject").value

);

fd.append(

"message",

editorBulk.getData()

);

fetch("test-mail.php",{

method:"POST",

body:fd

})

.then(r=>r.text())

.then(msg=>{

alert(msg);

});

}


/* =============================
Auto Draft
============================= */

setInterval(function(){

if(editorBulk){

localStorage.setItem(

"bulkmailDraft",

editorBulk.getData()

);

}

},8000);


function loadDraft(){

let d=localStorage.getItem(

"bulkmailDraft"

);

if(d && editorBulk){

editorBulk.setData(d);

}

}


/* =============================
Progress
============================= */

document.querySelectorAll("form").forEach(function(f){

f.addEventListener("submit",function(){

let m=new bootstrap.Modal(

document.getElementById("sendingModal")

);

m.show();

let p=0;

let t=setInterval(function(){

p+=5;

document.getElementById("mailProgress").style.width=p+"%";

document.getElementById("mailProgress").innerHTML=p+"%";

document.getElementById("progressText").innerHTML="Sending "+p+"%";

if(p>=100){

clearInterval(t);

}

},150);

});

});

</script>


<style>

.template-card{

cursor:pointer;

transition:.35s;

border-radius:14px;

}

.template-card:hover{

transform:translateY(-8px);

box-shadow:0 15px 35px rgba(0,0,0,.18);

}

.ck-editor__editable{

min-height:320px;

}

.progress{

height:22px;

}

</style>

<?php
include 'includes/footer.php';
?>