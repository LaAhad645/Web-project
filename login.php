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
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title data-i18n="title.login">Log In - Grand Hotel</title>
  <script>
    try {
      if (localStorage.getItem("theme") === "dark") {
        document.documentElement.setAttribute("data-theme", "dark");
      }
      if (localStorage.getItem("lang") === "ar") {
        document.documentElement.lang = "ar";
        document.documentElement.dir = "rtl";
      }
    } catch (e) { }
    if (location.search.indexOf("curtain=1") !== -1) {
      document.documentElement.classList.add("curtain-start");
    }
  </script>
  <link rel="stylesheet" href="css/tokens.css">
  <link rel="stylesheet" href="css/base.css">
  <link rel="stylesheet" href="css/components.css">
</head>


  <body class="auth-page">
    <div class="curtain curtain--right" id="curtain" aria-hidden="true"></div>
    <!--<div class="container navbar-inner"> -->
    <header class="navbar">
      <div class="navbar-inner">
        <a class="brand" style="margin-inline-start: 20px;" href="index.html" aria-label="Grand Hotel"><img src="images/logo.webp" alt="Grand Hotel"></a>
        <nav aria-label="Main navigation">
          <ul class="nav-links">
            <li class="dropdown" data-dropdown>
              <button type="button" class="btn" data-dropdown-toggle>
                <span data-i18n="nav.explore">Explore</span>
                <span aria-hidden="true">&#9662;</span>
              </button>
              <div class="dropdown-menu">
                <a class="dropdown-item" href="index.html" data-i18n="nav.home">Home</a>
                <a class="dropdown-item" href="rooms.html" data-i18n="nav.rooms">Rooms</a>
                <a class="dropdown-item" href="checkout.html" data-i18n="nav.checkout">Checkout</a>
                <a class="dropdown-item" href="account.php" data-i18n="nav.account">Account</a>
                <a class="dropdown-item" href="admin.php" data-i18n="nav.admin">Admin</a>
              </div>
            </li>
            <!-- <li><a class="nav-link" href="index.html" data-i18n="nav.home">Home</a></li>
          <li><a class="nav-link" href="rooms.html" data-i18n="nav.rooms">Rooms</a></li>
          <li><a class="nav-link" href="account.php" data-i18n="nav.account">Account</a></li>
          <li><a class="nav-link" href="admin.php" data-i18n="nav.admin">Admin</a></li>
          <li><a class="nav-link active" href="login.php" data-i18n="nav.login">Log In</a></li>
          <li><a class="nav-link" href="signup.php" data-i18n="nav.signup">Sign Up</a></li> -->
          </ul>
        </nav>
        <div class="nav-actions">
          <button type="button" class="btn" id="lang-toggle">العربية</button>
          <button type="button" class="btn" id="theme-toggle">Dark Mode</button>
          <a href="account.php" class="nav-pfp" style="margin-inline-end: 20px;" title="Account" aria-label="Account">
            <img src="images/default-pfp.svg" alt="Profile">
          </a>
        </div>
      </div>
    </header>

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

    <footer class="footer">
      <span data-i18n="footer.copy">Grand Hotel &copy; 2026</span>
      <!-- <div class="container" style="text-align: left;">Grand Hotel &copy; 2026</div> -->
    </footer>

    <script src="js/i18n.js"></script>
    <script src="js/main.js"></script>
  </body>

</html>