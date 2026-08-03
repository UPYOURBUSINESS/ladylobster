<?php
/**
 * Title: Wat kun je verwachten
 * Slug: maand-van-gemis/wat-kun-je-verwachten
 * Categories: mvg
 * Description: Drie iconen — vrij toegankelijk, geen verplichting, iedereen welkom.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$mvg_items = array(
	array( 'icon' => 'open',  'titel' => 'Vrij toegankelijk', 'tekst' => 'De meeste onderdelen zijn gratis. Waar een bijdrage wordt gevraagd, staat dat er duidelijk bij.' ),
	array( 'icon' => 'heart', 'titel' => 'Geen verplichting', 'tekst' => 'Je hoeft niets te zeggen, niets te geloven en nergens aan mee te doen. Je kunt op elk moment weer weg.' ),
	array( 'icon' => 'users', 'titel' => 'Iedereen welkom',   'tekst' => 'Kerkelijk of niet, jong of oud, alleen of samen. Je bent welkom zoals je bent.' ),
);
?>
<section class="mvg-section" aria-labelledby="verwachten-titel">
	<div class="mvg-container">
		<div class="mvg-section__head">
			<h2 id="verwachten-titel" data-reveal>Wat je kunt verwachten</h2>
		</div>
		<div class="mvg-expect" data-reveal-group>
			<?php foreach ( $mvg_items as $it ) : ?>
				<div class="mvg-expect__item" data-reveal>
					<?php echo function_exists( 'mvg_icon' ) ? mvg_icon( $it['icon'], 32 ) : ''; ?>
					<h3><?php echo esc_html( $it['titel'] ); ?></h3>
					<p><?php echo esc_html( $it['tekst'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
