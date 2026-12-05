<?php
// Server-side validation + formatted output
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('<div class="alert">Invalid request.</div>');
}

function clean($v) { return htmlspecialchars(trim($v ?? ''), ENT_QUOTES, 'UTF-8'); }

$name      = clean($_POST['name'] ?? '');
$email     = trim($_POST['email'] ?? '');
$phone     = trim($_POST['phone'] ?? '');
$dob       = trim($_POST['dob'] ?? '');
$gender    = clean($_POST['gender'] ?? '');
$course    = clean($_POST['course'] ?? '');
$address   = nl2br(clean($_POST['address'] ?? ''));
$interests = isset($_POST['interests']) && is_array($_POST['interests']) ? $_POST['interests'] : [];

$errors = [];
if (strlen($name) < 3)                                   $errors[] = 'Invalid name.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL))          $errors[] = 'Invalid email.';
if (!preg_match('/^[6-9][0-9]{9}$/', $phone))            $errors[] = 'Invalid phone number.';
if (!strtotime($dob))                                    $errors[] = 'Invalid date of birth.';
if (!in_array($gender, ['Male', 'Female', 'Other']))     $errors[] = 'Select a gender.';
if ($course === '')                                      $errors[] = 'Select a course.';
if (count($interests) === 0)                             $errors[] = 'Select at least one interest.';
if (strlen(strip_tags($address)) < 10)                   $errors[] = 'Address too short.';

if ($errors) {
    echo '<div class="alert"><strong>Please fix:</strong><ul>';
    foreach ($errors as $e) echo '<li>' . $e . '</li>';
    echo '</ul></div>';
    exit;
}

date_default_timezone_set('Asia/Kolkata');
$refNo   = 'REG' . date('Ymd') . '-' . strtoupper(substr(md5($email . microtime()), 0, 6));
$dobFmt  = date('d F Y', strtotime($dob));
$age     = (new DateTime($dob))->diff(new DateTime())->y;
$now     = date('d M Y, h:i A');
$badges  = '';
foreach ($interests as $i) $badges .= '<span class="badge">' . clean($i) . '</span>';
$email   = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
$phone   = htmlspecialchars($phone, ENT_QUOTES, 'UTF-8');
?>
<div class="card">
  <h2>&#10004; Registration Successful</h2>
  <p class="ref">Reference No: <strong><?= $refNo ?></strong> &nbsp;|&nbsp; Submitted on: <?= $now ?></p>
  <table>
    <tr><th>Full Name</th><td><?= $name ?></td></tr>
    <tr><th>Email</th><td><?= $email ?></td></tr>
    <tr><th>Phone</th><td><?= $phone ?></td></tr>
    <tr><th>Date of Birth</th><td><?= $dobFmt ?> (Age: <?= $age ?>)</td></tr>
    <tr><th>Gender</th><td><?= $gender ?></td></tr>
    <tr><th>Course Applied</th><td><?= $course ?></td></tr>
    <tr><th>Interests</th><td><?= $badges ?></td></tr>
    <tr><th>Address</th><td><?= $address ?></td></tr>
  </table>
  <button id="printBtn" class="no-print">Print</button>
</div>
