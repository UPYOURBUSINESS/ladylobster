# QA-rapport — Maand van Gemis

Dit rapport toetst de bouw aan de checklists uit hoofdstuk 13 en 18 van de
stijlrichtlijnen. Twee soorten controles:

- ✅ **Statisch geverifieerd** — na te lezen in de code van deze repository.
- 🔎 **Uit te voeren op de live installatie** — vereist een draaiende WordPress
  met de fonts en echte content. De bouw is er expliciet op ingericht; de test
  zelf moet nog draaien vóór livegang.

Hard uitgangspunt bij twijfel: eerst toegankelijkheid, dan duidelijkheid, dan
rust, dan schoonheid.

---

## 1. Contrast (WCAG 1.4.3 / 1.4.11)

Alle gebruikte tekst/achtergrond-combinaties komen uit de contrastmatrix (§4.4)
en zijn ✅ in de code aangehouden:

| Combinatie | Ratio | Gebruik in de site |
|---|---|---|
| `ink-900` op `sand-100` | 13,32 | Bodytekst op de pagina |
| `ink-900` op `white` | 14,99 | Tekst in kaarten/formulier |
| `primary-600` op `white` | 7,05 | Links, secundaire knop |
| `accent-700` op `white`/`sand-100` | 6,99 / 6,21 | Datumlabel op kaart |
| `accent-600` op `white`/`sand-100` | 5,32 / 4,73 | Primaire knop (witte tekst), focusring |
| wit op `accent-600` | 5,32 | Knoptekst |
| wit op `ink-900` | 14,99 | Tekst in hero/CTA/footer |
| `primary-200` op `ink-900` | 9,47 | Subtekst op donker |
| `accent-300` op `ink-900` | 7,36 | Accent/eyebrow op donker |

Bewaakte verboden combinaties (✅ niet gebruikt): `accent-600` op `ink-900`
(2,8:1), `accent-600` als tekst op `sand-300`/`primary-100`, `accent-600` op
donker. De primaire "op donker"-knop gebruikt `accent-600` als **vlak** met
**witte tekst** (5,32:1), niet accent-600 als tekst op donker.

- 🔎 **Tekst op foto's**: hero en detailhero leggen altijd de overlay
  `linear-gradient(rgba(15,42,52,.35) → .78)` over het beeld. Meet het
  werkelijke contrast op de definitieve foto's (§8.2) zodra die er zijn.

## 2. Tapdoelen ≥ 44×44px (WCAG 2.5.8)

✅ In CSS afgedwongen: knoppen `min-height: var(--tap-min)` (44px), navigatie- en
footerlinks `min-height: 44px`, hamburger en menu-sluitknop 48×48px, checkboxes/
radio's 24px met 44px klikrij (`.mvg-check` min-height 44px), sociale iconen
44×44px, sticky-CTA-knop 44px. Tussenruimte ≥ 8px via de spacing-tokens.

## 3. Focus zichtbaar (WCAG 2.4.7 / 2.4.11)

✅ `:focus-visible { outline: 3px solid var(--focus-ring); outline-offset: 2px }`
globaal; op donkere secties `--accent-300`. Focus wordt nooit uitgezet.
`scroll-margin-top: 6rem` op ankerdoelen zodat de sticky header de focus niet
afdekt. Reveal-elementen worden zichtbaar zodra ze focus-within krijgen
(`motion.css`), zodat toetsenbordfocus nooit op onzichtbare inhoud landt.

## 4. Toetsenbord & menu (WCAG 2.1.1 / 2.4.3)

✅ Skip-link ("Direct naar de inhoud") is het eerste focusbare element en linkt
naar `#inhoud`. Mobiel menu is een `<details>` (werkt zonder JS); `motion.js`
voegt Escape-sluiten, focus-trap (Tab/Shift+Tab) en `overflow:hidden` op de body
toe. Accordions zijn native `<details>/<summary>` — volledig toetsenbord­bedien­
baar. 🔎 Loop de hele site na met alleen het toetsenbord op de live site.

## 5. Semantiek (WCAG 1.3.1)

✅ `header/nav/main/section/footer`, één `<h1>` per pagina, geen overgeslagen
kopniveaus, feiten in `<dl>` (`.mvg-facts`), echte `<label for>`-koppelingen,
`<address>` voor adres, `aria-current="page"` op de actieve navigatie, iconen
`aria-hidden="true"` naast tekst. `<html lang="nl">` levert WordPress via
`language_attributes()`.

## 6. Beweging / reduced motion (§12)

✅ `@media (prefers-reduced-motion: reduce)` forceert alle animaties/transities
naar `.01ms` en zet `[data-reveal]` op zichtbaar. `motion.js` leest
`matchMedia('(prefers-reduced-motion: reduce)')` en maakt dan géén observers en
zet géén `js-motion`-klasse — alles staat meteen in eindtoestand. Reveals raken
alleen `transform`/`opacity` (geen CLS). Reveals spelen één keer (`unobserve`).
Geen effect langer dan 800ms. Zie `MOTION.md`.

## 7. Gedrag zonder JavaScript / zonder afbeeldingen

