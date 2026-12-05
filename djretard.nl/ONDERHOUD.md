# Onderhoudsmodus

Upload `index.php`, `config.php`, `maintenance.php`, `maintenance.css`, `language.php`, `language-switch.php` en `styles.css` naar je PHP-hosting.

Pas in `config.php` de waarde van `enabled` aan:

```php
'enabled' => true, // Onderhoud aan.
'enabled' => false, // Onderhoud uit (gebruik slechts één van deze regels).
```

Ook `title`, `message` en `update` zijn daar aan te passen. Laat `update` leeg om deze mededeling te verbergen. Tekst wordt veilig als gewone tekst weergegeven. Gebruik bij een apostrof in een enkel aangehaalde PHP-tekst een backslash: `We zijn zo weer terug voor je favoriete DJ\'s.`

Pas de Engelse onderhoudsteksten aan onder `en` in `config.php`. Laat de Engelse `update` leeg om de mededeling in die taal te verbergen.

Open `/maintenance.php` om de pagina vooraf te bekijken. Met onderhoud uit geeft dit voorbeeld status 200; met onderhoud aan geeft de pagina status 503 en een `Retry-After`-header. De knop ‘Probeer opnieuw’ opent de homepage in de gekozen taal, waar de actuele instelling opnieuw wordt gecontroleerd.

`config.php` is een bestand dat je zelf bewerkt, geen inlog- of beheerpagina in de browser. De instellingen worden bij iedere aanvraag gelezen. De homepage en onderhoudspagina sturen `Cache-Control: no-store`; configureer een eventuele CDN of hostingcache ook om deze header te respecteren.

De onderhoudsmodus geldt voor deze homepage. Een afzonderlijk geïnstalleerd forum op `/community` wordt hierdoor niet geblokkeerd.
