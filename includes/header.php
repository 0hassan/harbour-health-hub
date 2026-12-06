<?php
/**
 * Shared header partial.
 * Expects: $pageTitle, $pageDescription, $activePage
 */
$pageTitle       = $pageTitle       ?? 'Harbour Health Hub';
$pageDescription = $pageDescription ?? 'Affordable community wellness services in Sydney.';
$activePage      = $activePage      ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES) ?>">
  <title><?= htmlspecialchars($pageTitle, ENT_QUOTES) ?> | Harbour Health Hub</title>
  <link rel="stylesheet" href="/harbour-health-hub/css/style.css">
  <link rel="icon" href="/harbour-health-hub/favicon.svg" type="image/svg+xml">
</head>
<body>

<!-- Skip to main content (WCAG 2.1 AA) -->
<a class="skip-link" href="#main-content">Skip to main content</a>

<!-- Navigation -->
<nav class="navbar" role="navigation" aria-label="Main navigation">
  <div class="container">
    <div class="navbar__inner">
      <a href="/harbour-health-hub/" class="navbar__logo" aria-label="Harbour Health Hub home">
        <div class="navbar__logo-icon" aria-hidden="true">HH</div>
        Harbour <span>Health Hub</span>
      </a>

      <ul class="navbar__links" id="navLinks" role="list">
        <li><a href="/harbour-health-hub/"          class="<?= $activePage==='home'    ?'active':'' ?>">Home</a></li>
        <li><a href="/harbour-health-hub/services.php" class="<?= $activePage==='services'?'active':'' ?>">Services</a></li>
        <li><a href="/harbour-health-hub/about.php"    class="<?= $activePage==='about'   ?'active':'' ?>">About</a></li>
        <li><a href="/harbour-health-hub/contact.php"  class="<?= $activePage==='contact' ?'active':'' ?>">Contact</a></li>
        <li><a href="/harbour-health-hub/booking.php"  class="navbar__cta <?= $activePage==='booking'?'active':'' ?>">Book Now</a></li>
      </ul>

      <button class="navbar__burger" id="burgerBtn" aria-expanded="false" aria-controls="navLinks" aria-label="Toggle navigation menu">
        <span aria-hidden="true"></span>
        <span aria-hidden="true"></span>
        <span aria-hidden="true"></span>
      </button>
    </div>
  </div>
</nav>

<main id="main-content" tabindex="-1">
