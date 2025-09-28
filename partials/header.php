<?php
  $siteTitle = isset($siteTitle) ? $siteTitle : 'BestWeight LossMeds';
  $pageTitle = isset($pageTitle) ? $pageTitle : $siteTitle;
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?php echo htmlspecialchars($pageTitle); ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="/healthApp/assets/css/styles.css" />
</head>
<body>
  <div class="top-disclosure">
    <div class="container">
      <p>We earn a commission from the offers on this page, which influences which offers are displayed <a href="/healthApp/advertiser-disclosure.php">Advertising Disclosure</a></p>
    </div>
  </div>
  <header class="site-header">
    <div class="container header-inner">
      <div class="brand" onclick="location.href='/healthApp/'" role="button" aria-label="Go to homepage">
      <span class="brand-logo-text">
  <img src="/healthApp/assets/images/Best-weight-loss-meds-white-logo.svg" 
       alt="Brand Logo" 
       style="filter: invert(1); width: 150px; height: auto;" />
</span>      </div>
      <nav class="nav" id="nav">
        <a href="/healthApp/knowledge.php">Knowledge</a>
        <div class="nav-item has-dropdown">
          <a href="#reviews" class="nav-link">Reviews</a>
          <div class="dropdown" role="menu" aria-label="Reviews Menu">
            <a href="/healthApp/ready-meds-review.php">Remedy Meds Review</a>
            <a href="/healthApp/medvi-review.php">Medvi Review</a>
            <a href="/healthApp/hers-review.php">Hers Review</a>
            <a href="/healthApp/hims-review.php">Hims Review</a>
            <a href="/healthApp/ro-review.php">Ro Review</a>
          </div>
        </div>
      </nav>
      <button class="nav-toggle" id="navToggle" aria-label="Toggle Menu">☰</button>
    </div>
  </header>
