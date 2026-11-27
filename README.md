# Hostinec Monastery – web

PHP + SCSS + vanilla JS, bez databázy. Beží na Websupporte (Apache, PHP 8.0+).

## Pred spustením – doplniť v `inc/config.php`
- `form_to` – e-mail, kam majú chodiť dopyty z formulárov (bez neho formulár vyzve volať).
- `form_from` – odosielateľ z vašej domény, napr. `web@vasadomena.sk` (schránka musí existovať na Websupporte).
- `hours` – **overte otváracie hodiny**, sú tam predvyplnené orientačne.
- `lunch` – čas výdaja denného menu.
- `email`, `facebook`, `instagram`, `operator` (obchodné meno + IČO pre GDPR) – voliteľné.

## Nahratie na Websupport
1. Cez FTP / správcu súborov nahrajte obsah priečinka do `web/` (root domény).
   Netreba nahrávať: `assets/scss/`, `oslava1/`, `priestory/`, pôvodné `*.jpg`/`.png` v roote, `README.md`.
2. Priečinok `data/` musí byť zapisovateľný (štandardne je).
3. Po zapnutí SSL odkomentujte presmerovanie na HTTPS v `.htaccess` a doplňte Sitemap do `robots.txt`.

## Denné menu – administrácia
- Adresa: `https://vasadomena.sk/admin/`
- Heslo zmeníte: `php -r "echo password_hash('NOVE_HESLO', PASSWORD_DEFAULT);"` → výsledok vložte do `admin_password_hash`.
- Tlačidlo „Nastaviť na budúci týždeň“ nastaví dátumy, jedlá prepíšete a uložíte.
- Na webe sa automaticky zvýrazní dnešný deň; mimo platnosti menu sa zobrazí upozornenie.

## Úprava štýlov
```
sass assets/scss/style.scss assets/css/style.css --style=compressed --no-source-map
```
