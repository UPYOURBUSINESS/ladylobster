<?php
/**
 * Title: Praktisch
 * Slug: maand-van-gemis/pagina-praktisch
 * Categories: mvg
 * Inserter: no
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$loc = mvg_locatie();
$q = rawurlencode( $loc['naam'] . ', ' . $loc['straat'] . ', ' . $loc['plaats'] );
$faq = array(
	array( 'v' => 'Moet ik me aanmelden?', 'a' => 'Voor de stiltevieringen niet — je loopt gewoon binnen. Voor het concert, het symposium en de lezingen vragen we je wel je aan te melden, zodat we weten op hoeveel mensen we rekenen.' ),
	array( 'v' => 'Wat kost het?', 'a' => 'De meeste onderdelen zijn gratis. Waar een bijdrage of entree geldt, staat dat duidelijk bij het onderdeel. Je zit nergens aan vast.' ),
	array( 'v' => 'Wat is een stilteviering precies?', 'a' => 'Een korte viering van ongeveer een half uur: stilte, muziek en één gelezen tekst. Geen preek, geen verplichtingen. Je mag komen en gaan wanneer je wilt.' ),
	array( 'v' => 'Ben ik welkom als ik niet gelovig ben?', 'a' => 'Ja. Iedereen is welkom, gelovig of niet. Je hoeft nergens aan mee te doen.' ),
	array( 'v' => 'Kan ik met een rolstoel naar binnen?', 'a' => 'Ja, de Nieuwe Badkapel is rolstoeltoegankelijk en er is een ringleiding. Heb je iets specifieks nodig? Zet het bij je aanmelding of bel ons.' ),
	array( 'v' => 'Worden er foto\'s gemaakt?', 'a' => 'Soms maken we beelden voor de volgende editie. We melden dat altijd zichtbaar en bieden een plek waar je niet in beeld komt.' ),
);
?>
<section class="mvg-subhero">
	<div class="mvg-subhero__inner">
		<h1>Praktisch</h1>
		<p class="mvg-lead">Locatie, route, toegankelijkheid en antwoorden op veelgestelde vragen.</p>
	</div>
</section>

<section class="mvg-section">
	<div class="mvg-container">
		<div class="mvg-feature">
			<div class="mvg-feature__body">
				<h2>Adres en route</h2>
				<address style="font-style:normal">
					<strong><?php echo esc_html( $loc['naam'] ); ?></strong><br>
					<?php echo esc_html( $loc['straat'] ); ?><br>
					<?php echo esc_html( $loc['postcode'] . ' ' . $loc['plaats'] ); ?>
				</address>
				<h3>Met het openbaar vervoer</h3>
				<p><span class="mvg-placeholder">OV-route en dichtstbijzijnde halte volgen.</span></p>
				<h3>Met de auto en parkeren</h3>
				<p><span class="mvg-placeholder">Parkeerinformatie volgt.</span></p>
				<h3>Met de fiets</h3>
				<p>Er is ruimte om je fiets te stallen bij de ingang.</p>
			</div>
			<div class="mvg-feature__media">
				<div class="mvg-map">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/kaart-placeholder.svg' ); ?>" width="1200" height="675" alt="Kaart met de locatie van de Nieuwe Badkapel aan de Nieuwe Parklaan 90 in Den Haag" loading="lazy">
					<p class="mvg-map__caption"><a class="mvg-link" href="https://www.google.com/maps/search/?api=1&query=<?php echo $q; ?>" rel="noopener">Open in Google Maps <span class="screen-reader-text">(opent in nieuw venster)</span></a></p>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="mvg-section mvg-section--compact">
	<div class="mvg-container mvg-container--text">
		<h2>Toegankelijkheid</h2>
		<ul>
			<li>Rolstoeltoegankelijke ingang en zaal.</li>
			<li>Ringleiding aanwezig voor wie een gehoorapparaat gebruikt.</li>
			<li>Toilet op de begane grond, ook rolstoeltoegankelijk.</li>
			<li>Heb je iets anders nodig? Laat het weten bij je aanmelding of bel ons.</li>
		</ul>
	</div>
</section>

<section class="mvg-section mvg-section--compact">
	<div class="mvg-container mvg-container--text">
		<div class="mvg-section__head"><h2>Veelgestelde vragen</h2></div>
		<div class="mvg-accordion">
			<?php foreach ( $faq as $item ) : ?>
				<details>
					<summary><span><?php echo esc_html( $item['v'] ); ?></span><svg class="mvg-chevron" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg></summary>
					<div class="mvg-accordion__panel"><p><?php echo esc_html( $item['a'] ); ?></p></div>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>
