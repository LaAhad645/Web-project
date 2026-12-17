<?php
require "auth.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
if ($_SESSION["role"] !== "admin") {
    header("Location: account.php");
    exit;
}

$roomTypes = [
    "standard"  => ["Standard Room", "room.standard"],
    "deluxe"    => ["Deluxe Suite", "room.deluxe"],
    "family"    => ["Family Room", "room.family"],
    "penthouse" => ["Penthouse", "room.penthouse"],
];
$roomStatuses = [
    "available"      => ["Available", "admin.statusAvailable"],
    "taken"          => ["Taken", ""],
    "out_of_service" => ["Out of service", ""],
];
$bookingStatuses = [
    "pending"   => ["Pending", "admin.statusPending"],
    "confirmed" => ["Confirmed", "account.statusConfirmed"],
    "rejected"  => ["Rejected", ""],
    "cancelled" => ["Cancelled", ""],
];

function h($text)
{
    return htmlspecialchars((string) $text);
}

function i18nAttr($key)
{
    return $key === "" ? "" : ' data-i18n="' . $key . '"';
}

function finish($tab, $type, $text, $extra = "")
{
    $_SESSION["flash"] = ["type" => $type, "text" => $text];
    header("Location: admin.php?tab=" . $tab . $extra);
    exit;
}

function validDate($value)
{
    $date = DateTime::createFromFormat("Y-m-d", $value);
    return $date && $date->format("Y-m-d") === $value;
}

