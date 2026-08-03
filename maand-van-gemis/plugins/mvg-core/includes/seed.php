<?php
/**
 * Seeder: zet het voorlopige programma 2026 klaar bij activatie (alleen als er
 * nog geen onderdelen zijn). Tijden, prijzen en capaciteit blijven bewust leeg —
 * die staan nog niet vast (zie OPENSTAAND.md). De site toont daar nette
 * placeholders ("Tijd volgt"), nooit verzonnen feiten.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function mvg_seed_programma() {
	$bestaand = get_posts( array( 'post_type' => 'programmaonderdeel', 'posts_per_page' => 1, 'fields' => 'ids', 'post_status' => 'any' ) );
	if ( $bestaand ) { return; }

	$items = array(
		array(
			'title'   => 'Allerzielenconcert',
			'content' => "Op Allerzielen klinkt muziek in de Nieuwe Badkapel: een avond waarop we samen stilstaan bij wie we missen. De muziek doet wat woorden vaak niet kunnen.\n\nJe hoeft niets voor te bereiden of te kennen. Kom binnen, ga zitten, en laat de klanken hun werk doen.",
			'meta'    => array( 'datum' => '2026-10-31', 'type' => 'concert', 'aanmeldplicht' => 'ja', 'prijs' => 'Vrijwillige bijdrage', 'wachtlijst' => 'ja', 'samenvatting' => 'Een concert op Allerzielen: muziek als ruimte om stil te staan bij wie je mist. Iedereen welkom.' ),
		),
		array(
			'title'   => 'Stiltevieringen',
			'content' => "Vier woensdagavonden achter elkaar houden we een korte stilteviering van ongeveer een half uur: stilte, muziek en één gelezen tekst. Geen preek, geen verplichtingen.\n\nJe hoeft je niet aan te melden en je mag komen en gaan wanneer je wilt. Loop gerust binnen.",
			'meta'    => array( 'datum' => '2026-11-04', 'datumchips' => '2026-11-04,2026-11-11,2026-11-18,2026-11-25', 'type' => 'viering', 'aanmeldplicht' => 'nee', 'prijs' => 'Gratis', 'duur' => 'ongeveer 30 minuten', 'samenvatting' => 'Vier woensdagen: een half uur stilte, muziek en één tekst. Vrije inloop, geen aanmelding nodig.' ),
		),
		array(
			'title'   => "Symposium 'Het is Groter dan ik'",
			'content' => "Een symposium over de zoektocht naar mentale weerbaarheid van jongeren. Voor jongeren zelf, ouders en professionals uit zorg en onderwijs.\n\nHet volledige dagprogramma met sprekers en tijden volgt zodra het vaststaat.",
			'meta'    => array( 'datum' => '2026-11-14', 'type' => 'kennis', 'aanmeldplicht' => 'ja', 'prijs' => 'Gratis', 'wachtlijst' => 'ja', 'samenvatting' => 'Symposium over mentale weerbaarheid van jongeren — de zoektocht naar houvast. Voor jongeren, ouders en professionals.' ),
		),
		array(
			'title'   => 'Hoe regel je je uitvaart',
			'content' => "Een praktische, geruststellende avond over wat er komt kijken bij het regelen van een uitvaart. Wat kun je zelf vastleggen, welke keuzes zijn er, en hoe help je je nabestaanden?\n\nLet op: deze avond valt samen met een stilteviering. De tijden staan op de detailpagina zodra ze bekend zijn.",
			'meta'    => array( 'datum' => '2026-11-18', 'type' => 'praktisch', 'aanmeldplicht' => 'ja', 'prijs' => 'Gratis', 'samenvatting' => 'Een praktische avond over het regelen van je uitvaart: keuzes, kosten en hoe je je nabestaanden helpt.' ),
		),
		array(
			'title'   => "Manu Keirse — 'Helpen bij verlies en verdriet'",
			'content' => "Manu Keirse is een van de bekendste stemmen over rouw en verlies in het Nederlandse taalgebied. In deze lezing deelt hij hoe je iemand kunt bijstaan die verdriet draagt — en hoe je dat bij jezelf doet.\n\nBio, publicaties en portretfoto volgen.",
			'meta'    => array( 'datum' => '2026-11-28', 'type' => 'kennis', 'aanmeldplicht' => 'ja', 'spreker' => 'Manu Keirse', 'prijs' => 'Gratis', 'wachtlijst' => 'ja', 'samenvatting' => 'Lezing door Manu Keirse over helpen bij verlies en verdriet — bij een ander, en bij jezelf.' ),
		),
	);

	foreach ( $items as $it ) {
		$pid = wp_insert_post( array(
			'post_type'    => 'programmaonderdeel',
			'post_status'  => 'publish',
			'post_title'   => $it['title'],
			'post_content' => $it['content'],
		) );
		if ( $pid && ! is_wp_error( $pid ) ) {
			foreach ( $it['meta'] as $k => $v ) {
				update_post_meta( $pid, '_mvg_' . $k, $v );
			}
			// Standaard locatie invullen.
			update_post_meta( $pid, '_mvg_locatie', 'Nieuwe Badkapel, Nieuwe Parklaan 90, Den Haag' );
		}
	}
}
