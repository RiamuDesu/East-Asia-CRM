<?php
require '..\includes\sheets.php';   // adjust the path if sheets.php is in another folder

const DEBUG = true;

$error = '';
$email = '';

/* Handle the form when it is submitted */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';

    /* Check what the user typed */
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 8) {
        $error = 'Your password must be at least 8 characters long.';
    } elseif ($password !== $confirm) {
        $error = 'The two passwords do not match.';
    } else {
        try {
            /* Is this email already registered? */
            $existing = sheets('select', 'accounts', [], ['email' => $email]);

            if (!is_array($existing)) {
                throw new Exception('Bad reply from Google Sheets while checking the email.');
            }

            if (!empty($existing)) {
                $error = 'An account with this email already exists.';
            } else {
                /* Save the new account with a hashed password */
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $res  = sheets('insert', 'accounts', [
                    'email'    => $email,
                    'password' => $hash,
                ]);

                if (empty($res['ok'])) {
                    throw new Exception('Sheet insert failed: ' . json_encode($res));
                }

                header('Location: ../Login/index.php');   // back to the login page
                exit;
            }
        } catch (Exception $ex) {
            $error = 'Something went wrong saving your account. Please try again later.';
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

        <p class="lg-switch">Already have an account? <a href="../Login/index.php">Sign in</a></p>
      </form>
    </main>

  </body>
</html>