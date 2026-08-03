<?php
/**
 * Custom post types: programmaonderdeel (openbaar) en mvg_aanmelding (privé).
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function mvg_register_cpt() {
	register_post_type( 'programmaonderdeel', array(
		'labels' => array(
			'name'               => 'Programmaonderdelen',
			'singular_name'      => 'Programmaonderdeel',
			'add_new'            => 'Nieuw onderdeel',
			'add_new_item'       => 'Nieuw programmaonderdeel',
			'edit_item'          => 'Onderdeel bewerken',
			'new_item'           => 'Nieuw onderdeel',
			'view_item'          => 'Onderdeel bekijken',
			'search_items'       => 'Onderdelen zoeken',
			'not_found'          => 'Geen onderdelen gevonden',
			'menu_name'          => 'Programma',
		),
		'public'        => true,
		'has_archive'   => true,
		'menu_icon'     => 'dashicons-calendar-alt',
		'menu_position' => 5,
		'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
		'rewrite'       => array( 'slug' => 'programma', 'with_front' => false ),
		'show_in_rest'  => true,
	) );

	register_post_type( 'mvg_aanmelding', array(
		'labels' => array(
			'name'          => 'Aanmeldingen',
			'singular_name' => 'Aanmelding',
			'menu_name'     => 'Aanmeldingen',
			'not_found'     => 'Nog geen aanmeldingen',
		),
		'public'             => false,
		'publicly_queryable' => false,
		'show_ui'            => true,
		'show_in_menu'       => 'edit.php?post_type=programmaonderdeel',
		'menu_icon'          => 'dashicons-groups',
		'supports'           => array( 'title' ),
		'capability_type'    => 'post',
		'map_meta_cap'       => true,
	) );
}
add_action( 'init', 'mvg_register_cpt' );

/** Kolom "Datum" en "Aanmeldingen/capaciteit" in de beheerlijst. */
add_filter( 'manage_programmaonderdeel_posts_columns', function ( $cols ) {
	$new = array();
	foreach ( $cols as $k => $v ) {
		$new[ $k ] = $v;
		if ( 'title' === $k ) {
			$new['mvg_datum']   = 'Datum';
			$new['mvg_bezet']   = 'Aanmeldingen';
			$new['mvg_status']  = 'Status';
		}
	}
	return $new;
} );

add_action( 'manage_programmaonderdeel_posts_custom_column', function ( $col, $post_id ) {
	if ( 'mvg_datum' === $col ) {
		echo esc_html( mvg_datum_nl( mvg_meta( $post_id, 'datum' ), mvg_meta( $post_id, 'starttijd' ) ) ?: '—' );
	}
	if ( 'mvg_bezet' === $col ) {
		$cap = (int) mvg_meta( $post_id, 'capaciteit', 0 );
		$bezet = mvg_aantal_aangemeld( $post_id );
		echo esc_html( $cap > 0 ? "$bezet / $cap" : "$bezet / ∞" );
	}
	if ( 'mvg_status' === $col ) {
		echo mvg_is_vol( $post_id ) ? '<strong style="color:#7A5600">Vol</strong>' : 'Open';
	}
}, 10, 2 );

/** Sorteerbaar op datum. */
add_filter( 'manage_edit-programmaonderdeel_sortable_columns', function ( $cols ) {
	$cols['mvg_datum'] = 'mvg_datum';
	return $cols;
} );
add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() && $q->is_main_query() && 'mvg_datum' === $q->get( 'orderby' ) ) {
		$q->set( 'meta_key', '_mvg_datum' );
		$q->set( 'orderby', 'meta_value' );
	}
} );
