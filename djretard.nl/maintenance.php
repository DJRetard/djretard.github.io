<?php
// Ook rechtstreeks te openen als voorbeeld, zonder onderhoud aan te zetten.
$maintenance = require __DIR__ . '/config.php';
require __DIR__ . '/language.php';
header('Cache-Control: no-store, max-age=0');
header('X-Robots-Tag: noindex, nofollow');
if ($maintenance['enabled'] === true) {
    http_response_code(503);
    header('Retry-After: ' . max(60, (int) $maintenance['retry_after']));
}
$escapeMaintenance = static function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$maintenanceText = $isEnglish ? array_replace($maintenance, $maintenance['en'] ?? []) : $maintenance;
?>
<!DOCTYPE html>
<html lang="<?= $language ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="theme-color" content="#0b0b0b">
  <meta name="robots" content="noindex, nofollow">
  <title><?= $escapeMaintenance($maintenanceText['title']) ?> — DJRetard</title>
  <link rel="icon" href="logo.png" type="image/png">
  <link rel="stylesheet" href="styles.css">
  <link rel="stylesheet" href="maintenance.css">
  <script>
    (function () {
      try {
        var saved = localStorage.getItem('theme');
        var light = window.matchMedia('(prefers-color-scheme: light)').matches;
        document.documentElement.setAttribute('data-theme', saved || (light ? 'light' : 'dark'));
      } catch (e) {}
    })();
  </script>
</head>
<body>
  <button id="maintenanceThemeToggle" class="theme-toggle" type="button" aria-label="<?= $isEnglish ? 'Switch between light and dark themes' : 'Wissel tussen licht en donker thema' ?>" title="<?= $isEnglish ? 'Toggle theme' : 'Wissel thema' ?>">
    <svg aria-hidden="true" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6">
      <circle cx="12" cy="12" r="4"/>
      <path d="M12 2v2m0 16v2M2 12h2m16 0h2M5 5l1.5 1.5m11 11L19 19M5 19l1.5-1.5m11-11L19 5"/>
    </svg>
  </button>
  <main class="card maintenance-card">
    <div class="avatar-img" role="img" aria-label="DJRetard logo"></div>
    <p class="maintenance-brand">DJRETARD</p>
    <?php require __DIR__ . '/language-switch.php'; ?>
    <p class="maintenance-status"><span aria-hidden="true"></span> <?= $isEnglish ? 'Temporarily down for maintenance' : 'Tijdelijk in onderhoud' ?></p>
    <div class="maintenance-symbol" aria-hidden="true">
      <svg viewBox="0 0 48 48" width="44" height="44" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="m16 14-10 10 10 10m16-20 10 10-10 10M28 9l-8 30"/>
      </svg>
    </div>
    <h1 class="maintenance-title"><?= $escapeMaintenance($maintenanceText['title']) ?></h1>
    <p class="maintenance-message"><?= nl2br($escapeMaintenance($maintenanceText['message'])) ?></p>
    <?php if (trim($maintenanceText['update']) !== ''): ?>
      <p class="maintenance-update"><?= $escapeMaintenance($maintenanceText['update']) ?></p>
    <?php endif; ?>
    <a class="maintenance-retry" href="./?lang=<?= $language ?>"><?= $isEnglish ? 'Try again' : 'Probeer opnieuw' ?> <span aria-hidden="true">↻</span></a>
    <p class="maintenance-note"><?= $isEnglish ? 'See you soon. The music will be back shortly.' : 'Tot snel. De muziek gaat straks weer verder.' ?></p>
    <footer class="foot">djretard.nl &middot; <?= date('Y') ?></footer>
  </main>
  <script>
    document.getElementById('maintenanceThemeToggle').addEventListener('click', function () {
      var next = document.documentElement.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
      document.documentElement.setAttribute('data-theme', next);
      try { localStorage.setItem('theme', next); } catch (e) {}
    });
  </script>
</body>
</html>
