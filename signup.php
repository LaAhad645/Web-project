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

$title = "Sign Up - Grand Hotel";
$titleKey = "title.signup";
$bodyClass = "auth-page";
$curtain = "left";
include "header.php";
?>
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
              <?php roomOptions(postText("SU_room")); ?>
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

<?php include "footer.php"; ?>
