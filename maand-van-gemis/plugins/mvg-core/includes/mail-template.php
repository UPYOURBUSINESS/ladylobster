<?php
/**
 * Bevestigingsmail (met .ics-bijlage + afmeldlink) en interne notificatie.
 * Verstuur via SMTP — configureer een SMTP-plugin (zie OPENSTAAND.md, README).
 * Zonder SMTP belandt de mail vaak in spam.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Afzender: NBK. Aanpasbaar via filter of instelling. */
function mvg_mail_from( $email ) {
	return apply_filters( 'mvg_mail_from', get_option( 'admin_email' ) );
}
function mvg_mail_from_name() {
	return apply_filters( 'mvg_mail_from_name', 'Maand van Gemis — Nieuwe Badkapel' );
}
add_filter( 'wp_mail_from', 'mvg_mail_from' );
add_filter( 'wp_mail_from_name', 'mvg_mail_from_name' );

/** Bouw een tijdelijk .ics-bestand voor de bijlage. */
function mvg_ics_bijlage( $aanmelding_id ) {
	$ids = (array) get_post_meta( $aanmelding_id, '_mvg_onderdelen', true );
	$events = array();
	foreach ( $ids as $oid ) { $e = mvg_ics_event( $oid ); if ( $e ) { $events[] = $e; } }
	if ( ! $events ) { return ''; }
	$cal = "BEGIN:VCALENDAR\r\nVERSION:2.0\r\nPRODID:-//Nieuwe Badkapel//Maand van Gemis//NL\r\n" . implode( "\r\n", $events ) . "\r\nEND:VCALENDAR";
	$upload = wp_upload_dir();
	$pad = trailingslashit( $upload['basedir'] ) . 'mvg-aanmelding-' . $aanmelding_id . '.ics';
	file_put_contents( $pad, $cal );
	return $pad;
}

/** Afmeldlink (token). */
function mvg_afmeldlink( $aanmelding_id ) {
	$token = get_post_meta( $aanmelding_id, '_mvg_afmeld_token', true );
	if ( ! $token ) {
		$token = wp_generate_password( 24, false );
		update_post_meta( $aanmelding_id, '_mvg_afmeld_token', $token );
	}
	return add_query_arg( array( 'mvg_afmeld' => $aanmelding_id, 'token' => $token ), home_url( '/' ) );
}

/** Bevestigingsmail naar de aanmelder. */
function mvg_verstuur_bevestiging( $aanmelding_id ) {
	$naam  = get_post_meta( $aanmelding_id, '_mvg_naam', true );
	$email = get_post_meta( $aanmelding_id, '_mvg_email', true );
	$aantal = (int) get_post_meta( $aanmelding_id, '_mvg_aantal', true );
	$ids   = (array) get_post_meta( $aanmelding_id, '_mvg_onderdelen', true );
	$loc   = mvg_locatie();

	$regels = array();
	foreach ( $ids as $oid ) {
		$st = get_post_meta( $aanmelding_id, '_mvg_onderdeel_' . $oid, true );
		$regels[] = '• ' . get_the_title( $oid ) . ' — ' . mvg_datum_nl( mvg_meta( $oid, 'datum' ), mvg_meta( $oid, 'starttijd' ) ) . ( 'wachtlijst' === $st ? ' (wachtlijst)' : '' );
	}

	$body  = "Beste " . $naam . ",\n\n";
	$body .= "Bedankt voor je aanmelding voor de Maand van Gemis. Je aanmelding is bij ons binnen.\n\n";
	$body .= "Je hebt je aangemeld voor:\n" . implode( "\n", $regels ) . "\n\n";
	$body .= "Aantal personen: " . $aantal . "\n";
	$body .= "Locatie: " . $loc['naam'] . ", " . $loc['straat'] . ", " . $loc['postcode'] . " " . $loc['plaats'] . "\n\n";
	$body .= "In de bijlage vind je een agendabestand (.ics) om het in je agenda te zetten.\n\n";
	$body .= "Kun je toch niet? Meld je dan hier weer af: " . mvg_afmeldlink( $aanmelding_id ) . "\n\n";
	$body .= "Je bent van harte welkom. Je hoeft niets te zeggen of te doen wat je niet wilt.\n\n";
	$body .= "Hartelijke groet,\nDe Maand van Gemis — Nieuwe Badkapel\n";

	$bijlage = mvg_ics_bijlage( $aanmelding_id );
	$attachments = $bijlage ? array( $bijlage ) : array();

	$verstuurd = wp_mail( $email, 'Je aanmelding voor de Maand van Gemis', $body, array(), $attachments );

	if ( $bijlage && file_exists( $bijlage ) ) { @unlink( $bijlage ); }
	return $verstuurd;
}

/** Interne notificatie naar de organisatie. */
function mvg_verstuur_notificatie( $aanmelding_id ) {
	$naam  = get_post_meta( $aanmelding_id, '_mvg_naam', true );
	$email = get_post_meta( $aanmelding_id, '_mvg_email', true );
	$aantal = (int) get_post_meta( $aanmelding_id, '_mvg_aantal', true );
	$ids   = (array) get_post_meta( $aanmelding_id, '_mvg_onderdelen', true );
	$titels = array_map( 'get_the_title', $ids );

	$naar = apply_filters( 'mvg_notificatie_naar', get_option( 'admin_email' ) );
	$body  = "Nieuwe aanmelding Maand van Gemis:\n\n";
	$body .= "Naam: $naam\nE-mail: $email\nAantal: $aantal\nOnderdelen: " . implode( ', ', $titels ) . "\n";
	$body .= "Telefoon: " . get_post_meta( $aanmelding_id, '_mvg_telefoon', true ) . "\n";
	$body .= "Wensen: " . get_post_meta( $aanmelding_id, '_mvg_wensen', true ) . "\n";
	$body .= "\nBeheer: " . admin_url( 'edit.php?post_type=mvg_aanmelding' ) . "\n";
	wp_mail( $naar, 'Nieuwe aanmelding: ' . $naam, $body );
}

/** Afmelden via de link uit de mail. */
add_action( 'template_redirect', function () {
	if ( empty( $_GET['mvg_afmeld'] ) || empty( $_GET['token'] ) ) { return; }
	$id = (int) $_GET['mvg_afmeld'];
	$token = sanitize_text_field( wp_unslash( $_GET['token'] ) );
	if ( get_post_meta( $id, '_mvg_afmeld_token', true ) === $token ) {
		wp_delete_post( $id, true );
		wp_safe_redirect( add_query_arg( 'afgemeld', '1', home_url( '/bedankt/' ) ) );
		exit;
	}
} );
