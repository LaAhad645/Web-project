<?php
require "auth.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$userId  = $_SESSION["user_id"];
$message = "";
$saved   = false;

if ($_SERVER["REQUEST_METHOD"] === "POST" && postText("action") === "cancel_booking") {
    $bookingId = (int) postText("booking_id");
    $stmt = mysqli_prepare($conn, "UPDATE bookings SET status = 'cancelled' WHERE id = ? AND user_id = ? AND status IN ('pending', 'confirmed')");
    mysqli_stmt_bind_param($stmt, "ii", $bookingId, $userId);
    mysqli_stmt_execute($stmt);
    header("Location: account.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name  = postText("name");
    $email = postText("email");
    $room  = postText("room");

    $message = checkProfile($name, $email, $room);

    if ($message === "") {
        try {
            $stmt = mysqli_prepare($conn, "UPDATE users SET name = ?, email = ?, room_pref = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "sssi", $name, $email, $room, $userId);
            mysqli_stmt_execute($stmt);
            $_SESSION["user_name"] = $name;
            $saved = true;
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() == 1062) {
                $message = "Another account already uses this email.";
            } else {
                $message = "Something went wrong. Please try again.";
            }
        }
    }
}

$stmt = mysqli_prepare($conn, "SELECT name, email, room_pref FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $userId);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$user) {
    session_destroy();
    header("Location: login.php");
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT b.id, b.check_in, b.check_out, b.status, r.type FROM bookings b JOIN rooms r ON r.id = b.room_id WHERE b.user_id = ? ORDER BY b.check_in DESC");
mysqli_stmt_bind_param($stmt, "i", $userId);
mysqli_stmt_execute($stmt);
$myBookings = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);

$roomNames = ["standard" => "room.standard", "deluxe" => "room.deluxe", "family" => "room.family", "penthouse" => "room.penthouse"];
$roomLabels = ["standard" => "Standard Room", "deluxe" => "Deluxe Suite", "family" => "Family Room", "penthouse" => "Penthouse"];
$statusLabels = ["pending" => ["Pending", "admin.statusPending"], "confirmed" => ["Confirmed", "account.statusConfirmed"], "rejected" => ["Rejected", ""], "cancelled" => ["Cancelled", ""]];
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title data-i18n="title.account">Account - Grand Hotel</title>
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
  </script>
  <link rel="stylesheet" href="css/tokens.css">
  <link rel="stylesheet" href="css/base.css">
  <link rel="stylesheet" href="css/components.css">
</head>

<body>
  <header class="navbar">
    <div class=" navbar-inner">
      <a class="brand" style="margin-inline-start: 20px;" href="index.html" aria-label="Grand Hotel"><img
          src="images/logo.svg" alt="Grand Hotel"></a>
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
              <a class="dropdown-item" href="checkout.php" data-i18n="nav.checkout">Checkout</a>
              <a class="dropdown-item active" href="account.php" data-i18n="nav.account">Account</a>
              <a class="dropdown-item" href="admin.php" data-i18n="nav.admin">Admin</a>
            </div>
          </li>
        </ul>
      </nav>
      <div class="nav-actions">
        <button type="button" class="btn" id="lang-toggle">العربية</button>
        <button type="button" class="btn" id="theme-toggle">Dark Mode</button>
        <a href="account.php" class="nav-pfp active" style="margin-inline-end: 20px;" title="Account"
          aria-label="Account">
          <img src="images/default-pfp.svg" alt="Profile">
        </a>
      </div>
    </div>
  </header>

  <main class="page-main">
    <div>
      <h1 data-i18n="account.title" style="text-align: center;">My Account</h1>
      <p class="text-muted" style="text-align: center;" data-i18n="account.subtitle">Manage your profile and upcoming
        hotel stays.</p>
    </div>

    <div class="grid grid-2 section" style="padding: 30px;">
      <section class="card shape-leaf">
        <h2 style="margin-bottom: 16px;" data-i18n="account.profileTitle">Profile Details</h2>
        <form class="form" action="account.php" method="post">
          <div class="field">
            <label for="profile-name" data-i18n="checkout.fullName">Full Name</label>
            <input class="input" id="profile-name" name="name" type="text" value="<?php echo htmlspecialchars($user["name"]); ?>" required>
          </div>
          <div class="field">
            <label for="profile-email" data-i18n="checkout.email">Email</label>
            <input class="input" id="profile-email" name="email" type="email" value="<?php echo htmlspecialchars($user["email"]); ?>" required>
          </div>
          <div class="field">
            <label for="profile-room" data-i18n="signup.roomPrefLabel">Preferred Room</label>
            <select class="select" id="profile-room" name="room">
              <option value="standard" <?php if ($user["room_pref"] === "standard") echo "selected"; ?> data-i18n="room.standard">Standard Room</option>
              <option value="deluxe" <?php if ($user["room_pref"] === "deluxe") echo "selected"; ?> data-i18n="room.deluxe">Deluxe Suite</option>
              <option value="penthouse" <?php if ($user["room_pref"] === "penthouse") echo "selected"; ?> data-i18n="room.penthouse">Penthouse</option>
            </select>
          </div>
          <div style="display: flex; gap: 12px; flex-wrap: wrap;">
            <button type="submit" class="btn btn-primary" data-i18n="account.saveProfile">Save Profile</button>
            <a href="logout.php" class="btn">Log Out</a>
          </div>
        </form>
        <?php if ($saved) { ?>
          <div class="notice show" data-i18n="account.savedNotice">Profile changes saved.</div>
        <?php } ?>
        <?php if ($message !== "") { ?>
          <div class="notice show"><?php echo htmlspecialchars($message); ?></div>
        <?php } ?>
      </section>

      <section class="card shape-arch">
        <h2 style="margin-bottom: 16px;" data-i18n="account.bookingsTitle">My Bookings</h2>
        <div class="table-wrap">
          <table class="table">
            <thead>
              <tr>
                <th data-i18n="account.colId">ID</th>
                <th data-i18n="account.colRoom">Room</th>
                <th data-i18n="account.colDates">Dates</th>
                <th data-i18n="account.colStatus">Status</th>
                <th data-i18n="account.colAction">Action</th>
              </tr>
            </thead>
            <tbody>
              <?php if (count($myBookings) === 0) { ?>
                <tr>
                  <td colspan="5" class="text-muted">You have no bookings yet. <a href="checkout.php">Book a room</a></td>
                </tr>
              <?php } ?>
              <?php foreach ($myBookings as $b) { $st = $statusLabels[$b["status"]] ?? [$b["status"], ""]; ?>
                <tr>
                  <td>#<?php echo (int) $b["id"]; ?></td>
                  <td data-i18n="<?php echo $roomNames[$b["type"]] ?? ""; ?>"><?php echo htmlspecialchars($roomLabels[$b["type"]] ?? $b["type"]); ?></td>
                  <td><?php echo date("M j", strtotime($b["check_in"])) . " - " . date("M j", strtotime($b["check_out"])); ?></td>
                  <td><span class="badge"<?php echo $st[1] !== "" ? ' data-i18n="' . $st[1] . '"' : ""; ?>><?php echo $st[0]; ?></span></td>
                  <td>
                    <?php if ($b["status"] === "pending" || $b["status"] === "confirmed") { ?>
                      <form method="post" action="account.php" onsubmit="return confirm('Cancel booking #<?php echo (int) $b["id"]; ?>?');">
                        <input type="hidden" name="action" value="cancel_booking">
                        <input type="hidden" name="booking_id" value="<?php echo (int) $b["id"]; ?>">
                        <button type="submit" class="btn" data-i18n="account.cancel">Cancel</button>
                      </form>
                    <?php } else { ?>
                      <span class="text-muted">-</span>
                    <?php } ?>
                  </td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </section>
    </div>
  </main>

  <footer class="footer" data-i18n="footer.copy">
    Grand Hotel &copy; 2026
  </footer>

  <script src="js/i18n.js"></script>
  <script src="js/main.js"></script>
</body>

</html>