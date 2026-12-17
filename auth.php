<?php
session_start();
require_once "db.php";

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

$allowedRooms = ["standard", "deluxe", "penthouse"];

function checkProfile($name, $email, $room)
{
    global $allowedRooms;

    if ($name === "" || $email === "" || $room === "") {
        return "Please fill in all the fields.";
    }
    if (strlen($name) > 100) {
        return "Your name is too long (100 characters at most).";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
        return "Please enter a valid email address.";
    }
    if (!in_array($room, $allowedRooms, true)) {
        return "Please choose a room type from the list.";
    }
    return "";
}
