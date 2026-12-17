<?php
require_once "auth.php";

$loggedIn = isset($_SESSION["user_id"]);
$navLinks = ["index.php" => ["Home", "nav.home"], "rooms.php" => ["Rooms", "nav.rooms"], "checkout.php" => ["Checkout", "nav.checkout"]];
if ($loggedIn) {
    $navLinks["account.php"] = ["Account", "nav.account"];
    if ($_SESSION["role"] === "admin") {
        $navLinks["admin.php"] = ["Admin", "nav.admin"];
    }
    $navLinks["logout.php"] = ["Log Out", "nav.logout"];
} else {
    $navLinks["login.php"] = ["Log In", "nav.login"];
    $navLinks["signup.php"] = ["Sign Up", "nav.signup"];
}
$currentPage = basename($_SERVER["SCRIPT_NAME"]);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title<?php echo isset($titleKey) ? ' data-i18n="' . $titleKey . '"' : ""; ?>><?php echo $title; ?></title>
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
  <link rel="stylesheet" href="css/components.css?v=2">
  <?php if (isset($pageCss)) { ?>
    <link rel="stylesheet" href="<?php echo $pageCss; ?>">
  <?php } ?>
</head>

<body<?php echo isset($bodyClass) ? ' class="' . $bodyClass . '"' : ""; ?>>
  <?php if (isset($curtain)) { ?>
    <div class="curtain curtain--<?php echo $curtain; ?>" id="curtain" aria-hidden="true"></div>
  <?php } ?>
  <header class="navbar">
    <div class="navbar-inner">
      <a class="brand" style="margin-inline-start: 20px;" href="index.php" aria-label="Grand Hotel"><img src="images/logo.svg" alt="Grand Hotel"></a>
      <nav aria-label="Main navigation">
        <ul class="nav-links">
          <li class="dropdown" data-dropdown>
            <button type="button" class="btn" data-dropdown-toggle>
              <span data-i18n="nav.explore">Explore</span>
              <span aria-hidden="true">&#9662;</span>
            </button>
            <div class="dropdown-menu">
              <?php foreach ($navLinks as $href => $link) { ?>
                <a class="dropdown-item<?php echo $href === $currentPage ? " active" : ""; ?>" href="<?php echo $href; ?>" data-i18n="<?php echo $link[1]; ?>"><?php echo $link[0]; ?></a>
              <?php } ?>
            </div>
          </li>
        </ul>
      </nav>
      <div class="nav-actions">
        <button type="button" class="btn" id="lang-toggle">العربية</button>
        <button type="button" class="btn" id="theme-toggle">Dark Mode</button>
        <a href="<?php echo $loggedIn ? "account.php" : "login.php"; ?>" class="nav-pfp" style="margin-inline-end: 20px;" title="Account" aria-label="Account">
          <img src="images/default-pfp.svg" alt="Profile">
        </a>
      </div>
    </div>
  </header>
