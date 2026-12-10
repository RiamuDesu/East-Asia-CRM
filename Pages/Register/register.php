<?php
/* ==========================================================
   register.php – Create-account page
   Saves a new row in the `accounts` table of the
   `prototype_thesis` database (columns: email, password).
   The password is stored as a hash, never as plain text.
   ========================================================== */

/* Database settings – the same as in login.php */
const DB_HOST = 'localhost';
const DB_PORT = '3306';
const DB_NAME = 'prototype_thesis';
const DB_USER = 'root';
const DB_PASS = '';

/* Show the real database error on the page while you set things up.
   Set to false before sharing the site. */
const DEBUG = true;

$error = '';
$email = '';

/* Handle the form when it is submitted */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';

    /* 1. Check what the user typed */
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 8) {
        $error = 'Your password must be at least 8 characters long.';
    } elseif ($password !== $confirm) {
        $error = 'The two passwords do not match.';
    } else {
        try {
            /* 2. Connect to the database */
            $db = new PDO(
                'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                DB_USER,
                DB_PASS,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );

            /* 3. Is this email already registered? (the ? keeps typed text out of the SQL) */
            $check = $db->prepare('SELECT email FROM accounts WHERE email = ? LIMIT 1');
            $check->execute([$email]);

            if ($check->fetch()) {
                $error = 'An account with this email already exists.';
            } else {
                /* 4. Save the new account with a hashed password */
                $hash   = password_hash($password, PASSWORD_DEFAULT);
                $insert = $db->prepare('INSERT INTO accounts (email, password) VALUES (?, ?)');
                $insert->execute([$email, $hash]);

                header('Location: ..\Login\index.php');   // back to the login page
                exit;
            }
        } catch (PDOException $ex) {
            $error = 'Something went wrong with the database. Please try again later.';
            if (DEBUG) {
                $error .= ' [' . $ex->getMessage() . ']';
            }
        }
    }
}

/* Small helper: escape text before printing it in HTML */
function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Create account – Sales Workspace</title>
    <link rel="stylesheet" href="register.css">
  </head>

  <body>

    <!-- Left: navy brand panel (hidden on small screens) -->
    <section class="lg-brand">
      <div class="lg-logo"><small>COMPANY LOGO</small><strong>East Asia Technologies</strong></div>
      <div>
        <small class="lg-eyebrow">SALES WORKSPACE</small>
        <h1>Create your account to get started.</h1>
        <p>Track your pipeline, follow up on RFQs and keep your team in sync.</p>
      </div>
      <small class="lg-copy">© 2026 East Asia Technologies</small>
    </section>

    <!-- Right: registration form -->
    <main class="lg-form-side">
      <form class="lg-card" method="post" action="register.php">
        <h2>Create account</h2>
        <p class="lg-sub">Register with your work email.</p>

        <?php if ($error): ?>
          <div class="lg-error" role="alert"><?= e($error) ?></div>
        <?php endif; ?>

        <label for="email">Email</label>
        <input id="email" name="email" type="email" placeholder="you@company.com"
               value="<?= e($email) ?>" required autofocus>

        <label for="password">Password</label>
        <input id="password" name="password" type="password" placeholder="At least 8 characters" required>

        <label for="confirm">Confirm password</label>
        <input id="confirm" name="confirm" type="password" placeholder="Type the password again" required>

        <button class="lg-btn" type="submit">Create account</button>

        <p class="lg-switch">Already have an account? <a href="..\Login\login.php">Sign in</a></p>
      </form>
    </main>

  </body>
</html>