✅ **JS uit**: alle inhoud zichtbaar (geen `js-motion` = geen verborgen reveals),
menu werkt als `<details>`, accordions werken, en het **aanmeldformulier post
server-side** (verwerking in `form.php` op `template_redirect`) — inclusief
validatie, foutsamenvatting en behoud van ingevulde gegevens. ✅ **Afbeeldingen
uit**: alt-teksten beschrijven de inhoud; decoratief beeld heeft `alt=""`; hero
en kaarten houden hun ruimte via `aspect-ratio` + `width/height`, dus geen
layout shift.

## 8. Responsief gedrag (§7.2)

✅ Per component in CSS geregeld en te controleren op de genoemde breedtes:

| Breedte | Verwacht | Status |
|---|---|---|
| 320 / 360 / 390 / 414 px | 1 kolom; header niet sticky, hamburger + zichtbare Aanmelden-knop; knoppen volle breedte < 480px; sticky CTA-balk onderaan met safe-area | ✅ CSS / 🔎 meten |
| 768 px | 2 kolommen kaarten; header sticky 72px; hero gecentreerd | ✅ CSS / 🔎 meten |
| 1024 px | 3 kolommen; header 80px→64px na scroll; detailpagina 8/12 + sticky aanmeldkaart 4/12 | ✅ CSS / 🔎 meten |
| 1280 / 1440 / 1920 px | max 3 kolommen (nooit 4); content stopt bij containerbreedte, zijmarges groeien | ✅ CSS / 🔎 meten |

- 🔎 **Geen horizontale scroll ≥ 320px**: controleer met
  `document.body.scrollWidth` op elke breedte (verwacht ✔ — geen vaste breedtes
  breder dan de viewport in de code).

## 9. Zoom & tekstafstand (WCAG 1.4.4 / 1.4.10 / 1.4.12)

- 🔎 **200% en 400% zoom op 1280px**: geen tekst in beeld, containers gebruiken
  `max-width` in `rem`/`ch` en geen vaste pixelhoogtes op tekst → verwacht heel.
- 🔎 **Tekstafstand** (regel 1,5× / alinea 2× / letter 0,12em / woord 0,16em):
  geen vaste hoogtes op tekstcontainers → verwacht geen afgeknipte tekst.
- ✅ Geen tekst onder 14px (kleinste tokens: `--fs-meta` 14px, `--fs-small` 15px).
  Invoertekst is 16px (voorkomt iOS-zoom).

## 10. Formulier (§10)

✅ Eén stap, labels boven het veld, optionele velden met "(optioneel)",
veldhoogte 48px, invoer 16px, focus 2px `--primary-600` + focusring, correcte
`type`/`inputmode`/`autocomplete`. Validatie server-side met menselijke
foutteksten ("Vul een e-mailadres in waarop je de bevestiging kunt ontvangen"),
`role="alert"`-samenvatting bovenaan, `aria-invalid` + `aria-describedby` op foute
velden, behoud van invoer. Honeypot + tijdslot (geen reCAPTCHA). Nieuwsbrief
standaard uit. Capaciteit/vol/wachtlijst, geen schaarste-teller.
- 🔎 Test op de live site: invullen → bevestigingspagina → bevestigingsmail
  (met .ics) → interne notificatie → CSV-export; plus foutscenario en het
  volle-capaciteitsscenario.

## 11. SEO / schema

✅ `schema.org/Event` JSON-LD per onderdeel met `name`, `startDate`,
`eventAttendanceMode`, `eventStatus`, `location`, `organizer` (link
nieuwebadkapel.nl) en `offers` (aanmeld-URL) — alleen uitgevoerd als datum
(en voor `offers`: bedrag) is ingevuld, zodat de markering nooit afwijkt van de
pagina. `/bedankt/` op `noindex`. Open Graph + Twitter Card per onderdeel.
- 🔎 Valideer met de Rich Results Test zodra tijden/prijzen vaststaan.

## 12. Performance (§15) — 🔎 op live te meten

Ingericht op de doelen (LCP < 2,0s, INP < 200ms, CLS < 0,05, home < 1,0 MB,
< 45 requests, Lighthouse ≥ 90): ongebundelde CSS in vaste volgorde, één
`motion.js` (3,5 kB) met `defer`, zelf-gehoste WOFF2 met `preload` (2 bestanden)
en `font-display: swap`, hero `fetchpriority="high"` + rest `loading="lazy"`,
`aspect-ratio`/`width`/`height` op alle beelden (geen CLS), statische kaart met
link i.p.v. Maps-embed, geen externe scripts op de kritieke route. Meet met
Lighthouse mobiel na het toevoegen van fonts en echte, gecomprimeerde beelden
(WebP/AVIF).

## 13. Nog handmatig te doen vóór livegang

- Fonts toevoegen (`assets/fonts/LEESMIJ.md`).
- Echte beelden, tijden, prijzen, capaciteit en sprekers invullen
  (`OPENSTAAND.md`).
- axe DevTools / WAVE draaien (0 fouten), NVDA/VoiceOver op home, programma,
  detail en formulier (incl. foutscenario).
- Testmatrix §18.2: browsers (Chrome/Safari/Firefox/Edge + iOS/Android), echte
  apparaten, trage 4G, JS uit, afbeeldingen uit, donker systeemthema.
- E-mailtest in Gmail/Outlook/Apple Mail (niet in spam) — vereist SMTP.
