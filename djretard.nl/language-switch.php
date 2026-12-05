<nav class="language-switch" aria-label="<?= $isEnglish ? 'Language' : 'Taal' ?>">
  <a href="?lang=nl" hreflang="nl" aria-label="<?= $isEnglish ? 'Dutch' : 'Nederlands' ?>" title="<?= $isEnglish ? 'Dutch' : 'Nederlands' ?>"<?= !$isEnglish ? ' aria-current="page"' : '' ?>>
    <svg viewBox="0 0 30 18" width="30" height="18" aria-hidden="true">
      <path fill="#AE1C28" d="M0 0h30v6H0z"/>
      <path fill="#fff" d="M0 6h30v6H0z"/>
      <path fill="#21468B" d="M0 12h30v6H0z"/>
    </svg>
  </a>
  <a href="?lang=en" lang="en" hreflang="en" aria-label="English" title="English"<?= $isEnglish ? ' aria-current="page"' : '' ?>>
    <svg viewBox="0 0 60 36" width="30" height="18" aria-hidden="true">
      <path fill="#012169" d="M0 0h60v36H0z"/>
      <path stroke="#fff" stroke-width="7" d="m0 0 60 36m0-36L0 36"/>
      <path stroke="#C8102E" stroke-width="2" d="m0 1 30 18m0-2 30 18M60 1 30 19m0-2L0 35"/>
      <path stroke="#fff" stroke-width="12" d="M30 0v36M0 18h60"/>
      <path stroke="#C8102E" stroke-width="7" d="M30 0v36M0 18h60"/>
    </svg>
  </a>
</nav>
