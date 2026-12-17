<?php
require "auth.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = postText("username");
    $password = postText("password", false);
    $remember = isset($_POST["remember"]);

    $stmt = mysqli_prepare($conn, "SELECT id, name, password, role FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user   = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user["password"])) {
        loginUser($conn, $user, $remember);
        if ($user["role"] === "admin") {
            header("Location: admin.php");
        } else {
            header("Location: account.php");
        }
        exit;
    } else {
        $message = "Wrong email or password.";
    }
}

$title = "Log In - Grand Hotel";
$titleKey = "title.login";
$bodyClass = "auth-page";
$curtain = "right";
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
          <h1 data-i18n="login.title">Log In</h1>
          <p data-i18n="login.subtitle">Welcome back to Grand Hotel</p>
        </div>

        <form class="form" action="" method="post">
          <div class="field">
            <label for="id" data-i18n="login.usernameLabel">Username or email</label>
            <input class="input" id="id" name="username" type="text" placeholder="you@example.com"
              data-i18n-placeholder="login.usernamePlaceholder" required>
          </div>

          <div class="field">
            <label for="passw" data-i18n="login.passwordLabel">Password</label>
            <input class="input" id="passw" name="password" type="password" placeholder="Your password"
              data-i18n-placeholder="login.passwordPlaceholder" required>
          </div>

          <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;">
            <label class="check-field">
              <input type="checkbox" name="remember">
              <span data-i18n="login.remember">Remember me</span>
            </label>
            <a href="forgot.php" class="text-muted" data-i18n="login.forgot">Forgot password?</a>
          </div>

          <div class="auth-actions">
            <button type="submit" class="btn btn-primary btn-block" data-i18n="login.submit">Log In</button>
            <button type="button" class="btn btn-block" data-curtain-link="signup.php" data-i18n="login.switch">Don't
              have an account? Sign
              up</button>
          </div>
        </form>

        <?php if ($message !== "") { ?>
          <div class="notice show"><?php echo htmlspecialchars($message); ?></div>
        <?php } ?>
      </section>
    </main>

<?php include "footer.php"; ?>
