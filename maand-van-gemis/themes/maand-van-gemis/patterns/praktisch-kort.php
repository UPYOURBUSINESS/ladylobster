<?php
/**
 * Title: Praktisch kort (met kaart)
 * Slug: maand-van-gemis/praktisch-kort
 * Categories: mvg
 * Description: Locatie + statische kaart met link naar Google Maps (geen embed, geen cookies).
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$mvg_loc = mvg_locatie();
$mvg_q = rawurlencode( $mvg_loc['naam'] . ', ' . $mvg_loc['straat'] . ', ' . $mvg_loc['plaats'] );
?>
<section class="mvg-section" aria-labelledby="praktisch-titel">
	<div class="mvg-container">
		<div class="mvg-feature">
			<div class="mvg-feature__body" data-reveal>
				<h2 id="praktisch-titel">Waar je terechtkomt</h2>
				<p>Alle onderdelen zijn in de <?php echo esc_html( $mvg_loc['naam'] ); ?>, <?php echo esc_html( $mvg_loc['straat'] . ', ' . $mvg_loc['postcode'] . ' ' . $mvg_loc['plaats'] ); ?>. De kerk is rolstoeltoegankelijk en er is een ringleiding.</p>
				<a class="mvg-btn mvg-btn--secondary" href="<?php echo esc_url( home_url( '/praktisch/' ) ); ?>">Route en toegankelijkheid</a>
			</div>
			<div class="mvg-feature__media" data-reveal>
				<div class="mvg-map">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/kaart-placeholder.svg' ); ?>" width="1200" height="675" alt="Kaart met de locatie van de Nieuwe Badkapel aan de Nieuwe Parklaan in Den Haag" loading="lazy">
					<p class="mvg-map__caption"><a class="mvg-link" href="https://www.google.com/maps/search/?api=1&query=<?php echo $mvg_q; ?>" rel="noopener">Open in Google Maps <span class="screen-reader-text">(opent in nieuw venster)</span></a></p>
				</div>
			</div>
		</div>
	</div>
</section>
