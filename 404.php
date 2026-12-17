<?php
$title = "404 - Page Not Found - Grand Hotel";
$titleKey = "title.404";
include "header.php";
?>
  <main class="main-center">
    <section class="card auth-card shape-arch" style="text-align: center;">
      <span class="badge">404</span>
      <h1 style="margin-top: 12px;" data-i18n="notFound.title">Page Not Found</h1>
      <p class="text-muted" style="margin: 10px 0 20px;" data-i18n="notFound.desc">
        The page you are looking for does not exist or has been moved.
      </p>
      <div class="auth-actions">
        <a href="index.php" class="btn btn-primary btn-block" data-i18n="notFound.backHome">Back to Home</a>
        <a href="login.php" class="btn btn-block" data-i18n="notFound.goLogin">Go to Log In</a>
      </div>
    </section>
  </main>

<?php include "footer.php"; ?>
