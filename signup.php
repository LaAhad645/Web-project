<?php
require "auth.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name     = postText("SU_name");
    $email    = postText("SU_email");
    $password = postText("SU_password", false);
    $room     = postText("SU_room");

    $message = checkProfile($name, $email, $room);
    if ($message === "" && $password === "") {
        $message = "Please fill in all the fields.";
    }

    if ($message === "") {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        try {
            $stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, password, room_pref) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $hash, $room);
            mysqli_stmt_execute($stmt);

            $newUser = ["id" => mysqli_insert_id($conn), "name" => $name, "role" => "user", "password" => $hash];
            loginUser($conn, $newUser, false);
            header("Location: account.php");
            exit;
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() == 1062) {
                $message = "An account with this email already exists.";
            } else {
                $message = "Something went wrong. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title data-i18n="title.signup">Sign Up - Grand Hotel</title>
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
    <div class="curtain curtain--left" id="curtain" aria-hidden="true"></div>

    <header class="navbar">
      <div class=" navbar-inner">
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
          <li><a class="nav-link" href="login.php" data-i18n="nav.login">Log In</a></li>
          <li><a class="nav-link active" href="signup.php" data-i18n="nav.signup">Sign Up</a></li> -->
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

    <main class="main-auth">
      <section class="card auth-card">
        <div class="auth-header">
          <div class="auth-circle" aria-hidden="true">G</div>
          <h1 data-i18n="signup.title">Sign Up</h1>
          <p data-i18n="signup.subtitle">Create your Grand Hotel account</p>
        </div>

        <form class="form" action="" method="post">
          <div class="field">
            <label for="name" data-i18n="signup.nameLabel">Name</label>
            <input class="input" type="text" id="name" name="SU_name" placeholder="Your full name"
              data-i18n-placeholder="signup.namePlaceholder" required>
          </div>

          <div class="field">
            <label for="email" data-i18n="signup.emailLabel">Email</label>
            <input class="input" type="email" id="email" name="SU_email" placeholder="you@example.com"
              data-i18n-placeholder="signup.emailPlaceholder" required>
          </div>

          <div class="field">
            <label for="password" data-i18n="signup.passwordLabel">Password</label>
            <input class="input" type="password" id="password" name="SU_password" placeholder="Create a password"
              data-i18n-placeholder="signup.passwordPlaceholder" required>
          </div>

          <div class="field">
            <label for="room-pref" data-i18n="signup.roomPrefLabel">Preferred Room Type</label>
            <select class="select" id="room-pref" name="SU_room">
              <option value="standard" data-i18n="room.standard">Standard Room</option>
              <option value="deluxe" data-i18n="room.deluxe">Deluxe Suite</option>
              <option value="penthouse" data-i18n="room.penthouse">Penthouse</option>
            </select>
          </div>

          <div class="auth-actions">
            <button type="submit" class="btn btn-primary btn-block" data-i18n="signup.submit">Sign Up</button>
            <button type="button" class="btn btn-block" data-curtain-link="login.php" data-i18n="signup.switch">Already
              have an account? Log
              in</button>
          </div>
        </form>

        <?php if ($message !== "") { ?>
          <div class="notice show"><?php echo htmlspecialchars($message); ?></div>
        <?php } ?>
      </section>

      <aside class="auth-side">
        <span class="badge" data-i18n="brand">Grand Hotel</span>
        <ul class="auth-highlights">
          <li data-i18n="auth.point1">Luxury suites with panoramic city views</li>
          <li data-i18n="auth.point2">24/7 concierge &amp; gourmet room service</li>
          <li data-i18n="auth.point3">Heated rooftop pool, spa &amp; fitness club</li>
        </ul>
      </aside>
    </main>

    <footer class="footer" data-i18n="footer.copy">
      Grand Hotel &copy; 2026
    </footer>

    <script src="js/i18n.js"></script>
    <script src="js/main.js"></script>
  </body>

</html>