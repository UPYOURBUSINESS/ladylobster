# Maand van Gemis — website

Campagnewebsite voor de **Maand van Gemis 2026** (31 oktober – 28 november) van
de **Nieuwe Badkapel – Zorgvlietkerk**, Nieuwe Parklaan 90, 2587 BV Den Haag.
Gebouwd als zelfstandig **WordPress-blockthema (Full Site Editing)** plus de
plugin **`mvg-core`**, voor een eigen installatie op
`maandvangemis.nieuwebadkapel.nl`.

## Wat zit erin

```
maand-van-gemis/
├── themes/maand-van-gemis/     ← het blockthema (FSE)
│   ├── theme.json              ← ALLE tokens (kleur, type scale, spacing)
│   ├── style.css               ← themaheader
│   ├── functions.php           ← enqueue CSS/JS + fonts preload + patterns
│   ├── templates/              ← front-page, single/archive programmaonderdeel,
│   │                             page + 6 paginasjablonen, 404, index
│   ├── parts/                  ← header, footer
│   ├── patterns/               ← alle secties (PHP-patterns, dynamisch)
│   └── assets/                 ← css/ (tokens, base, components, motion),
│                                 js/motion.js, fonts/, img/
└── plugins/mvg-core/           ← content + logica (overleeft themawissel)
    ├── mvg-core.php
    └── includes/               ← cpt, meta, capacity, render, form, ics,
                                  csv-export, schema, mail-template, seed, helpers
```

Losse documenten: `BEHEER.md`, `OPENSTAAND.md`, `MOTION.md`, `QA.md`.

## Installatie

1. **Plugin** — kopieer `plugins/mvg-core/` naar `wp-content/plugins/mvg-core/`
   en activeer "MvG Core" onder Plugins. Bij activatie worden het custom post
   type `programmaonderdeel`, de aanmeldingen-opslag en het voorlopige programma
   2026 (met placeholders) aangemaakt.
2. **Thema** — kopieer `themes/maand-van-gemis/` naar
   `wp-content/themes/maand-van-gemis/` en activeer het onder Weergave → Thema's.
3. **Fonts** — voeg de twee WOFF2-bestanden toe in
   `themes/maand-van-gemis/assets/fonts/` (zie de `LEESMIJ.md` daar). Zonder
   fonts valt de site terug op systeemletters; met fonts klopt de huisstijl.
4. **Pagina's** — maak de pagina's uit de sitemap aan en kies per pagina het
   bijbehorende sjabloon (Pagina-attributen → Sjabloon):

   | Pagina (slug) | Sjabloon |
   |---|---|
   | `aanmelden` | Aanmelden |
   | `bedankt` | Bedankt (noindex) |
   | `praktisch` | Praktisch |
   | `over` | Over |
   | `contact` | Contact |
   | `privacy` | Privacy |

   Stel bij Instellingen → Lezen de homepage in op een statische pagina met
   sjabloon *front-page* (of laat WordPress `front-page.html` automatisch
   gebruiken). Het programma-overzicht staat op het CPT-archief `/programma/`.
5. **Permalinks** — ga één keer naar Instellingen → Permalinks en klik opslaan
   (ververst de rewrite-regels voor `/programma/` en de `.ics`-links).
6. **E-mail (belangrijk)** — installeer een **SMTP-plugin** (bijv. WP Mail SMTP)
   met een EU-mailserver, zodat bevestigingsmails niet in spam belanden. Stel de
   afzender in op een NBK-adres. Zie ook `OPENSTAAND.md`.

## Ontwerpuitgangspunten (kort)

- **Tokens zijn de enige bron** voor kleur, type en ruimte (`theme.json` +
  `:root` in `tokens.css`). Geen losse hex- of pixelwaarden in templates.
- **Zo min mogelijk JavaScript**, vanilla, progressive enhancement. Site én
  formulier werken zonder JS. Geen externe scripts op de kritieke laadroute,
  geen animatiebibliotheek. Zie `MOTION.md`.
- **Toegankelijkheid is opleveringseis** (WCAG 2.2 AA). Zie `QA.md`.
- **Content komt uit het CPT** `programmaonderdeel`; home en programmapagina
  halen alles automatisch op, gesorteerd op datum. Nooit dubbel onderhouden.

## Huisstijlkleuren wijzigen

Het palet is een voorstel. Eén wijziging volstaat: pas de hex aan in
`theme.json` (`settings.color.palette`) en in `assets/css/tokens.css` (`:root`),
en herbereken daarna de contrastmatrix (`QA.md`). Alle overige tinten zijn van
`--primary-600` en `--ink-900` afgeleid.

## Techniek

- WordPress ≥ 6.5, PHP ≥ 8.0.
- Geen build-stap: CSS en JS worden ongebundeld geladen in vaste volgorde
  (tokens → base → components → motion).
- `color-scheme: light` bewust geforceerd (light-only, geen half-af donker thema).
