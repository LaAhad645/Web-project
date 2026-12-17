<?php
session_start();
require_once "db.php";

// Logs the user in: saves them in the session and gives the browser
// a "user_cookie" or an "admin_cookie" depending on their role.
function loginUser($conn, $user, $remember)
{
    $_SESSION["user_id"]   = $user["id"];
    $_SESSION["user_name"] = $user["name"];
    $_SESSION["role"]      = $user["role"];

    // A long random value. The cookie only holds this, never the password or id.
    $token = bin2hex(random_bytes(32));
    $stmt = mysqli_prepare($conn, "UPDATE users SET remember_token = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "si", $token, $user["id"]);
    mysqli_stmt_execute($stmt);

    // "Remember me" keeps the cookie for 30 days, otherwise until the browser closes.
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

// No session yet (for example the browser was closed)? Try the cookies.
if (!isset($_SESSION["user_id"])) {
    $token = "";
    if (isset($_COOKIE["admin_cookie"])) {
        $token = $_COOKIE["admin_cookie"];
    } elseif (isset($_COOKIE["user_cookie"])) {
        $token = $_COOKIE["user_cookie"];
    }

    if ($token !== "") {
        $stmt = mysqli_prepare($conn, "SELECT id, name, role FROM users WHERE remember_token = ?");
        mysqli_stmt_bind_param($stmt, "s", $token);
        mysqli_stmt_execute($stmt);
        $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if ($user) {
            // The role always comes from the database, so renaming a
            // user_cookie to admin_cookie does not make anyone an admin.
            $_SESSION["user_id"]   = $user["id"];
            $_SESSION["user_name"] = $user["name"];
            $_SESSION["role"]      = $user["role"];
        } else {
            deleteCookie("admin_cookie");
            deleteCookie("user_cookie");
        }
    }
}
