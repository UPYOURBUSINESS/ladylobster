# Openstaande punten

Deze gegevens staan nog niet vast. Ze zijn in de site gebouwd als **velden met
een zichtbare placeholder** (oranje markering "volgt"), nooit als verzonnen
feit. Vul ze in via het beheer (zie `BEHEER.md`) zodra ze bekend zijn. De
nummering volgt Bijlage B van de stijlrichtlijnen.

## Per programmaonderdeel (organisatie)

| Onderdeel | Nog nodig |
|---|---|
| Allerzielenconcert | Aanvangstijd, duur, uitvoerenden; **wel/geen entree** en zo ja hoe betalen (iDEAL / ter plaatse / vrijwillige bijdrage). Nu ingevuld als "Vrijwillige bijdrage" — te bevestigen. |
| Stiltevieringen | Aanvangstijd en exacte duur (nu "ongeveer 30 minuten"). Vrije inloop staat vast: géén aanmelding. |
| Symposium 'Het is Groter dan ik' | Dagprogramma per tijdvak, sprekers + bio + portretfoto, aanvangstijd, capaciteit. |
| Hoe regel je je uitvaart | Aanvangstijd (let op: zelfde dag als een stilteviering), duur, spreker, **of aanmelden nodig is** (nu op "ja" gezet — te bevestigen). |
| Manu Keirse — lezing | Aanvangstijd, duur, bio + publicaties, portretfoto (licentie regelen), capaciteit. |

Voor **alle** onderdelen nog open: aanvangstijd, duur, kosten (gratis /
vrijwillige bijdrage / vast bedrag), aanmeldplicht ja/nee en maximale
capaciteit. Zolang leeg tonen kaart en detailpagina "Tijd volgt" / "Prijs volgt"
/ "Duur volgt".

## Inhoud en beeld

- **Sprekers, uitvoerenden en portretfoto's** — met toestemming/licentie. Bewaar
  een beeldenregister bij oplevering.
- **Hero- en kaartbeelden** (16:9 en 1:1 per onderdeel). Nu placeholders.
- **Echt citaat** van een bezoeker uit een eerdere editie, met toestemming — het
  citaat op de home is nu een gemarkeerd voorbeeld.
- **Cijfers terugblik vorige editie** (bezoekers, aantal onderdelen).
- **Of Gedachteniszondag en een wereldmuziekdienst** ook bij de maand horen
  (wel vermelden, ook zonder aanmelding).

## Merk, techniek en organisatie

1. **Officiële huisstijlkleuren van de Nieuwe Badkapel.** Het palet is een
   voorstel, afgeleid van nieuwebadkapel.nl. Verifieer `--primary-600` en
   `--ink-900` tegen het logobronbestand. **Eén wijziging volstaat:** pas de hex
   aan in `themes/maand-van-gemis/theme.json` (sectie `settings.color.palette`)
   én in `assets/css/tokens.css` (`:root`). Alle overige tinten zijn hiervan
   afgeleid; herbereken daarna de contrastmatrix (zie `QA.md`).
2. **Aanspreekvorm** — de hele site gebruikt "je"; formele bevestigings-/
   factuurmails mogen "u". Bevestigen.
3. **URL** — subdomein `maandvangemis.nieuwebadkapel.nl` (advies). Te bevestigen
   met hosting.
5. **Betaling** — bij entree: iDEAL via een betaalplugin (Mollie), anders ter
   plaatse of vrijwillige bijdrage. Per onderdeel expliciet vermelden.
7. **Telefoonnummer en e-mail** in header/footer/contact zijn placeholders
   (`070 - 000 00 00`). Vervangen door de echte gegevens.
8. **Beheer/rollen** — twee beheerders met 2FA, vrijwilligers als redacteur.
9. **Nieuwsbrief** — op welk systeem sluiten de opt-ins aan? De opt-in wordt nu
   via de hook `mvg_nieuwsbrief_optin` doorgezet en **niet** in de site-database
   opgeslagen. Koppel die hook aan het nieuwsbriefsysteem van de NBK.
11. **Analytics** — cookieloos/EU-gehost, zodat een cookiebanner achterwege
    blijft. Nog te kiezen en te plaatsen.
12. **Woordmerk/logo** voor het sub-merk (typografisch, op basis van Fraunces).

## E-mail (belangrijk)

Voor betrouwbare aflevering van bevestigingsmails is een **SMTP-plugin** nodig
(zie `README.md`). Zonder SMTP belandt de mail vaak in spam. Stel afzender in via
de filters `mvg_mail_from` / `mvg_mail_from_name` of de SMTP-plugin.
