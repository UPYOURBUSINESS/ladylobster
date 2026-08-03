# Lettertypen (zelf hosten, WOFF2, Latin-subset)

De richtlijnen eisen **zelf-gehoste** fonts (geen Google Fonts CDN, i.v.m. AVG),
in **WOFF2**, **gesubset op Latin**, met `font-display: swap`, en **twee**
bestanden `preload`. `theme.json` en `functions.php` verwachten precies twee
bestanden op deze plek:

```
fraunces-variable-latin.woff2   ← koppen (Fraunces, gewichten 500–600)
inter-variable-latin.woff2      ← tekst/UI (Inter, gewichten 400–600)
```

> **Let op:** binaire fontbestanden zitten bewust **niet** in deze repository.
> Voeg ze hieronder toe vóór livegang. Zolang ze ontbreken, valt de site terug
> op de systeem-serif/sans uit de fallbackstack — de site blijft werken.

## Ophalen en subsetten

Beide fonts zijn gratis (SIL Open Font License):

- Fraunces — https://github.com/undercasetype/Fraunces
- Inter — https://github.com/rsms/inter

Subset met [`fonttools`](https://github.com/fonttools/fonttools):

```bash
pip install fonttools brotli

# Fraunces (variabel, alleen wght-as, Latin)
pyftsubset Fraunces.ttf \
  --output-file=fraunces-variable-latin.woff2 \
  --flavor=woff2 \
  --layout-features='*' \
  --unicodes="U+0000-00FF,U+0131,U+0152-0153,U+2000-206F,U+2074,U+20AC,U+2122,U+2212,U+2215" \
  --name-IDs='' --drop-tables+=DSIG

# Inter (variabel, wght-as, Latin)
pyftsubset Inter.ttf \
  --output-file=inter-variable-latin.woff2 \
  --flavor=woff2 \
  --layout-features='*' \
  --unicodes="U+0000-00FF,U+0131,U+0152-0153,U+2000-206F,U+2074,U+20AC,U+2122,U+2212,U+2215" \
  --name-IDs='' --drop-tables+=DSIG
```

Controleer daarna dat elk bestand ruim onder ~40 kB blijft, zodat de
`preload` de LCP niet vertraagt. De `@font-face`-regels (met `font-display: swap`
en de `font-weight`-range) staan in `theme.json`; de twee `preload`-links worden
gezet in `functions.php`.
