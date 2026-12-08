<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FlickPick - Stop scrolling. Start swiping.</title>
  <link rel="stylesheet" href="styles.css">
</head>

<body>
  <!-- same nav bar as every other page -->
  <?php include dirname(__DIR__) . '/partials/nav.php'; ?>

  <main class="landing">
    <section class="hero">
      <h1 class="wordmark">FlickPick</h1>
      <p class="tagline">Stop scrolling. Start swiping.</p>

      <div class="hero-buttons">
        <?php if (isset($_SESSION['user_id'])): ?>
          <!-- already signed in, go straight to swiping -->
          <a class="hero-btn hero-btn-primary" href="index.php">Start swiping</a>
        <?php else: ?>
          <a class="hero-btn hero-btn-primary" href="../signIn.php">Sign in</a>
          <a class="hero-btn" href="../register.php">Create account</a>
        <?php endif; ?>
      </div>
    </section>
  </main>
</body>
</html>
