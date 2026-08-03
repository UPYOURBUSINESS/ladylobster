# Beheerhandleiding — Maand van Gemis

Voor de beheerder/vrijwilliger van de Nieuwe Badkapel. Je hebt geen code nodig.
Deze handleiding past op vier pagina's en behandelt de drie meest voorkomende
taken: een onderdeel toevoegen of wijzigen, iets op "vol" zetten, en
aanmeldingen exporteren.

---

## 1. Een programmaonderdeel toevoegen of wijzigen

1. Log in op WordPress (`/wp-admin`).
2. Klik links op **Programma → Nieuw onderdeel** (of open een bestaand onderdeel
   om het te wijzigen).
3. Vul de **titel** bovenaan in (bijv. *Manu Keirse — 'Helpen bij verlies en
   verdriet'*). Schrijf de naam voluit en correct.
4. Schrijf in het grote tekstvak de **volledige omschrijving** (wat gebeurt er,
   hoe verloopt het, hoe lang duurt het). Gebruik korte zinnen en gewone taal.
5. Scroll naar het blok **Details programmaonderdeel** en vul in:

   | Veld | Toelichting |
   |---|---|
   | **Datum** | De hoofddatum. Wordt gebruikt voor de sortering en voor Google. |
   | **Extra datums** | Alleen voor reeksen zoals de stiltevieringen: ISO-datums met komma, bijv. `2026-11-04,2026-11-11,2026-11-18,2026-11-25`. Het onderdeel toont dan datumchips in plaats van één datum. |
   | **Starttijd** | Laat leeg als nog niet bekend — de site toont dan netjes "Tijd volgt". |
   | **Duur** | Bijv. "90 minuten". |
   | **Type** | Concert, Viering, Kennis of Praktisch. Bepaalt de gekleurde streep en het label. |
   | **Prijs (tekst)** | Altijd invullen, ook als het gratis is: "Gratis", "Vrijwillige bijdrage" of "€ 10". |
   | **Prijs (bedrag €)** | Alleen een getal, voor Google (bijv. `0` of `10`). Moet kloppen met de tekstprijs. |
   | **Aanmelden nodig** | "Ja" of "Nee — vrije inloop". Bij vrije inloop vraagt de site geen gegevens. |
   | **Capaciteit** | Maximum aantal plaatsen. `0` = geen limiet. |
   | **Wachtlijst** | Of bezoekers zich op een wachtlijst mogen zetten als het vol is. |
   | **Samenvatting** | Max. 220 tekens. Verschijnt op de kaart én als Google-omschrijving. |
   | **Spreker(s)** | Naam. Laat leeg als er geen spreker is. |
   | **Toegankelijkheid** | Bijv. "Rolstoeltoegankelijk, ringleiding aanwezig". |
   | **Beeld 16:9 / 1:1** | Het media-ID van de afbeelding (zie hieronder). |

6. **Afbeelding toevoegen:** ga naar **Media → Nieuw bestand toevoegen**, upload
   de foto, klik erop en lees rechts het **ID** af (staat in de URL, bijv.
   `item=123`). Vul dat getal in bij *Beeld 16:9 (ID)*. Gebruik liggende foto's
   van ongeveer 1200×675 px. Geef elke foto een korte, beschrijvende alt-tekst.
7. Klik rechtsboven op **Publiceren** (of **Bijwerken**).

De home- en programmapagina werken zich automatisch bij — je hoeft niets dubbel
te doen.

> **Tip:** velden die je leeglaat, tonen op de site een nette "volgt"-melding,
> nooit een lege plek. Vul verzonnen tijden of prijzen dus nooit in.

---

## 2. Een onderdeel op "vol" zetten

Er zijn twee manieren:

**Automatisch (aanbevolen).** Vul bij het onderdeel een **Capaciteit** in
(bijv. 80). Zodra er evenveel aanmeldingen zijn, verschijnt overal automatisch
de status **Vol**: op de kaart, op de detailpagina en in het formulier. Staat
*Wachtlijst* op "Ja", dan kunnen mensen zich alsnog op de wachtlijst zetten.

**Handmatig.** Wil je een onderdeel sluiten los van het aantal aanmeldingen, zet
dan de **Capaciteit** op `1` en zorg dat er al één aanmelding is — of haal het
vinkje "Aanmelden nodig" weg als het geen aanmelding meer moet vragen. (Voor een
echte "handmatig gesloten"-schakelaar: neem contact op met de bouwer.)

De site toont "Vol" altijd met **icoon én tekst** — kleur alleen zou niet genoeg
zijn. Er verschijnt bewust **geen** teller als "nog 4 plekken"; dat past niet bij
dit evenement.

---

## 3. Aanmeldingen bekijken en exporteren

1. Ga naar **Programma → Aanmeldingen** om alle aanmeldingen te zien.
2. Ga naar **Programma → Exporteren (CSV)**.
3. Klik op **Alle aanmeldingen downloaden** voor de complete gastenlijst, of
   kies onder *Per onderdeel* een specifiek onderdeel.
4. Open het CSV-bestand in Excel of Numbers. Het bevat naam, e-mail, aantal,
   telefoon, gekozen onderdelen (met eventueel "(wachtlijst)"), status, wensen en
   of iemand de nieuwsbrief wil.

> **Privacy:** aanmeldgegevens worden automatisch verwijderd, uiterlijk drie
> maanden na afloop van de maand. Nieuwsbrief-opt-ins gaan naar het
> nieuwsbriefsysteem, niet naar de site-database. Deel exportbestanden alleen met
> wie ze nodig heeft en bewaar ze niet langer dan nodig.

---

## 4. Overig

- **Een nieuwsbericht plaatsen:** Berichten → Nieuw bericht (verschijnt op het
  standaard blogoverzicht).
- **Iemand afmelden:** verwijder de betreffende aanmelding onder *Aanmeldingen*,
  of laat de bezoeker de afmeldlink uit de bevestigingsmail gebruiken.
- **Bevestigingsmails komen niet aan?** Controleer of de SMTP-plugin actief en
  correct ingesteld is (zie `README.md`). Zonder SMTP belandt mail vaak in spam.
- **Rollen:** geef vrijwilligers de rol *Redacteur* (mogen content bewerken),
  houd *Beheerder* bij één of twee personen, met tweestapsverificatie. Geen
  gedeelde accounts.

Vragen die hier niet in staan? Noteer ze en leg ze voor aan de bouwer; wijk niet
stilzwijgend af van de richtlijnen.
