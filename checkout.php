<?php
require "auth.php";

$typeNames = [
    "standard"  => "Standard Room",
    "deluxe"    => "Deluxe Suite",
    "family"    => "Family Room",
    "penthouse" => "Penthouse",
];

$roomTypes = [];
$result = mysqli_query($conn, "SELECT type, MIN(price) AS price FROM rooms GROUP BY type ORDER BY MIN(price)");
while ($row = mysqli_fetch_assoc($result)) {
    if (isset($typeNames[$row["type"]])) {
        $roomTypes[$row["type"]] = (int) $row["price"];
    }
}

$loggedIn = isset($_SESSION["user_id"]);
$user = null;
$message = "";
$form = ["check_in" => "", "check_out" => "", "room_type" => "", "payment" => "card"];

if ($loggedIn) {
    $stmt = mysqli_prepare($conn, "SELECT name, email, room_pref FROM users WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $_SESSION["user_id"]);
    mysqli_stmt_execute($stmt);
    $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    $form["room_type"] = isset($roomTypes[$user["room_pref"]]) ? $user["room_pref"] : "";
}

if ($loggedIn && $_SERVER["REQUEST_METHOD"] === "POST") {
    $form["check_in"]  = postText("check_in");
    $form["check_out"] = postText("check_out");
    $form["room_type"] = postText("room_type");
    $form["payment"]   = postText("payment") === "hotel" ? "hotel" : "card";

    $in  = DateTime::createFromFormat("Y-m-d", $form["check_in"]);
    $out = DateTime::createFromFormat("Y-m-d", $form["check_out"]);

    if (!isset($roomTypes[$form["room_type"]])) {
        $message = "Please choose a room type from the list.";
    } elseif (!$in || $in->format("Y-m-d") !== $form["check_in"] || !$out || $out->format("Y-m-d") !== $form["check_out"]) {
        $message = "Please choose your check-in and check-out dates.";
    } elseif ($form["check_in"] < date("Y-m-d")) {
        $message = "The check-in date cannot be in the past.";
    } elseif ($form["check_out"] <= $form["check_in"]) {
        $message = "The check-out date must be after the check-in date.";
    } elseif ($in->diff($out)->days > 30) {
        $message = "Stays can be at most 30 nights.";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT r.id FROM rooms r
            WHERE r.type = ? AND r.status = 'available'
            AND NOT EXISTS (
                SELECT 1 FROM bookings b
                WHERE b.room_id = r.id AND b.status IN ('pending', 'confirmed')
                AND b.check_in < ? AND b.check_out > ?
            )
            ORDER BY r.price, r.number LIMIT 1");
        mysqli_stmt_bind_param($stmt, "sss", $form["room_type"], $form["check_out"], $form["check_in"]);
        mysqli_stmt_execute($stmt);
        $room = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if (!$room) {
            $message = "Sorry, no " . $typeNames[$form["room_type"]] . " is free for those dates. Try other dates or another room type.";
        } else {
            $status = "pending";
            $stmt = mysqli_prepare($conn, "INSERT INTO bookings (user_id, room_id, check_in, check_out, status) VALUES (?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "iisss", $_SESSION["user_id"], $room["id"], $form["check_in"], $form["check_out"], $status);
            mysqli_stmt_execute($stmt);
            header("Location: checkout.php?booked=" . mysqli_insert_id($conn));
            exit;
        }
    }
}

$booked = null;
if ($loggedIn && isset($_GET["booked"]) && ctype_digit((string) $_GET["booked"])) {
    $bookedId = (int) $_GET["booked"];
    $stmt = mysqli_prepare($conn, "SELECT b.id, b.check_in, b.check_out, r.type, r.price FROM bookings b JOIN rooms r ON r.id = b.room_id WHERE b.id = ? AND b.user_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $bookedId, $_SESSION["user_id"]);
    mysqli_stmt_execute($stmt);
    $booked = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title data-i18n="title.checkout">Checkout - Grand Hotel</title>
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
                            <a class="dropdown-item active" href="checkout.php" data-i18n="nav.checkout">Checkout</a>
                            <a class="dropdown-item" href="account.php" data-i18n="nav.account">Account</a>
                            <a class="dropdown-item" href="admin.php" data-i18n="nav.admin">Admin</a>
                        </div>
                    </li>
                </ul>
            </nav>
            <div class="nav-actions">
                <button type="button" class="btn" id="lang-toggle">العربية</button>
                <button type="button" class="btn" id="theme-toggle">Dark Mode</button>
                <a href="account.php" class="nav-pfp" style="margin-inline-end: 20px;" title="Account"
                    aria-label="Account">
                    <img src="images/default-pfp.svg" alt="Profile">
                </a>
            </div>
        </div>
    </header>

    <main class="page-main">
        <div>
            <h1 data-i18n="checkout.title" style="text-align: center;">Checkout</h1>
            <p class="text-muted" data-i18n="checkout.subtitle" style="text-align:center;">Complete your reservation
                details below.</p>
        </div>
        <a href="rooms.html" class="btn" data-i18n="checkout.backToRooms">Back to Rooms</a>

        <div class="grid grid-2" style="padding: 30px;">
            <section class="card shape-arch">
                <h2 style="margin-bottom: 16px;" data-i18n="checkout.guestInfo">Guest &amp; Payment Info</h2>

                <?php if (!$loggedIn) { ?>
                    <p class="text-muted">Please log in or create an account to book a room. Your booking will be saved to your account.</p>
                    <div class="row-actions">
                        <a href="login.php" class="btn btn-primary" data-i18n="nav.login">Log In</a>
                        <a href="signup.php" class="btn" data-i18n="nav.signup">Sign Up</a>
                    </div>
                <?php } elseif ($booked) {
                    $bookedNights = (int) ((strtotime($booked["check_out"]) - strtotime($booked["check_in"])) / 86400);
                ?>
                    <div class="notice show">
                        <span data-i18n="checkout.noticePrefix">Reservation request submitted! You can view it on your
                        </span><a href="account.php"><strong data-i18n="nav.account">Account</strong></a><span
                            data-i18n="checkout.noticeSuffix"> page.</span>
                    </div>
                    <div class="table-wrap" style="margin-top: 16px;">
                        <table class="table">
                            <tbody>
                                <tr><th>Booking</th><td>#<?php echo (int) $booked["id"]; ?></td></tr>
                                <tr><th data-i18n="checkout.rowRoom">Room</th><td><?php echo htmlspecialchars($typeNames[$booked["type"]] ?? $booked["type"]); ?></td></tr>
                                <tr><th data-i18n="account.colDates">Dates</th><td><?php echo date("M j", strtotime($booked["check_in"])) . " - " . date("M j, Y", strtotime($booked["check_out"])); ?></td></tr>
                                <tr><th data-i18n="checkout.rowTotal">Total</th><td><strong>$<?php echo number_format($bookedNights * (int) $booked["price"]); ?></strong></td></tr>
                                <tr><th data-i18n="account.colStatus">Status</th><td><span class="badge" data-i18n="admin.statusPending">Pending</span></td></tr>
                            </tbody>
                        </table>
                    </div>
                    <p class="text-muted" style="margin-top: 14px;">The hotel will review your request and confirm it soon.</p>
                    <a href="checkout.php" class="btn" style="margin-top: 8px;">Book another stay</a>
                <?php } else { ?>
                    <form class="form" action="checkout.php" method="post" id="checkout-form">
                        <div class="field">
                            <label for="guest-name" data-i18n="checkout.fullName">Full Name</label>
                            <input class="input" id="guest-name" type="text" value="<?php echo htmlspecialchars($user["name"]); ?>" readonly>
                        </div>

                        <div class="field">
                            <label for="guest-email" data-i18n="checkout.email">Email</label>
                            <input class="input" id="guest-email" type="email" value="<?php echo htmlspecialchars($user["email"]); ?>" readonly>
                        </div>

                        <div class="grid grid-2">
                            <div class="field">
                                <label for="stay-in" data-i18n="home.checkin">Check-in</label>
                                <input class="input" id="stay-in" name="check_in" type="date" min="<?php echo date("Y-m-d"); ?>" value="<?php echo htmlspecialchars($form["check_in"]); ?>" required>
                            </div>
                            <div class="field">
                                <label for="stay-out" data-i18n="home.checkout">Check-out</label>
                                <input class="input" id="stay-out" name="check_out" type="date" min="<?php echo date("Y-m-d"); ?>" value="<?php echo htmlspecialchars($form["check_out"]); ?>" required>
                            </div>
                        </div>

                        <div class="field">
                            <label for="room-choice" data-i18n="checkout.roomSelection">Room Selection</label>
                            <select class="select" id="room-choice" name="room_type" required>
                                <?php foreach ($roomTypes as $type => $price) { ?>
                                    <option value="<?php echo $type; ?>" data-name="<?php echo $typeNames[$type]; ?>" data-price="<?php echo $price; ?>"<?php echo $form["room_type"] === $type ? " selected" : ""; ?>><?php echo $typeNames[$type] . " ($" . $price . " / night)"; ?></option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="field">
                            <label for="payment-method" data-i18n="checkout.paymentMethod">Payment Method</label>
                            <select class="select" id="payment-method" name="payment">
                                <option value="card"<?php echo $form["payment"] === "card" ? " selected" : ""; ?> data-i18n="checkout.payCard">Credit / Debit Card</option>
                                <option value="hotel"<?php echo $form["payment"] === "hotel" ? " selected" : ""; ?> data-i18n="checkout.payHotel">Pay at Hotel</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block" data-i18n="checkout.confirm">Confirm
                            Booking</button>
                    </form>

                    <?php if ($message !== "") { ?>
                        <div class="notice show"><?php echo htmlspecialchars($message); ?></div>
                    <?php } ?>
                <?php } ?>
            </section>

            <?php if ($loggedIn && !$booked) { ?>
            <aside class="card shape-leaf">
                <span class="badge" data-i18n="checkout.freeCancel">Free Cancellation</span>
                <h2 style="margin: 12px 0;" data-i18n="checkout.summary">Booking Summary</h2>
                <div class="table-wrap">
                    <table class="table" id="checkout-summary">
                        <tbody>
                            <tr>
                                <th data-i18n="checkout.rowRoom">Room</th>
                                <td id="sum-room">-</td>
                            </tr>
                            <tr>
                                <th data-i18n="checkout.rowNights">Nights</th>
                                <td id="sum-nights">-</td>
                            </tr>
                            <tr>
                                <th data-i18n="checkout.rowRate">Rate</th>
                                <td id="sum-rate">-</td>
                            </tr>
                            <tr>
                                <th data-i18n="checkout.rowTotal">Total</th>
                                <td><strong id="sum-total">-</strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <p class="text-muted" style="margin-top: 14px;" data-i18n="checkout.help">
                    Need help? Contact the front desk anytime before check-in.
                </p>
            </aside>
            <?php } ?>
        </div>
    </main>

    <footer class="footer" data-i18n="footer.copy">
        Grand Hotel &copy; 2026
    </footer>

    <script src="js/i18n.js"></script>
    <script src="js/main.js?v=2"></script>
</body>

</html>