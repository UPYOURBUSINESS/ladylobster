<?php
/**
 * Helpers: datums in het Nederlands, tekstformattering, constanten.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Vaste locatiegegevens (één bron van waarheid). */
function mvg_locatie() {
	return array(
		'naam'      => 'Nieuwe Badkapel',
		'straat'    => 'Nieuwe Parklaan 90',
		'postcode'  => '2587 BV',
		'plaats'    => 'Den Haag',
		'land'      => 'NL',
	);
}

/** Categorie-labels en -kleuren (kleur alleen als streep/label, nooit als vlak). */
function mvg_types() {
	return array(
		'concert'   => array( 'label' => 'Concert',   'kleur' => 'accent-700' ),
		'viering'   => array( 'label' => 'Viering',   'kleur' => 'primary-600' ),
		'kennis'    => array( 'label' => 'Kennis',    'kleur' => 'ink-700' ),
		'praktisch' => array( 'label' => 'Praktisch', 'kleur' => 'muted' ),
	);
}

/**
 * Nederlandse datumnotatie: "zaterdag 31 oktober" of met tijd "…, 16.00 uur".
 * Gebruikt de vertaalfuncties van WordPress (date_i18n), verwacht ISO Y-m-d.
 */
function mvg_datum_nl( $iso_date, $tijd = '' ) {
	if ( empty( $iso_date ) ) {
		return '';
	}
	$ts = strtotime( $iso_date );
	if ( ! $ts ) {
		return '';
	}
	$out = date_i18n( 'l j F', $ts );
	if ( $tijd ) {
		$out .= ', ' . str_replace( ':', '.', $tijd ) . ' uur';
	}
	return $out;
}

/** Korte datum voor de datumkolom in de lijst: dag + maand-afkorting. */
function mvg_datum_kort( $iso_date ) {
	$ts = strtotime( $iso_date );
	if ( ! $ts ) { return array( 'dag' => '', 'maand' => '' ); }
	return array(
		'dag'   => date_i18n( 'j', $ts ),
		'maand' => date_i18n( 'M', $ts ),
	);
}

/** Zichtbare placeholder voor nog niet vastgestelde gegevens (zie OPENSTAAND.md). */
function mvg_placeholder( $label = 'Volgt' ) {
	return '<span class="mvg-placeholder" title="Nog te bevestigen">' . esc_html( $label ) . '</span>';
}

/** Meta ophalen met fallback. */
function mvg_meta( $post_id, $key, $default = '' ) {
	$v = get_post_meta( $post_id, '_mvg_' . $key, true );
	return ( '' === $v || null === $v ) ? $default : $v;
}

/** Alle programmaonderdelen chronologisch op datum. */
function mvg_get_programma( $args = array() ) {
	$defaults = array(
		'post_type'      => 'programmaonderdeel',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'meta_key'       => '_mvg_datum',
		'orderby'        => 'meta_value',
		'order'          => 'ASC',
	);
	return get_posts( wp_parse_args( $args, $defaults ) );
}
