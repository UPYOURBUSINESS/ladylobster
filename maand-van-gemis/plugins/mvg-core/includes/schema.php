<?php
/**
 * schema.org/Event als JSON-LD op detailpagina's.
 * De markering moet exact overeenkomen met wat op de pagina staat.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'wp_head', function () {
	if ( ! is_singular( 'programmaonderdeel' ) ) { return; }
	$id  = get_the_ID();
	$loc = mvg_locatie();

	$datum = mvg_meta( $id, 'datum' );
	$tijd  = mvg_meta( $id, 'starttijd' );
	if ( ! $datum ) { return; } // geen datum = geen (misleidende) markering

	$start = $datum . ( $tijd ? 'T' . $tijd . ':00' : '' );

	$prijs = mvg_meta( $id, 'prijs_bedrag' );
	$vol   = mvg_is_vol( $id );

	$data = array(
		'@context'             => 'https://schema.org',
		'@type'                => 'Event',
		'name'                 => wp_strip_all_tags( get_the_title( $id ) ),
		'startDate'            => $start,
		'eventAttendanceMode'  => 'https://schema.org/OfflineEventAttendanceMode',
		'eventStatus'          => 'https://schema.org/EventScheduled',
		'description'          => wp_strip_all_tags( mvg_meta( $id, 'samenvatting' ) ),
		'location'             => array(
			'@type'   => 'Place',
			'name'    => $loc['naam'],
			'address' => array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => $loc['straat'],
				'postalCode'      => $loc['postcode'],
				'addressLocality' => $loc['plaats'],
				'addressCountry'  => $loc['land'],
			),
		),
		'organizer'            => array(
			'@type' => 'Organization',
			'name'  => 'Nieuwe Badkapel',
			'url'   => 'https://nieuwebadkapel.nl/',
		),
	);

	// Beeld voor rich results, als aanwezig.
	$img_id = (int) mvg_meta( $id, 'beeld_169' );
	if ( $img_id ) {
		$src = wp_get_attachment_image_url( $img_id, 'large' );
		if ( $src ) { $data['image'] = array( $src ); }
	}

	// Offers alleen als het bedrag is ingevuld (mag niet afwijken van de pagina).
	if ( '' !== $prijs ) {
		$data['offers'] = array(
			'@type'         => 'Offer',
			'price'         => (string) (float) $prijs,
			'priceCurrency' => 'EUR',
			'availability'  => $vol ? 'https://schema.org/SoldOut' : 'https://schema.org/InStock',
			'url'           => home_url( '/aanmelden/?onderdeel=' . get_post_field( 'post_name', $id ) ),
		);
	}

	echo "\n" . '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
} );

/** Meta description + Open Graph per onderdeel (naast de SEO-plugin van de hoofdsite). */
add_action( 'wp_head', function () {
	if ( ! is_singular( 'programmaonderdeel' ) ) { return; }
	$id  = get_the_ID();
	$desc = wp_strip_all_tags( mvg_meta( $id, 'samenvatting' ) );
	$img_id = (int) mvg_meta( $id, 'beeld_11' ) ?: (int) mvg_meta( $id, 'beeld_169' );
	$img = $img_id ? wp_get_attachment_image_url( $img_id, 'large' ) : '';
	if ( $desc ) {
		echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
		echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
	echo '<meta property="og:title" content="' . esc_attr( get_the_title( $id ) . ' | Maand van Gemis' ) . '">' . "\n";
	echo '<meta property="og:type" content="event">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( get_permalink( $id ) ) . '">' . "\n";
	if ( $img ) {
		echo '<meta property="og:image" content="' . esc_url( $img ) . '">' . "\n";
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	}
}, 5 );