function bookingStatusOf($conn, $id)
{
    $stmt = mysqli_prepare($conn, "SELECT status FROM bookings WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    return $row ? $row["status"] : null;
}

function setBookingStatus($conn, $id, $status)
{
    $stmt = mysqli_prepare($conn, "UPDATE bookings SET status = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "si", $status, $id);
    mysqli_stmt_execute($stmt);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = postText("action");

    if ($action === "update_room") {
        $roomId   = (int) postText("room_id");
        $type     = postText("type");
        $price    = postText("price");
        $capacity = postText("capacity");
        $status   = postText("status");

        if (!isset($roomTypes[$type]) || !isset($roomStatuses[$status])) {
            finish("rooms", "error", "Please choose a room type and status from the list.");
        }
        if (!ctype_digit($price) || (int) $price < 1 || (int) $price > 100000) {
            finish("rooms", "error", "The price must be a whole number between 1 and 100000.");
        }
        if (!ctype_digit($capacity) || (int) $capacity < 1 || (int) $capacity > 20) {
            finish("rooms", "error", "The capacity must be a whole number between 1 and 20.");
        }

        $price    = (int) $price;
        $capacity = (int) $capacity;
        $stmt = mysqli_prepare($conn, "UPDATE rooms SET type = ?, price = ?, capacity = ?, status = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "siisi", $type, $price, $capacity, $status, $roomId);
        mysqli_stmt_execute($stmt);

        if (mysqli_stmt_affected_rows($stmt) === 0) {
            finish("rooms", "info", "Nothing changed.");
        }
        finish("rooms", "success", "Room saved.");
    }

    if ($action === "add_booking") {
        $userId   = (int) postText("user_id");
        $roomId   = (int) postText("room_id");
        $checkIn  = postText("check_in");
        $checkOut = postText("check_out");
        $status   = postText("status");

        if (!in_array($status, ["pending", "confirmed"], true)) {
            finish("bookings", "error", "Please choose Pending or Confirmed.");
        }
        if (!validDate($checkIn) || !validDate($checkOut)) {
            finish("bookings", "error", "Please enter a check-in and a check-out date.");
        }
        if ($checkIn < date("Y-m-d")) {
            finish("bookings", "error", "The check-in date cannot be in the past.");
        }
        if ($checkOut <= $checkIn) {
            finish("bookings", "error", "The check-out date must be after the check-in date.");
        }

        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $userId);
        mysqli_stmt_execute($stmt);
        if (!mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))) {
            finish("bookings", "error", "Please choose a customer from the list.");
        }

        $stmt = mysqli_prepare($conn, "SELECT number, status FROM rooms WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $roomId);
        mysqli_stmt_execute($stmt);
        $room = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        if (!$room) {
            finish("bookings", "error", "Please choose a room from the list.");
        }
        if ($room["status"] !== "available") {
            finish("bookings", "error", "Room " . $room["number"] . " is marked as " . strtolower($roomStatuses[$room["status"]][0]) . ", so it cannot be booked.");
        }

        $stmt = mysqli_prepare($conn, "SELECT id FROM bookings WHERE room_id = ? AND status IN ('pending', 'confirmed') AND check_in < ? AND check_out > ?");
        mysqli_stmt_bind_param($stmt, "iss", $roomId, $checkOut, $checkIn);
        mysqli_stmt_execute($stmt);
        $clash = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        if ($clash) {
            finish("bookings", "error", "Room " . $room["number"] . " is already booked for some of those dates (booking #" . $clash["id"] . ").");
        }

        $stmt = mysqli_prepare($conn, "INSERT INTO bookings (user_id, room_id, check_in, check_out, status) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iisss", $userId, $roomId, $checkIn, $checkOut, $status);
        mysqli_stmt_execute($stmt);
        finish("bookings", "success", "Booking #" . mysqli_insert_id($conn) . " added to room " . $room["number"] . ".");
    }

    if ($action === "approve_booking" || $action === "reject_booking") {
        $bookingId = (int) postText("booking_id");
        if (bookingStatusOf($conn, $bookingId) !== "pending") {
            finish("bookings", "error", "Only pending bookings can be approved or rejected.");
        }
        $approve = $action === "approve_booking";
        setBookingStatus($conn, $bookingId, $approve ? "confirmed" : "rejected");
        finish("bookings", "success", "Booking #" . $bookingId . ($approve ? " approved." : " rejected."));
    }

    if ($action === "cancel_booking") {
        $bookingId = (int) postText("booking_id");
        if (!in_array(bookingStatusOf($conn, $bookingId), ["pending", "confirmed"], true)) {
            finish("bookings", "error", "Only pending or confirmed bookings can be cancelled.");
        }
        setBookingStatus($conn, $bookingId, "cancelled");
        finish("bookings", "success", "Booking #" . $bookingId . " cancelled. The customer was removed from the room.");
    }

    if ($action === "delete_user") {
        $userId = (int) postText("user_id");
        if ($userId === (int) $_SESSION["user_id"]) {
            finish("users", "error", "You cannot delete your own account.");
        }
        $stmt = mysqli_prepare($conn, "DELETE FROM users WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $userId);
        mysqli_stmt_execute($stmt);
        if (mysqli_stmt_affected_rows($stmt) === 0) {
            finish("users", "error", "That user no longer exists.");
        }
        finish("users", "success", "User deleted, along with their bookings.");
    }

    finish("overview", "error", "Unknown action.");
}

$tabs = ["overview", "rooms", "bookings", "users"];
$tab = isset($_GET["tab"]) && in_array($_GET["tab"], $tabs, true) ? $_GET["tab"] : "overview";

$flash = null;
if (isset($_SESSION["flash"])) {
    $flash = $_SESSION["flash"];
    unset($_SESSION["flash"]);
}

$rooms = mysqli_fetch_all(mysqli_query($conn, "SELECT * FROM rooms ORDER BY number"), MYSQLI_ASSOC);

$filter = isset($_GET["status"]) && is_string($_GET["status"]) && isset($bookingStatuses[$_GET["status"]]) ? $_GET["status"] : "all";
$bookingSql = "SELECT b.*, u.name AS guest_name, u.email AS guest_email, r.number AS room_number, r.type AS room_type, r.price AS room_price
               FROM bookings b JOIN users u ON u.id = b.user_id JOIN rooms r ON r.id = b.room_id";
if ($filter !== "all") {
    $stmt = mysqli_prepare($conn, $bookingSql . " WHERE b.status = ? ORDER BY b.check_in DESC, b.id DESC");
    mysqli_stmt_bind_param($stmt, "s", $filter);
} else {
    $stmt = mysqli_prepare($conn, $bookingSql . " ORDER BY b.check_in DESC, b.id DESC");
}
mysqli_stmt_execute($stmt);
$bookings = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);

$search = isset($_GET["q"]) && is_string($_GET["q"]) ? trim($_GET["q"]) : "";
$userSql = "SELECT u.id, u.name, u.email, u.role, COUNT(b.id) AS active_bookings
            FROM users u LEFT JOIN bookings b ON b.user_id = u.id AND b.status IN ('pending', 'confirmed')";
if ($search !== "") {
    $like = "%" . $search . "%";
    $stmt = mysqli_prepare($conn, $userSql . " WHERE u.name LIKE ? OR u.email LIKE ? GROUP BY u.id ORDER BY u.name");
    mysqli_stmt_bind_param($stmt, "ss", $like, $like);
} else {
    $stmt = mysqli_prepare($conn, $userSql . " GROUP BY u.id ORDER BY u.name");
}
mysqli_stmt_execute($stmt);
$users = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);

