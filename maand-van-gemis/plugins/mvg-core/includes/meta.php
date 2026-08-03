<?php
/**
 * Velden van een programmaonderdeel: registratie + beheer-metabox.
 * Native post meta (geen externe pluginafhankelijkheid).
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function mvg_field_defs() {
	return array(
		'datum'        => array( 'label' => 'Datum',           'type' => 'date',   'help' => 'Hoofddatum (voor sortering en schema.org).' ),
		'datumchips'   => array( 'label' => 'Extra datums',    'type' => 'text',   'help' => 'Alleen voor reeksen zoals de stiltevieringen: ISO-datums met komma, bijv. 2026-11-04,2026-11-11,2026-11-18,2026-11-25.' ),
		'starttijd'    => array( 'label' => 'Starttijd',       'type' => 'time',   'help' => 'Laat leeg als nog niet bekend — de site toont dan "Tijd volgt".' ),
		'duur'         => array( 'label' => 'Duur',            'type' => 'text',   'help' => 'Bijv. "90 minuten". Leeg = "Volgt".' ),
		'type'         => array( 'label' => 'Type',            'type' => 'select', 'options' => array( 'concert' => 'Concert', 'viering' => 'Viering', 'kennis' => 'Kennis', 'praktisch' => 'Praktisch' ) ),
		'locatie'      => array( 'label' => 'Locatie',         'type' => 'text',   'help' => 'Standaard Nieuwe Badkapel.' ),
		'prijs'        => array( 'label' => 'Prijs (tekst)',   'type' => 'text',   'help' => 'Bijv. "Gratis", "Vrijwillige bijdrage" of "€ 10". Verplicht om te vermelden — ook als het gratis is.' ),
		'prijs_bedrag' => array( 'label' => 'Prijs (bedrag €)','type' => 'text',   'help' => 'Getal voor schema.org, bijv. 0 of 10. Moet kloppen met de tekstprijs.' ),
		'aanmeldplicht'=> array( 'label' => 'Aanmelden nodig', 'type' => 'select', 'options' => array( 'nee' => 'Nee — vrije inloop', 'ja' => 'Ja' ) ),
		'capaciteit'   => array( 'label' => 'Capaciteit',      'type' => 'number', 'help' => '0 = geen limiet. Bij bereiken verschijnt automatisch "Vol".' ),
		'wachtlijst'   => array( 'label' => 'Wachtlijst',      'type' => 'select', 'options' => array( 'ja' => 'Ja — wachtlijst tonen bij vol', 'nee' => 'Nee' ) ),
		'samenvatting' => array( 'label' => 'Samenvatting',    'type' => 'textarea','help' => 'Max. 220 tekens. Verschijnt op de kaart en als meta description.', 'maxlength' => 220 ),
		'spreker'      => array( 'label' => 'Spreker(s)',      'type' => 'text',   'help' => 'Naam. Leeg = spreker-blok wordt verborgen.' ),
		'toegankelijk' => array( 'label' => 'Toegankelijkheid','type' => 'text',   'help' => 'Bijv. "Rolstoeltoegankelijk, ringleiding aanwezig".' ),
		'beeld_169'    => array( 'label' => 'Beeld 16:9 (ID)', 'type' => 'media',  'help' => 'Media-ID van het liggende beeld voor kaart en hero.' ),
		'beeld_11'     => array( 'label' => 'Beeld 1:1 (ID)',  'type' => 'media',  'help' => 'Media-ID van het vierkante beeld voor social.' ),
	);
}

add_action( 'add_meta_boxes', function () {
	add_meta_box( 'mvg_details', 'Details programmaonderdeel', 'mvg_render_metabox', 'programmaonderdeel', 'normal', 'high' );
} );

function mvg_render_metabox( $post ) {
	wp_nonce_field( 'mvg_save_meta', 'mvg_meta_nonce' );
	echo '<style>.mvg-mb label{font-weight:600;display:block;margin:12px 0 4px}.mvg-mb .help{color:#666;font-weight:400;font-size:12px;margin:2px 0 0}.mvg-mb input[type=text],.mvg-mb input[type=date],.mvg-mb input[type=time],.mvg-mb input[type=number],.mvg-mb textarea,.mvg-mb select{width:100%;max-width:520px}</style>';
	echo '<div class="mvg-mb">';
	foreach ( mvg_field_defs() as $key => $def ) {
		$val = get_post_meta( $post->ID, '_mvg_' . $key, true );
		$id  = 'mvg_' . $key;
		echo '<label for="' . esc_attr( $id ) . '">' . esc_html( $def['label'] ) . '</label>';
		switch ( $def['type'] ) {
			case 'textarea':
				$ml = isset( $def['maxlength'] ) ? ' maxlength="' . (int) $def['maxlength'] . '"' : '';
				echo '<textarea id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '" rows="3"' . $ml . '>' . esc_textarea( $val ) . '</textarea>';
				break;
			case 'select':
				echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '">';
				foreach ( $def['options'] as $ov => $ol ) {
					echo '<option value="' . esc_attr( $ov ) . '"' . selected( $val, $ov, false ) . '>' . esc_html( $ol ) . '</option>';
				}
				echo '</select>';
				break;
			case 'media':
			case 'number':
				echo '<input type="number" id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '" value="' . esc_attr( $val ) . '" />';
				break;
			default:
				echo '<input type="' . esc_attr( $def['type'] ) . '" id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '" value="' . esc_attr( $val ) . '" />';
		}
		if ( ! empty( $def['help'] ) ) {
			echo '<p class="help">' . esc_html( $def['help'] ) . '</p>';
		}
	}
	echo '</div>';
}

add_action( 'save_post_programmaonderdeel', function ( $post_id ) {
	if ( ! isset( $_POST['mvg_meta_nonce'] ) || ! wp_verify_nonce( $_POST['mvg_meta_nonce'], 'mvg_save_meta' ) ) { return; }
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) { return; }
	if ( ! current_user_can( 'edit_post', $post_id ) ) { return; }

	foreach ( mvg_field_defs() as $key => $def ) {
		$name = 'mvg_' . $key;
		if ( ! isset( $_POST[ $name ] ) ) { continue; }
		$raw = wp_unslash( $_POST[ $name ] );
		if ( 'textarea' === $def['type'] ) {
			$clean = sanitize_textarea_field( $raw );
			if ( isset( $def['maxlength'] ) ) {
				$clean = mb_substr( $clean, 0, (int) $def['maxlength'] );
			}
		} elseif ( in_array( $def['type'], array( 'number', 'media' ), true ) ) {
			$clean = ( '' === $raw ) ? '' : (string) abs( (float) $raw );
		} else {
			$clean = sanitize_text_field( $raw );
		}
		update_post_meta( $post_id, '_mvg_' . $key, $clean );
	}
} );

/** Meta ook in REST beschikbaar maken (voor block bindings, optioneel). */
add_action( 'init', function () {
	foreach ( array_keys( mvg_field_defs() ) as $key ) {
		register_post_meta( 'programmaonderdeel', '_mvg_' . $key, array(
			'show_in_rest'  => true,
			'single'        => true,
			'type'          => 'string',
			'auth_callback' => function () { return current_user_can( 'edit_posts' ); },
		) );
	}
} );
