<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "hoteldb");
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

$roomTypes = [
    "standard"  => ["Standard Room", "room.standard"],
    "deluxe"    => ["Deluxe Suite", "room.deluxe"],
    "family"    => ["Family Room", "room.family"],
    "penthouse" => ["Penthouse", "room.penthouse"],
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

function notice($message, $class = "notice show")
{
    if ($message === "" || $message === null) {
        return;
    }
    $key = is_array($message) ? $message[0] : $message;
    $vars = is_array($message) ? $message[1] : [];
    echo '<div class="' . $class . '" data-i18n="' . h($key) . '"' . ($vars ? ' data-i18n-vars="' . h(json_encode($vars)) . '"' : "") . '></div>';
}

function roomOptions($selected)
{
    global $roomTypes;
    foreach ($roomTypes as $value => $label) {
        echo '<option value="' . $value . '"' . ($value === $selected ? " selected" : "") . i18nAttr($label[1]) . ">" . $label[0] . "</option>";
    }
}

function loginUser($conn, $user, $remember)
{
    $_SESSION["user_id"]   = $user["id"];
    $_SESSION["user_name"] = $user["name"];
    $_SESSION["role"]      = $user["role"];
    $_SESSION["pw_hash"]   = $user["password"];

    $token = bin2hex(random_bytes(32));
    $stmt = mysqli_prepare($conn, "UPDATE users SET remember_token = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "si", $token, $user["id"]);
    mysqli_stmt_execute($stmt);

    $expires = $remember ? time() + 60 * 60 * 24 * 30 : 0;

    if ($user["role"] === "admin") {
        setcookie("admin_cookie", $token, ["expires" => $expires, "httponly" => true, "samesite" => "Lax"]);
        deleteCookie("user_cookie");
    } else {
        setcookie("user_cookie", $token, ["expires" => $expires, "httponly" => true, "samesite" => "Lax"]);
        deleteCookie("admin_cookie");
    }
}

function deleteCookie($name)
{
    setcookie($name, "", ["expires" => time() - 3600, "httponly" => true, "samesite" => "Lax"]);
}

if (!isset($_SESSION["user_id"])) {
    $token = "";
    if (isset($_COOKIE["admin_cookie"])) {
        $token = $_COOKIE["admin_cookie"];
    } elseif (isset($_COOKIE["user_cookie"])) {
        $token = $_COOKIE["user_cookie"];
    }

    if ($token !== "") {
        $stmt = mysqli_prepare($conn, "SELECT id, name, role, password FROM users WHERE remember_token = ?");
        mysqli_stmt_bind_param($stmt, "s", $token);
        mysqli_stmt_execute($stmt);
        $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if ($user) {
            $_SESSION["user_id"]   = $user["id"];
            $_SESSION["user_name"] = $user["name"];
            $_SESSION["role"]      = $user["role"];
            $_SESSION["pw_hash"]   = $user["password"];
        } else {
            deleteCookie("admin_cookie");
            deleteCookie("user_cookie");
        }
    }
}

if (isset($_SESSION["user_id"])) {
    $stmt = mysqli_prepare($conn, "SELECT password FROM users WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $_SESSION["user_id"]);
    mysqli_stmt_execute($stmt);
    $current = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if (!$current || !isset($_SESSION["pw_hash"]) || $current["password"] !== $_SESSION["pw_hash"]) {
        $_SESSION = [];
        deleteCookie("admin_cookie");
        deleteCookie("user_cookie");
    }
}

function postText($key, $trim = true)
{
    if (!isset($_POST[$key]) || !is_string($_POST[$key])) {
        return "";
    }
    return $trim ? trim($_POST[$key]) : $_POST[$key];
}


function checkProfile($name, $email, $room)
{
    global $roomTypes;

    if ($name === "" || $email === "" || $room === "") {
        return "msg.fillAll";
    }
    if (strlen($name) > 100) {
        return "msg.nameTooLong";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
        return "msg.badEmail";
    }
    if (!isset($roomTypes[$room])) {
        return "msg.badRoom";
    }
    return "";
}
