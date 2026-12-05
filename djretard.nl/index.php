<?php
$maintenance = require __DIR__ . '/config.php';
// Check before sending HTML, so the maintenance response can set its headers.
header('Cache-Control: no-store, max-age=0');
if ($maintenance['enabled'] === true) {
    require __DIR__ . '/maintenance.php';
    exit;
}
require __DIR__ . '/language.php';
?>
<!DOCTYPE html>
<html lang="<?= $language ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<meta name="theme-color" content="#0b0b0b" media="(prefers-color-scheme: dark)">
<meta name="theme-color" content="#f4f4f4" media="(prefers-color-scheme: light)">
<meta name="fediverse:creator" content="@WouterVisscher@mastodon.social">
<meta name="description" content="<?= $isEnglish ? 'DJRetard — follow me on all my platforms. Twitch, Kick, Discord, YouTube, Spotify and more.' : 'DJRetard — volg mij op al mijn platforms. Twitch, Kick, Discord, YouTube, Spotify en meer.' ?>">
<meta property="og:title" content="DJRetard — djretard.nl">
<meta property="og:description" content="<?= $isEnglish ? 'Follow me on all my platforms.' : 'Volg mij op al mijn platforms.' ?>">
<meta property="og:type" content="website">
<meta property="og:url" content="https://djretard.nl">
<title>DJRetard — djretard.nl</title>
<link rel="icon" href="logo.png" type="image/png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="styles.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
<script>
  (function () {
    try {
      var saved = localStorage.getItem('theme');
      var prefersLight = window.matchMedia('(prefers-color-scheme: light)').matches;
      var theme = saved || (prefersLight ? 'light' : 'dark');
      document.documentElement.setAttribute('data-theme', theme);
    } catch (e) {}
  })();
</script>
</head>
<body>
<button id="themeToggle" class="theme-toggle" type="button" aria-label="<?= $isEnglish ? 'Toggle theme' : 'Wissel thema' ?>" title="<?= $isEnglish ? 'Toggle theme' : 'Wissel thema' ?>">
  <i class="fa-solid fa-sun sun" aria-hidden="true"></i>
  <i class="fa-solid fa-moon moon" aria-hidden="true"></i>
</button>

