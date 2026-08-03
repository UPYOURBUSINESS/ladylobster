<?php
/**
 * Capaciteit, "vol"-status en wachtlijst.
 * Eén aanmelding kan meerdere onderdelen en meerdere personen bevatten.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Aantal aangemelde personen voor een onderdeel (status = aangemeld). */
function mvg_aantal_aangemeld( $onderdeel_id ) {
	$aanmeldingen = get_posts( array(
		'post_type'      => 'mvg_aanmelding',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'fields'         => 'ids',
		'meta_query'     => array(
			array( 'key' => '_mvg_onderdeel_' . (int) $onderdeel_id, 'value' => 'aangemeld' ),
		),
	) );
	$totaal = 0;
	foreach ( $aanmeldingen as $id ) {
		$totaal += max( 1, (int) get_post_meta( $id, '_mvg_aantal', true ) );
	}
	return $totaal;
}

/** Resterende plaatsen; null als er geen limiet is. */
function mvg_plaatsen_over( $onderdeel_id ) {
	$cap = (int) mvg_meta( $onderdeel_id, 'capaciteit', 0 );
	if ( $cap <= 0 ) {
		return null;
	}
	return max( 0, $cap - mvg_aantal_aangemeld( $onderdeel_id ) );
}

/** Is het onderdeel vol? (Alleen relevant bij aanmeldplicht en capaciteit > 0.) */
function mvg_is_vol( $onderdeel_id ) {
	$over = mvg_plaatsen_over( $onderdeel_id );
	return ( null !== $over && $over <= 0 );
}

/** Biedt dit onderdeel een wachtlijst bij vol? */
function mvg_heeft_wachtlijst( $onderdeel_id ) {
	return 'ja' === mvg_meta( $onderdeel_id, 'wachtlijst', 'ja' );
}

/**
 * Statuslabel voor kaart/detail. Nooit een schaarste-teller ("nog 4 plekken").
 * Geeft array met tekst + modifier-klasse, of null als er niets te tonen is.
 */
function mvg_status_label( $onderdeel_id ) {
	$aanmeldplicht = 'ja' === mvg_meta( $onderdeel_id, 'aanmeldplicht', 'nee' );
	if ( ! $aanmeldplicht ) {
		return array( 'tekst' => 'Vrije inloop', 'mod' => 'inloop' );
	}
	if ( mvg_is_vol( $onderdeel_id ) ) {
		return array( 'tekst' => 'Vol', 'mod' => 'vol' );
	}
	return array( 'tekst' => 'Aanmelden', 'mod' => 'open' );
}
