<?php
session_start();

require '../includes/sheets.php';

const DEBUG = true;

$error = '';
$email = '';

/* Handle the form when it is submitted */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = strtolower(trim($_POST['email'] ?? ''));   // lowercase, same as register.php
    $password = $_POST['password'] ?? '';

    try {
        /* 1. Look for an account with this email */
        $rows = sheets('select', 'accounts', [], ['email' => $email]);

        if (!is_array($rows)) {
            throw new Exception('Bad reply from Google Sheets.');
        }

        $account = $rows[0] ?? null;   // null if no account was found

        /* 2. If the account exists AND the password matches its hash, sign the user in */
        if ($account && password_verify($password, (string)$account['password'])) {
            session_regenerate_id(true);              // new session id after login
            $_SESSION['user'] = $account['email'];    // remember who is signed in
            header('Location: ../Dashboard/dashboard.php');   // go to the dashboard
            exit;
        }

        /* Same message for "no such email" and "wrong password" */
        $error = 'Incorrect email or password. Please try again.';
    } catch (Exception $ex) {
        $error = 'Could not reach the account database. Please try again later.';
        if (DEBUG) {
            $error .= ' [' . $ex->getMessage() . ']';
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
        <a href="../Register/register.php">Don't have an account?</a>
      <button class="lg-btn" type="button">Register</button>

    </form>
  </main>

</body>
</html>