<main class="card">
  <div class="avatar-img" role="img" aria-label="DJRetard logo"></div>
  <h1 class="title">DJRETARD</h1>
  <p class="tagline"><?= $isEnglish ? 'Follow me on all my platforms' : 'Volg mij op al mijn platforms' ?></p>
  <?php require __DIR__ . '/language-switch.php'; ?>

  <nav class="links" aria-label="<?= $isEnglish ? 'Main platforms' : 'Belangrijkste platforms' ?>">
    <a class="link-btn" href="https://www.twitch.tv/DJReethard" target="_blank" rel="noopener" data-brand="twitch">
      <span class="link-icon"><i class="fa-brands fa-twitch" aria-hidden="true"></i></span>
      <span class="link-label">Twitch</span>
      <span class="link-sub">Live streams</span>
      <i class="fa-solid fa-arrow-up-right-from-square link-arrow" aria-hidden="true"></i>
    </a>
    <a class="link-btn" href="https://discord.gg/29gummeYHG" target="_blank" rel="noopener" data-brand="discord">
      <span class="link-icon"><i class="fa-brands fa-discord" aria-hidden="true"></i></span>
      <span class="link-label">Discord</span>
      <span class="link-sub"><?= $isEnglish ? 'Join the community' : 'Join de community' ?></span>
      <i class="fa-solid fa-arrow-up-right-from-square link-arrow" aria-hidden="true"></i>
    </a>
    <a class="link-btn" href="https://www.youtube.com/channel/UCQKQMzqm30CxbJUHU1blQdg" target="_blank" rel="noopener" data-brand="youtube">
      <span class="link-icon"><i class="fa-brands fa-youtube" aria-hidden="true"></i></span>
      <span class="link-label">YouTube</span>
      <span class="link-sub"><?= $isEnglish ? 'Videos' : "Video's" ?> &amp; clips</span>
      <i class="fa-solid fa-arrow-up-right-from-square link-arrow" aria-hidden="true"></i>
    </a>
    <a class="link-btn" href="https://www.paypal.com/paypalme/wouter81" target="_blank" rel="noopener" data-brand="paypal">
      <span class="link-icon" aria-hidden="true"><i class="fa-brands fa-paypal" aria-hidden="true"></i></span>
      <span class="link-label"><?= $isEnglish ? 'Donate' : 'Doneer' ?></span>
      <span class="link-sub"><?= $isEnglish ? 'Support me via PayPal' : 'Steun mij via PayPal' ?></span>
      <i class="fa-solid fa-arrow-up-right-from-square link-arrow" aria-hidden="true"></i>
    </a>
  </nav>

  <p class="divider"><span><?= $isEnglish ? 'More platforms' : 'Meer platforms' ?></span></p>

  <nav class="socials" aria-label="<?= $isEnglish ? 'Other social media' : 'Overige social media' ?>">
    <a href="https://kick.com/djretard" target="_blank" rel="noopener" aria-label="Kick" title="Kick" data-brand="kick">
      <svg viewBox="0 0 24 24" width="1em" height="1em" fill="currentColor" aria-hidden="true"><rect x="3" y="3" width="4.5" height="18" rx="1"/><polygon points="7.5,12 14.5,3 21,3 14,12 21,21 14.5,21"/></svg>
    </a>
    <a href="https://x.com/WouterVisscher" target="_blank" rel="noopener" aria-label="X / Twitter" title="X / Twitter" data-brand="twitter">
      <i class="fa-brands fa-x-twitter" aria-hidden="true"></i>
    </a>
    <a href="https://www.instagram.com/woutervisscher" target="_blank" rel="noopener" aria-label="Instagram" title="Instagram" data-brand="instagram">
      <i class="fa-brands fa-instagram" aria-hidden="true"></i>
    </a>
    <a href="https://www.facebook.com" target="_blank" rel="noopener" aria-label="Facebook" title="Facebook" data-brand="facebook">
      <i class="fa-brands fa-facebook" aria-hidden="true"></i>
    </a>
    <a rel="me noopener" href="https://mastodon.social/@WouterVisscher" target="_blank" aria-label="Mastodon" title="Mastodon" data-brand="mastodon">
      <i class="fa-brands fa-mastodon" aria-hidden="true"></i>
    </a>
    <a href="https://open.spotify.com/user/112297846?si=40ac1fd8c1d34c74" target="_blank" rel="noopener" aria-label="Spotify" title="Spotify" data-brand="spotify">
      <i class="fa-brands fa-spotify" aria-hidden="true"></i>
    </a>
    <a href="https://www.mixcloud.com/DJRetard/" target="_blank" rel="noopener" aria-label="Mixcloud" title="Mixcloud" data-brand="mixcloud">
      <i class="fa-brands fa-mixcloud" aria-hidden="true"></i>
    </a>
    <a href="https://soundcloud.com/djreethard" target="_blank" rel="noopener" aria-label="SoundCloud" title="SoundCloud" data-brand="soundcloud">
      <i class="fa-brands fa-soundcloud" aria-hidden="true"></i>
    </a>
  </nav>

  <footer class="foot">
    <span>djretard.nl &middot; <span id="year"><?= date('Y') ?></span></span>
  </footer>
</main>

<script>
  (function () {
    var btn = document.getElementById('themeToggle');
    if (btn) {
      btn.addEventListener('click', function () {
        var cur = document.documentElement.getAttribute('data-theme') === 'light' ? 'light' : 'dark';
        var next = cur === 'light' ? 'dark' : 'light';
        document.documentElement.setAttribute('data-theme', next);
        try { localStorage.setItem('theme', next); } catch (e) {}
      });
    }

  })();
</script>

</body>
</html>
