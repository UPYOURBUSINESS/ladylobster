# Beweging — wat het doet en hoe je het uitzet

Alle bewegingsregels staan op één plek: `themes/maand-van-gemis/assets/css/motion.css`
en `themes/maand-van-gemis/assets/js/motion.js` (< 4 kB, `defer`, ongebundeld).

**Uitgangspunt:** zet je de animaties uit, dan mag niemand iets missen. Zonder
JavaScript of bij `prefers-reduced-motion: reduce` staat alles direct in zijn
eindtoestand. Beweging is een toevoeging, nooit een voorwaarde.

## Globale schakelaars (alles tegelijk uit)

| Manier | Effect |
|---|---|
| Systeem "verminder beweging" aan | `motion.js` zet geen `js-motion`-klasse en maakt geen observers; `motion.css` forceert alle animaties/transities naar `.01ms`. Alles is meteen zichtbaar. |
| JavaScript uit | `js-motion` wordt nooit gezet, dus reveals blijven op hun eindtoestand (zichtbaar). Menu werkt als gewone `<details>`. |
| `motion.js` niet laden | Idem. De site en het formulier werken volledig. |
| `motion.css` niet laden | Geen enkel effect; layout blijft identiek (reveals raken alleen `opacity`/`transform`). |

## Per effect

| Effect | Bestand / selector | Wat het doet | Uitzetten |
|---|---|---|---|
| **Reveal** (basis) | `.js-motion [data-reveal]` | Fade + 12px omhoog, 600ms, `--ease-soft`. Speelt één keer (`unobserve`). | Verwijder `data-reveal` of laad `motion.js` niet. |
| **Stagger** | `[data-reveal-group] > [data-reveal]:nth-child(4n+…)` | 0/70/140/210ms binnen één groep (mobiel gehalveerd). Max 4 stappen. | Verwijder `data-reveal-group` van de container. |
| **Hero binnenkomst** | `.js-motion .mvg-hero__col > *` | Eyebrow→titel→lead→knoppen, stagger 80ms, 600ms, start bij load. | — (valt weg zonder `js-motion`). |
| **Hero-beeld zoom** | `.mvg-hero__media img` | Eén keer `scale(1.06)→1` in 1200ms. Daarna stil. | Verwijder de `mvg-hero-zoom`-keyframe. |
| **Hero scroll-fade** | `@supports (animation-timeline: view())` | Tekst vervaagt naar 0,35 + −20px over eerste 60% hero-exit. Alleen ≥768px. Stille fallback. | Browser zonder scroll-driven animations doet niets. |
| **Header comprimeren** | `.mvg-header.is-compact` via sentinel-IO | 80→64px + `backdrop-filter` + onderrand na 120px scroll. 250ms. | Verwijder de sentinel-observer in `motion.js`. |
| **Leesvoortgangsbalk** | `.mvg-progress` + `scroll()` | 3px balk in `--accent-600`, alleen detail/programma. Geen fallback nodig. | Verwijder `.mvg-progress` uit de template. |
| **Kaart-hover** | `@media (hover: hover) .mvg-card:hover` | 2px omhoog, schaduw, titel onderstreept, beeld `scale(1.03)`. 200ms. Uit op touch. | Alleen op apparaten met echte hover. |
| **Signatuurlijn** | `.mvg-signature.is-visible` | 1px lijn groeit `scaleX(0→1)` in 700ms, lichtpunt verschijnt. Max 2×/pagina. | Zonder JS staat de lijn gewoon voluit. |
| **Formulierfout** | `.mvg-error[data-just-shown]` | Fade + 4px omlaag, 200ms. Geen schudden/knipperen. | Verwijder `data-just-shown`. |
| **Menu-overlay** | `.mvg-menu li` | Fade + 8px omhoog per item, stagger 40ms. Escape sluit, focus-trap. | Werkt zonder JS als statische `<details>`. |
| **Bedankt-vinkje** | `.mvg-checkmark` | SVG tekent zich uit in 500ms (`stroke-dashoffset`). Enige "gebeurtenis". | Bij reduced motion staat het vinkje meteen af. |
| **Ankerlinks** | `html { scroll-behavior: smooth }` | Zacht scrollen naar ankers. | Uit bij reduced motion (`scroll-behavior: auto`). |

## Wat bewust NIET gebouwd is

Geen parallax, cursor-followers, scroll-hijacking, smooth-scroll-library,
auto-carrousels, bewegende video achter tekst, letter-voor-letter tekst,
tellers die omhoog tikken, confetti, hover-tilt, marquees, glow/shimmer, of
inzwaaiende elementen. Geen animatiebibliotheek (GSAP/AOS/Lenis/Framer). Geen
enkel effect duurt langer dan 800ms.

## Prestatie

Reveals raken alleen `transform`/`opacity` → geen layout shift (CLS blijft 0).
`will-change` wordt niet standaard gezet. Eén gedeelde `IntersectionObserver`
voor alle reveals. De scroll-listener (alleen voor de mobiele sticky CTA) is
`passive` en rAF-throttled; layout-eigenschappen worden gecachet.
