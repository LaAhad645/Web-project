<?php
require "auth.php";

$message = "";
$success = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email       = postText("email");
    $newPassword = postText("new_password", false);

    $user = null;
    if ($email !== "" && $newPassword !== "") {
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    }

    if ($email === "" || $newPassword === "") {
        $message = "Please enter your email and a new password.";
    } elseif (!$user) {
        $message = "No account found with this email. Check the spelling or sign up for a new account.";
    } else {
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn, "UPDATE users SET password = ?, remember_token = NULL WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "si", $hash, $user["id"]);
        mysqli_stmt_execute($stmt);
        $success = true;
        $message = "Your password has been changed. You can now log in with your new password.";
    }
}

$title = "Forgot Password - Grand Hotel";
$bodyClass = "auth-page";
include "header.php";
?>
  <main class="main-auth main-auth--right">
    <aside class="auth-side">
      <span class="badge" data-i18n="brand">Grand Hotel</span>
      <ul class="auth-highlights">
        <li data-i18n="auth.point1">Luxury suites with panoramic city views</li>
        <li data-i18n="auth.point2">24/7 concierge &amp; gourmet room service</li>
        <li data-i18n="auth.point3">Heated rooftop pool, spa &amp; fitness club</li>
      </ul>
    </aside>

    <section class="card auth-card">
      <div class="auth-header">
        <div class="auth-circle" aria-hidden="true">G</div>
        <h1>Forgot Password</h1>
        <p>Enter your email and choose a new password</p>
      </div>

      <form class="form" action="forgot.php" method="post">
        <div class="field">
          <label for="email">Email</label>
          <input class="input" id="email" name="email" type="email" placeholder="you@example.com"
            value="<?php echo htmlspecialchars(postText("email")); ?>" required>
        </div>

        <div class="field">
          <label for="new-password">New password</label>
          <input class="input" id="new-password" name="new_password" type="password" placeholder="Choose a new password" required>
        </div>

        <div class="auth-actions">
          <button type="submit" class="btn btn-primary btn-block">Change Password</button>
          <a href="login.php" class="btn btn-block">Back to Log In</a>
        </div>
      </form>

      <?php if ($message !== "") { ?>
        <div class="notice show"><?php echo htmlspecialchars($message); ?>
          <?php if ($success) { ?> <a href="login.php"><strong>Log In</strong></a><?php } ?>
        </div>
      <?php } ?>
    </section>
  </main>

<?php include "footer.php"; ?>
