
<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FlickPick - Swipe Wireframe</title>
  <link rel="stylesheet" href="styles.css">
</head>

<!-- data-logged-in tells script.js if a user is signed in ("true") or a guest ("false") -->
<body data-logged-in="<?= isset($_SESSION['user_id']) ? 'true' : 'false' ?>">
  <?php include dirname( __DIR__) . '/partials/nav.php'; ?>

  <!-- Swipe Area??? -->
  <main class="swipe-area">
    <!-- Left button -->
    <button id="swipe-left-btn" class="swipe-btn swipe-left" aria-label="Swipe left">&#8592;</button>

    <!-- Movie card container -->
    <section class="movie-card" id="movie-card">

     
<div id="stamp-save" class="stamp stamp-save">Watch Later</div>
<div id="stamp-pass" class="stamp stamp-pass">Skip</div>

<img id="movie-poster" class="poster" alt="" draggable="false" hidden>
<div id="poster-placeholder" class="poster-placeholder">Poster</div>

<div id="seen-badge" class="seen-badge" hidden>✓ Previously viewed</div>

<h2 id="movie-title" class="movie-title">Loading...</h2>
<p id="movie-description" class="movie-description"></p>
<p class="movie-rating">Rating: <span id="movie-rating"></span></p>
<p class="movie-services">Available on: <span id="movie-services">Coming Soon</span></p>
</section>

    <!-- Right button -->
    <button id="swipe-right-btn" class="swipe-btn swipe-right" aria-label="Swipe right">&#8594;</button>

  </main>

  <!-- buttons at the bottom -->
  <div class="action-buttons">

    <button id="watchlater-btn" class="action-btn btn-watchlater" aria-label="Watch later">&#9733;</button>
    
  </div>

  <!-- Watchlist notification -->
  <div id="status-message" class="status-message" role="status" aria-live="polite"></div>

  <!--prefrence section pop up for after the 20 movies-->
  <div id="preference-modal" class="modal" role="dialog" aria-modal="true" aria-labelledby="preference-title" hidden>
    <div class="modal-content">

      <h2 id="preference-title">What are you in the mood for tonight?</h2>

      <p>Choose a few genres from below.</p>
      <!--Using tmdb genre ids-->
      <label><input type="checkbox" name="genre" value="28"> Action</label>
      <label><input type="checkbox" name="genre" value="35"> Comedy</label>
      <label><input type="checkbox" name="genre" value="18"> Drama</label>
      <label><input type="checkbox" name="genre" value="878"> Sci-Fi</label>
      <label><input type="checkbox" name="genre" value="27"> Horror</label>
      <label><input type="checkbox" name="genre" value="10749"> Romance</label>
     
      <button id="preference-continue-btn" type="button">Continue</button>

    </div>
  </div>

  <!-- sign in pop up, shows when a guest swipes right -->
  <div id="signin-modal" class="modal" role="dialog" aria-modal="true" aria-labelledby="signin-title" hidden>
    <div class="modal-content signin-prompt">
      <h2 id="signin-title">Sign in to save movies</h2>
      <p>Sign in or create a free account to keep movies in your Watch Later list.</p>

      <div class="signin-actions">
        <a class="signin-link signin-link-primary" href="../signIn.php">Sign in</a>
        <a class="signin-link" href="../register.php">Create account</a>
      </div>

      <button id="signin-dismiss-btn" class="signin-dismiss" type="button">Keep browsing</button>
    </div>
  </div>

  <script src="script.js"></script>

</body>
</html>
