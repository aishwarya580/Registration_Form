<?php
// process.php
// Simple, safe handling for assignment demo. Use real frameworks for production.

// helper: sanitize a string
function clean($s){
    return htmlspecialchars(trim($s), ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

// collect and sanitize
$first = clean($_POST['first_name'] ?? '');
$last  = clean($_POST['last_name'] ?? '');
$email = clean($_POST['email'] ?? '');
$phone = clean($_POST['phone'] ?? '');
$gender= clean($_POST['gender'] ?? '');
$bio   = clean($_POST['bio'] ?? '');
$courses = [];
if (!empty($_POST['courses']) && is_array($_POST['courses'])) {
    foreach ($_POST['courses'] as $c) $courses[] = clean($c);
}

// basic server-side validation
$errors = [];
if ($first === '') $errors[] = "First name is required.";
if ($last === '') $errors[] = "Last name is required.";
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "A valid email is required.";

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Registration: Result</title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <main class="container">
    <h1>Submission Result</h1>

<?php if (!empty($errors)): ?>
  <div class="outputCard">
    <p style="color:#b00020"><strong>There were errors with your submission:</strong></p>
    <ul>
      <?php foreach($errors as $err): ?>
        <li><?php echo $err; ?></li>
      <?php endforeach; ?>
    </ul>
    <p><a href="index.html">Go back to the form</a></p>
  </div>
<?php else: ?>
  <div class="outputCard">
    <p class="successMsg">Form submitted successfully. Below is the formatted information:</p>

    <div class="kv"><b>Full name:</b><div><?php echo $first . ' ' . $last; ?></div></div>
    <div class="kv"><b>Email:</b><div><?php echo $email; ?></div></div>
    <div class="kv"><b>Phone:</b><div><?php echo $phone ?: 'Not provided'; ?></div></div>
    <div class="kv"><b>Gender:</b><div><?php echo $gender ?: 'Not specified'; ?></div></div>
    <div class="kv"><b>Courses interested in:</b><div><?php echo !empty($courses) ? implode(', ', $courses) : 'None'; ?></div></div>
    <div class="kv"><b>Bio / Note:</b><div><?php echo $bio ?: '—'; ?></div></div>

    <hr/>
    <p style="font-size:0.9rem;color:#444">You can <a href="index.html">submit another response</a> or go back to the form.</p>
  </div>
<?php endif; ?>

  </main>
</body>
</html>