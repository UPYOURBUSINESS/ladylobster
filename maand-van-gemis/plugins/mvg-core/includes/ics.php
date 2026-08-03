<?php
/**
 * .ics-generatie ("Zet in mijn agenda") per onderdeel of per aanmelding.
 * Bereikbaar via ?mvg_ics=<onderdeel_id> of ?mvg_ics_aanmelding=<token>.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function mvg_ics_escape( $text ) {
	$text = str_replace( array( "\\", ",", ";", "\n" ), array( "\\\\", "\\,", "\\;", "\\n" ), $text );
	return $text;
}

/** Bouw een VEVENT voor een onderdeel. */
function mvg_ics_event( $onderdeel_id ) {
	$loc   = mvg_locatie();
	$datum = mvg_meta( $onderdeel_id, 'datum' );
	$tijd  = mvg_meta( $onderdeel_id, 'starttijd' ) ?: '00:00';
	if ( ! $datum ) { return ''; }
	$start = gmdate( 'Ymd\THis', strtotime( $datum . ' ' . $tijd . ' Europe/Amsterdam' ) );
	// Duur onbekend? Standaard 2 uur.
	$eind  = gmdate( 'Ymd\THis', strtotime( $datum . ' ' . $tijd . ' Europe/Amsterdam' ) + 2 * HOUR_IN_SECONDS );
	$titel = get_the_title( $onderdeel_id );
	$desc  = wp_strip_all_tags( mvg_meta( $onderdeel_id, 'samenvatting' ) );
	$adres = $loc['naam'] . ', ' . $loc['straat'] . ', ' . $loc['postcode'] . ' ' . $loc['plaats'];

	$lines = array(
		'BEGIN:VEVENT',
		'UID:mvg-' . $onderdeel_id . '@maandvangemis.nieuwebadkapel.nl',
		'DTSTAMP:' . gmdate( 'Ymd\THis\Z' ),
		'DTSTART:' . $start,
		'DTEND:' . $eind,
		'SUMMARY:' . mvg_ics_escape( $titel . ' — Maand van Gemis' ),
		'DESCRIPTION:' . mvg_ics_escape( $desc ),
		'LOCATION:' . mvg_ics_escape( $adres ),
		'URL:' . esc_url_raw( get_permalink( $onderdeel_id ) ),
		'END:VEVENT',
	);
	return implode( "\r\n", $lines );
}

function mvg_ics_output( $events, $bestand = 'maand-van-gemis' ) {
	$cal = array(
		'BEGIN:VCALENDAR',
		'VERSION:2.0',
		'PRODID:-//Nieuwe Badkapel//Maand van Gemis//NL',
		'CALSCALE:GREGORIAN',
		'METHOD:PUBLISH',
	);
	$cal = array_merge( $cal, $events, array( 'END:VCALENDAR' ) );
	nocache_headers();
	header( 'Content-Type: text/calendar; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename="' . $bestand . '.ics"' );
	echo implode( "\r\n", $cal );
	exit;
}

add_action( 'init', function () {
	// Query-vars registreren.
	add_filter( 'query_vars', function ( $vars ) {
		$vars[] = 'mvg_ics';
		$vars[] = 'mvg_ics_aanmelding';
		return $vars;
	} );
} );

add_action( 'template_redirect', function () {
	// Volledige agenda: alle onderdelen in één bestand.
	if ( isset( $_GET['mvg_ics'] ) && 'all' === $_GET['mvg_ics'] ) {
		$events = array();
		foreach ( mvg_get_programma() as $p ) {
			$e = mvg_ics_event( $p->ID );
			if ( $e ) { $events[] = $e; }
		}
		if ( $events ) { mvg_ics_output( $events, 'maand-van-gemis-2026' ); }
	}
	$onderdeel = isset( $_GET['mvg_ics'] ) ? (int) $_GET['mvg_ics'] : 0;
	if ( $onderdeel && 'programmaonderdeel' === get_post_type( $onderdeel ) ) {
		$ev = mvg_ics_event( $onderdeel );
		if ( $ev ) { mvg_ics_output( array( $ev ), sanitize_title( get_the_title( $onderdeel ) ) ); }
	}
	$token = isset( $_GET['mvg_ics_aanmelding'] ) ? sanitize_text_field( wp_unslash( $_GET['mvg_ics_aanmelding'] ) ) : '';
	if ( $token ) {
		$aid = get_transient( 'mvg_bedankt_' . $token );
		if ( $aid ) {
			$ids = (array) get_post_meta( $aid, '_mvg_onderdelen', true );
			$events = array();
			foreach ( $ids as $oid ) { $e = mvg_ics_event( $oid ); if ( $e ) { $events[] = $e; } }
			if ( $events ) { mvg_ics_output( $events, 'mijn-aanmelding' ); }
		}
	}
} );
