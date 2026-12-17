<?php
require "auth.php";

// Forget the token in the database so old cookies stop working.
if (isset($_SESSION["user_id"])) {
    $stmt = mysqli_prepare($conn, "UPDATE users SET remember_token = NULL WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $_SESSION["user_id"]);
    mysqli_stmt_execute($stmt);
}

deleteCookie("user_cookie");
deleteCookie("admin_cookie");
session_destroy();

header("Location: login.php");
exit;
