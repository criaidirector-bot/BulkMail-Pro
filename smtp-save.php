<?php
session_start();

if (!isset($_SESSION['bulkmail_admin'])) {
    header("Location: login.php");
    exit;
}

include 'includes/auth.php';

/* ==========================
Validate
========================== */

$host      = trim($_POST['smtp_host'] ?? '');
$port      = (int)($_POST['smtp_port'] ?? 465);
$username  = trim($_POST['smtp_username'] ?? '');
$password  = trim($_POST['smtp_password'] ?? '');
$secure    = trim($_POST['smtp_secure'] ?? 'ssl');
$fromEmail = trim($_POST['from_email'] ?? '');
$fromName  = trim($_POST['from_name'] ?? '');

if (
    $host == "" ||
    $username == "" ||
    $password == "" ||
    $fromEmail == "" ||
    $fromName == ""
) {
    echo "<script>
    alert('Please fill all required fields.');
    history.back();
    </script>";
    exit;
}

/* ==========================
Check Existing Record
========================== */

$check = mysqli_query($conn, "SELECT id FROM smtp_settings LIMIT 1");

if ($check && mysqli_num_rows($check) > 0) {

    // UPDATE
    $stmt = mysqli_prepare($conn, "
        UPDATE smtp_settings SET
            smtp_host=?,
            smtp_port=?,
            smtp_username=?,
            smtp_password=?,
            smtp_secure=?,
            from_email=?,
            from_name=?,
            updated_at=NOW()
        WHERE id=?
    ");

    mysqli_stmt_bind_param(
        $stmt,
        "sisssss",
        $host,
        $port,
        $username,
        $password,
        $secure,
        $fromEmail,
        $fromName
    );

} else {

    // INSERT
    $stmt = mysqli_prepare($conn, "
        INSERT INTO smtp_settings
        (
            smtp_host,
            smtp_port,
            smtp_username,
            smtp_password,
            smtp_secure,
            from_email,
            from_name
        )
        VALUES (?,?,?,?,?,?,?)
    ");

   $row=mysqli_fetch_assoc($check);
$id=(int)$row['id'];

mysqli_stmt_bind_param(
    $stmt,
    "sisssssi",
    $host,
    $port,
    $username,
    $password,
    $secure,
    $fromEmail,
    $fromName,
    $id
);
}

/* ==========================
Execute
========================== */

if (mysqli_stmt_execute($stmt)) {

    mysqli_stmt_close($stmt);

    echo "<script>
    alert('SMTP Settings Saved Successfully.');
    window.location='smtp-settings.php';
    </script>";

} else {

    mysqli_stmt_close($stmt);

    echo "<script>
    alert('Database Error:\\n" . mysqli_error($conn) . "');
    history.back();
    </script>";

}
?>