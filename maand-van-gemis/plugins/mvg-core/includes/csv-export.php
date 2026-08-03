<?php
/**
 * CSV-export van de gastenlijst voor de beheerder.
 * Knop onder Programma → Aanmeldingen; export via admin-post.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'admin_menu', function () {
	add_submenu_page(
		'edit.php?post_type=programmaonderdeel',
		'Aanmeldingen exporteren',
		'Exporteren (CSV)',
		'edit_others_posts',
		'mvg-export',
		'mvg_export_pagina'
	);
} );

function mvg_export_pagina() {
	$onderdelen = mvg_get_programma();
	$url = wp_nonce_url( admin_url( 'admin-post.php?action=mvg_export_csv' ), 'mvg_export', 'mvg_export_nonce' );
	echo '<div class="wrap"><h1>Aanmeldingen exporteren</h1>';
	echo '<p>Download de gastenlijst als CSV-bestand (te openen in Excel of Numbers).</p>';
	echo '<p><a class="button button-primary" href="' . esc_url( $url ) . '">Alle aanmeldingen downloaden</a></p>';
	echo '<h2>Per onderdeel</h2><ul>';
	foreach ( $onderdelen as $p ) {
		$cap = (int) mvg_meta( $p->ID, 'capaciteit', 0 );
		$bezet = mvg_aantal_aangemeld( $p->ID );
		$u = wp_nonce_url( admin_url( 'admin-post.php?action=mvg_export_csv&onderdeel=' . $p->ID ), 'mvg_export', 'mvg_export_nonce' );
		echo '<li><a href="' . esc_url( $u ) . '">' . esc_html( get_the_title( $p ) ) . '</a> — ' . esc_html( $cap > 0 ? "$bezet / $cap" : "$bezet aanmeldingen" ) . ( mvg_is_vol( $p->ID ) ? ' <strong>(vol)</strong>' : '' ) . '</li>';
	}
	echo '</ul></div>';
}

add_action( 'admin_post_mvg_export_csv', function () {
	if ( ! current_user_can( 'edit_others_posts' ) ) { wp_die( 'Geen toegang.' ); }
	check_admin_referer( 'mvg_export', 'mvg_export_nonce' );

	$filter_onderdeel = isset( $_GET['onderdeel'] ) ? (int) $_GET['onderdeel'] : 0;

	$args = array(
		'post_type'      => 'mvg_aanmelding',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
	);
	if ( $filter_onderdeel ) {
		$args['meta_query'] = array( array( 'key' => '_mvg_onderdeel_' . $filter_onderdeel, 'compare' => 'EXISTS' ) );
	}
	$aanmeldingen = get_posts( $args );

	$bestand = 'aanmeldingen-maand-van-gemis-' . gmdate( 'Y-m-d' ) . '.csv';
	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename="' . $bestand . '"' );

	$out = fopen( 'php://output', 'w' );
	fprintf( $out, chr( 0xEF ) . chr( 0xBB ) . chr( 0xBF ) ); // UTF-8 BOM voor Excel
	fputcsv( $out, array( 'Datum aanmelding', 'Naam', 'E-mail', 'Aantal', 'Telefoon', 'Onderdelen', 'Status', 'Wensen', 'Nieuwsbrief' ) );

	foreach ( $aanmeldingen as $a ) {
		$ids = (array) get_post_meta( $a->ID, '_mvg_onderdelen', true );
		$titels = array();
		foreach ( $ids as $oid ) {
			$st = get_post_meta( $a->ID, '_mvg_onderdeel_' . $oid, true );
			$titels[] = get_the_title( $oid ) . ( 'wachtlijst' === $st ? ' (wachtlijst)' : '' );
		}
		fputcsv( $out, array(
			get_the_date( 'Y-m-d H:i', $a ),
			get_post_meta( $a->ID, '_mvg_naam', true ),
			get_post_meta( $a->ID, '_mvg_email', true ),
			get_post_meta( $a->ID, '_mvg_aantal', true ),
			get_post_meta( $a->ID, '_mvg_telefoon', true ),
			implode( ' + ', $titels ),
			get_post_meta( $a->ID, '_mvg_status', true ),
			get_post_meta( $a->ID, '_mvg_wensen', true ),
			get_post_meta( $a->ID, '_mvg_nieuwsbrief', true ),
		) );
	}
	fclose( $out );
	exit;
} );

/**
 * Automatisch opschonen: aanmeldingen ouder dan 3 maanden na afloop verwijderen.
 * Draait dagelijks via WP-Cron. Afloop = laatste programmadatum.
 */
add_action( 'mvg_dagelijkse_schoonmaak', function () {
	$laatste = 0;
	foreach ( mvg_get_programma() as $p ) {
		$ts = strtotime( mvg_meta( $p->ID, 'datum' ) );
		if ( $ts > $laatste ) { $laatste = $ts; }
	}
	if ( ! $laatste ) { return; }
	$grens = $laatste + 3 * MONTH_IN_SECONDS;
	if ( time() < $grens ) { return; }

	$oud = get_posts( array( 'post_type' => 'mvg_aanmelding', 'post_status' => 'publish', 'posts_per_page' => -1, 'fields' => 'ids' ) );
	foreach ( $oud as $id ) { wp_delete_post( $id, true ); }
} );
add_action( 'init', function () {
	if ( ! wp_next_scheduled( 'mvg_dagelijkse_schoonmaak' ) ) {
		wp_schedule_event( time() + DAY_IN_SECONDS, 'daily', 'mvg_dagelijkse_schoonmaak' );
	}
} );
