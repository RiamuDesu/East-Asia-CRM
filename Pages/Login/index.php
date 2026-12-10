<?php
/* ==========================================================
   login.php – Sign-in page
   Checks the email and password against the `accounts` table
   in the `prototype_thesis` MySQL database.

   Expected table (column names can be changed in the SQL below):
     accounts( email VARCHAR(255), password VARCHAR(255) )
   `password` must hold a hash made with PHP's password_hash(),
   never the plain-text password.
   ========================================================== */
session_start();

/* Database settings – change these to match your server (XAMPP defaults shown) */
const DB_HOST = 'localhost';
const DB_NAME = 'prototype_thesis';
const DB_USER = 'root';
const DB_PASS = '';

$error = '';
$email = '';

/* Handle the form when it is submitted */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    try 
    {
      /* 1. Connect to the database */
      $db = new PDO(
          'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
          DB_USER,
          DB_PASS,
          [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
      );

      /* 2. Look for an account with this email.
            The ? is a placeholder, so typed text can never change the SQL (prevents SQL injection) */
      $query = $db->prepare('SELECT email, password FROM accounts WHERE email = ? LIMIT 1');
      $query->execute([$email]);
      $account = $query->fetch(PDO::FETCH_ASSOC);   // false if no account was found
      /* 3. If the account exists AND the password matches its hash, sign the user in */
      if ($account && password_verify($password, $account['password'])) {
          session_regenerate_id(true);              // new session id after login
          $_SESSION['user'] = $account['email'];    // remember who is signed in
          header('Location: ../Dashboard/dashboard.php');   // go to the dashboard
          exit;
      }
      /* Same message for "no such email" and "wrong password" so attackers learn nothing */
      $error = 'Incorrect email or password. Please try again.';
    } catch (PDOException $ex) {
      $error = 'Could not connect to the database. Please try again later.';
    }
}

/* Small helper: escape text before printing it in HTML */
function e(string $text): string
{
  return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sign in – Sales Workspace</title>
  <link rel="stylesheet" href="login.css">
</head>
<body>

  <!-- Left: navy brand panel (hidden on small screens) -->
  <section class="lg-brand">
    <div class="lg-logo"><small>COMPANY LOGO</small><strong>East Asia Technologies</strong></div>
    <div>
      <small class="lg-eyebrow">SALES WORKSPACE</small>
      <h1>Every quote, tender and client in one place.</h1>
      <p>Track your pipeline, follow up on RFQs and keep your team in sync.</p>
    </div>
    <small class="lg-copy">© 2026 East Asia Technologies</small>
  </section>

  <!-- Right: sign-in form -->
  <main class="lg-form-side">
    <form class="lg-card" method="post" action="index.php">
      <h2>Welcome back</h2>
      <p class="lg-sub">Sign in to your sales workspace.</p>

      <?php if ($error): ?>
        <div class="lg-error" role="alert"><?= e($error) ?></div>
      <?php endif; ?>

      <label for="email">Email</label>
      <input id="email" name="email" type="email" placeholder="you@company.com"
             value="<?= e($email) ?>" required autofocus>

      <label for="password">Password</label>
      <input id="password" name="password" type="password" placeholder="Enter your password" required>

      <div class="lg-row">
        <label class="lg-check"><input type="checkbox" name="remember"> Remember me</label>
        <a href="#">Forgot password?</a>
      </div>

      <button class="lg-btn" type="submit">Sign in</button>
        <br><br>
        <a href="..\Register\register.php">Don't have an account?</a>
      <button class="lg-btn" type="button">Register</button>

    </form>
  </main>

</body>
</html>