$allUsers = mysqli_fetch_all(mysqli_query($conn, "SELECT id, name, email FROM users ORDER BY name"), MYSQLI_ASSOC);
$bookableRooms = array_filter($rooms, function ($room) {
    return $room["status"] === "available";
});
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title data-i18n="title.admin">Admin - Grand Hotel</title>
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
  <link rel="stylesheet" href="css/pages/admin.css">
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
              <a class="dropdown-item" href="checkout.html" data-i18n="nav.checkout">Checkout</a>
              <a class="dropdown-item" href="account.php" data-i18n="nav.account">Account</a>
              <a class="dropdown-item active" href="admin.php" data-i18n="nav.admin">Admin</a>
            </div>
          </li>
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

  <main class="page-main">
    <div style="text-align: center;">
      <h1 data-i18n="admin.title">Admin Dashboard</h1>
      <p class="text-muted" data-i18n="admin.subtitle">Manage hotel rooms, bookings, and registered guests.</p>
    </div>
    <div class="tabs" role="tablist">
      <button type="button" class="btn tab<?php echo $tab === "overview" ? " active" : ""; ?>" data-tab="overview" data-i18n="admin.tabOverview">Overview</button>
      <button type="button" class="btn tab<?php echo $tab === "rooms" ? " active" : ""; ?>" data-tab="rooms" data-i18n="admin.tabRooms">Rooms</button>
      <button type="button" class="btn tab<?php echo $tab === "bookings" ? " active" : ""; ?>" data-tab="bookings" data-i18n="admin.tabBookings">Bookings</button>
      <button type="button" class="btn tab<?php echo $tab === "users" ? " active" : ""; ?>" data-tab="users" data-i18n="admin.tabUsers">Users</button>
    </div>

    <?php if ($flash) { ?>
      <div class="admin-flash admin-flash--<?php echo h($flash["type"]); ?>"><?php echo h($flash["text"]); ?></div>
    <?php } ?>

    <section class="tab-panel<?php echo $tab === "overview" ? " active" : ""; ?>" data-panel="overview" style="padding: 30px;">
      <div class="grid grid-4 section">
        <div class="card">
          <p class="text-muted" data-i18n="admin.statTotalRooms">Total Rooms</p>
          <h2>24</h2>
        </div>
        <div class="card">
          <p class="text-muted" data-i18n="admin.statActiveBookings">Active Bookings</p>
          <h2>16</h2>
        </div>
        <div class="card">
          <p class="text-muted" data-i18n="admin.statAvailable">Available Today</p>
          <h2>8</h2>
        </div>
        <div class="card">
          <p class="text-muted" data-i18n="admin.statRevenue">Monthly Revenue</p>
          <h2>$14,820</h2>
        </div>
      </div>

      <div class="card">
        <h2 style="margin-bottom: 12px;" data-i18n="admin.recentActivity">Recent Activity</h2>
        <div class="table-wrap">
          <table class="table">
            <thead>
              <tr>
                <th data-i18n="admin.colTime">Time</th>
                <th data-i18n="admin.colEvent">Event</th>
                <th data-i18n="account.colStatus">Status</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td data-i18n="admin.time10m">10 mins ago</td>
                <td data-i18n="admin.event1">New booking #1024 for Deluxe Suite</td>
                <td><span class="badge" data-i18n="account.statusConfirmed">Confirmed</span></td>
              </tr>
              <tr>
                <td data-i18n="admin.time1h">1 hour ago</td>
                <td data-i18n="admin.event2">Room 204 marked ready for check-in</td>
                <td><span class="badge" data-i18n="admin.statusAvailable">Available</span></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <section class="tab-panel<?php echo $tab === "rooms" ? " active" : ""; ?>" data-panel="rooms">
      <div class="card">
        <div class="page-header">
          <h2 data-i18n="admin.tabRooms">Rooms</h2>
          <span class="text-muted"><?php echo count($rooms); ?> rooms</span>
        </div>
        <div class="table-wrap">
          <table class="table admin-table">
            <thead>
              <tr>
                <th data-i18n="admin.colRoomNum">Room #</th>
                <th>Type</th>
                <th data-i18n="admin.colPrice">Price</th>
                <th>Capacity</th>
                <th data-i18n="account.colStatus">Status</th>
                <th data-i18n="admin.colActions">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($rooms as $room) { $formId = "room-" . $room["id"]; ?>
                <tr>
                  <td><strong><?php echo h($room["number"]); ?></strong></td>
                  <td>
                    <select class="select" name="type" form="<?php echo $formId; ?>" aria-label="Room type">
                      <?php foreach ($roomTypes as $value => $label) { ?>
                        <option value="<?php echo $value; ?>"<?php echo $room["type"] === $value ? " selected" : ""; ?><?php echo i18nAttr($label[1]); ?>><?php echo $label[0]; ?></option>
                      <?php } ?>
                    </select>
                  </td>
                  <td>
                    <div class="input-prefix">
                      <span>$</span>
                      <input class="input" type="number" name="price" min="1" max="100000" required value="<?php echo (int) $room["price"]; ?>" form="<?php echo $formId; ?>" aria-label="Price per night">
                    </div>
                  </td>
                  <td>
                    <input class="input input-small" type="number" name="capacity" min="1" max="20" required value="<?php echo (int) $room["capacity"]; ?>" form="<?php echo $formId; ?>" aria-label="Capacity">
                  </td>
                  <td>
                    <select class="select status-select status-<?php echo h($room["status"]); ?>" name="status" form="<?php echo $formId; ?>" aria-label="Room status">
                      <?php foreach ($roomStatuses as $value => $label) { ?>
                        <option value="<?php echo $value; ?>"<?php echo $room["status"] === $value ? " selected" : ""; ?><?php echo i18nAttr($label[1]); ?>><?php echo $label[0]; ?></option>
                      <?php } ?>
                    </select>
                  </td>
                  <td>
                    <form id="<?php echo $formId; ?>" method="post" action="admin.php">
                      <input type="hidden" name="action" value="update_room">
                      <input type="hidden" name="room_id" value="<?php echo (int) $room["id"]; ?>">
                      <button type="submit" class="btn btn-primary">Save</button>
                    </form>
                  </td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <section class="tab-panel<?php echo $tab === "bookings" ? " active" : ""; ?>" data-panel="bookings">
      <div class="card admin-add">
        <h2>Add a customer to a room</h2>
        <?php if (count($bookableRooms) === 0) { ?>
          <p class="text-muted">No rooms are available right now. Mark a room as available in the Rooms tab first.</p>
        <?php } else { ?>
          <form class="admin-add-form" method="post" action="admin.php">
            <input type="hidden" name="action" value="add_booking">
            <div class="field">
              <label for="add-user">Customer</label>
              <select class="select" id="add-user" name="user_id" required>
                <option value="">Choose a customer</option>
                <?php foreach ($allUsers as $u) { ?>
                  <option value="<?php echo (int) $u["id"]; ?>"><?php echo h($u["name"] . " (" . $u["email"] . ")"); ?></option>
                <?php } ?>
              </select>
            </div>
            <div class="field">
              <label for="add-room">Room</label>
              <select class="select" id="add-room" name="room_id" required>
                <option value="">Choose a room</option>
                <?php foreach ($bookableRooms as $room) { ?>
                  <option value="<?php echo (int) $room["id"]; ?>"><?php echo h($room["number"] . " - " . $roomTypes[$room["type"]][0] . " ($" . $room["price"] . ")"); ?></option>
                <?php } ?>
              </select>
            </div>
            <div class="field">
              <label for="add-in">Check-in</label>
              <input class="input" type="date" id="add-in" name="check_in" min="<?php echo date("Y-m-d"); ?>" required>
            </div>
            <div class="field">
              <label for="add-out">Check-out</label>
              <input class="input" type="date" id="add-out" name="check_out" min="<?php echo date("Y-m-d"); ?>" required>
            </div>
            <div class="field">
              <label for="add-status">Status</label>
              <select class="select" id="add-status" name="status">
                <option value="confirmed" data-i18n="account.statusConfirmed">Confirmed</option>
                <option value="pending" data-i18n="admin.statusPending">Pending</option>
              </select>
            </div>
            <button type="submit" class="btn btn-primary">Add Booking</button>
          </form>
        <?php } ?>
      </div>

      <div class="card">
        <div class="page-header">
          <h2 data-i18n="admin.tabBookings">Bookings</h2>
          <form method="get" action="admin.php" class="admin-filter">
            <input type="hidden" name="tab" value="bookings">
            <select class="select" name="status" aria-label="Filter bookings" onchange="this.form.submit()">
              <option value="all" data-i18n="admin.allStatuses">All Statuses</option>
              <?php foreach ($bookingStatuses as $value => $label) { ?>
                <option value="<?php echo $value; ?>"<?php echo $filter === $value ? " selected" : ""; ?><?php echo i18nAttr($label[1]); ?>><?php echo $label[0]; ?></option>
              <?php } ?>
            </select>
            <noscript><button type="submit" class="btn">Filter</button></noscript>
          </form>
        </div>
        <?php if (count($bookings) === 0) { ?>
          <p class="text-muted admin-empty">No bookings<?php echo $filter !== "all" ? " with this status" : " yet"; ?>.</p>
        <?php } else { ?>
          <div class="table-wrap">
            <table class="table admin-table">
              <thead>
                <tr>
                  <th data-i18n="account.colId">ID</th>
                  <th data-i18n="admin.colGuest">Guest</th>
                  <th data-i18n="account.colRoom">Room</th>
                  <th data-i18n="account.colDates">Dates</th>
                  <th>Total</th>
                  <th data-i18n="account.colStatus">Status</th>
                  <th data-i18n="admin.colActions">Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($bookings as $b) {
                  $nights = (int) ((strtotime($b["check_out"]) - strtotime($b["check_in"])) / 86400);
                  $label = $bookingStatuses[$b["status"]] ?? [$b["status"], ""];
                ?>
                  <tr>
                    <td>#<?php echo (int) $b["id"]; ?></td>
                    <td>
                      <?php echo h($b["guest_name"]); ?>
                      <div class="text-muted admin-sub"><?php echo h($b["guest_email"]); ?></div>
                    </td>
                    <td>
                      <?php echo h($b["room_number"]); ?>
                      <div class="text-muted admin-sub"><?php echo h($roomTypes[$b["room_type"]][0] ?? $b["room_type"]); ?></div>
                    </td>
                    <td>
                      <?php echo date("M j", strtotime($b["check_in"])) . " - " . date("M j, Y", strtotime($b["check_out"])); ?>
                      <div class="text-muted admin-sub"><?php echo $nights . ($nights === 1 ? " night" : " nights"); ?></div>
                    </td>
                    <td>$<?php echo number_format($nights * (int) $b["room_price"]); ?></td>
                    <td><span class="badge badge-<?php echo h($b["status"]); ?>"<?php echo i18nAttr($label[1]); ?>><?php echo h($label[0]); ?></span></td>
                    <td>
                      <div class="admin-actions">
                        <?php if ($b["status"] === "pending") { ?>
                          <form method="post" action="admin.php">
                            <input type="hidden" name="action" value="approve_booking">
                            <input type="hidden" name="booking_id" value="<?php echo (int) $b["id"]; ?>">
                            <button type="submit" class="btn btn-primary" data-i18n="admin.approve">Approve</button>
                          </form>
                          <form method="post" action="admin.php">
                            <input type="hidden" name="action" value="reject_booking">
                            <input type="hidden" name="booking_id" value="<?php echo (int) $b["id"]; ?>">
                            <button type="submit" class="btn">Reject</button>
                          </form>
                        <?php } ?>
                        <?php if ($b["status"] === "pending" || $b["status"] === "confirmed") { ?>
                          <form method="post" action="admin.php" onsubmit="return confirm('Cancel booking #<?php echo (int) $b["id"]; ?> and remove this customer from the room?');">
                            <input type="hidden" name="action" value="cancel_booking">
                            <input type="hidden" name="booking_id" value="<?php echo (int) $b["id"]; ?>">
                            <button type="submit" class="btn btn-danger">Remove</button>
                          </form>
                        <?php } else { ?>
                          <span class="text-muted">-</span>
                        <?php } ?>
                      </div>
                    </td>
                  </tr>
                <?php } ?>
              </tbody>
            </table>
          </div>
        <?php } ?>
      </div>
    </section>

    <section class="tab-panel<?php echo $tab === "users" ? " active" : ""; ?>" data-panel="users">
      <div class="card">
        <div class="page-header">
          <h2 data-i18n="admin.tabUsers">Users</h2>
          <form method="get" action="admin.php" class="admin-search">
            <input type="hidden" name="tab" value="users">
            <input class="input" type="search" name="q" placeholder="Search by name or email" value="<?php echo h($search); ?>" aria-label="Search users">
            <button type="submit" class="btn btn-primary">Search</button>
            <?php if ($search !== "") { ?>
              <a href="admin.php?tab=users" class="btn">Clear</a>
            <?php } ?>
          </form>
        </div>
        <?php if (count($users) === 0) { ?>
          <p class="text-muted admin-empty">No users match "<?php echo h($search); ?>".</p>
        <?php } else { ?>
          <div class="table-wrap">
            <table class="table admin-table">
              <thead>
                <tr>
                  <th data-i18n="admin.colName">Name</th>
                  <th data-i18n="admin.colEmail">Email</th>
                  <th data-i18n="admin.colRole">Role</th>
                  <th>Active bookings</th>
                  <th data-i18n="admin.colActions">Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($users as $u) { $isMe = (int) $u["id"] === (int) $_SESSION["user_id"]; ?>
                  <tr>
                    <td><?php echo h($u["name"]); ?><?php echo $isMe ? ' <span class="text-muted">(you)</span>' : ""; ?></td>
                    <td><?php echo h($u["email"]); ?></td>
                    <td>
                      <?php if ($u["role"] === "admin") { ?>
                        <span class="badge" data-i18n="admin.roleAdmin">Admin</span>
                      <?php } else { ?>
                        <span class="badge badge-muted" data-i18n="admin.roleGuest">Guest</span>
                      <?php } ?>
                    </td>
                    <td><?php echo (int) $u["active_bookings"]; ?></td>
                    <td>
                      <?php if ($isMe) { ?>
                        <span class="text-muted">-</span>
                      <?php } else { ?>
                        <form method="post" action="admin.php" onsubmit="return confirm('Delete <?php echo h(addslashes($u["name"])); ?> and all of their bookings? This cannot be undone.');">
                          <input type="hidden" name="action" value="delete_user">
                          <input type="hidden" name="user_id" value="<?php echo (int) $u["id"]; ?>">
                          <button type="submit" class="btn btn-danger" data-i18n="admin.remove">Remove</button>
                        </form>
                      <?php } ?>
                    </td>
                  </tr>
                <?php } ?>
              </tbody>
            </table>
          </div>
        <?php } ?>
      </div>
    </section>
  </main>

  <footer class="footer" data-i18n="footer.copy">
    Grand Hotel &copy; 2026
  </footer>

  <script src="js/i18n.js"></script>
  <script src="js/main.js"></script>
</body>

</html>