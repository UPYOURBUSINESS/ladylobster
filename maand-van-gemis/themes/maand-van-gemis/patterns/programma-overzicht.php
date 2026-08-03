<?php
/**
 * Title: Programma-overzicht (kaarten)
 * Slug: maand-van-gemis/programma-overzicht
 * Categories: mvg
 * Description: Alle onderdelen als kaarten, chronologisch. Data uit het CPT.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
<section class="mvg-section" id="programma" aria-labelledby="programma-titel">
	<div class="mvg-container">
		<div class="mvg-section__head">
			<h2 id="programma-titel" data-reveal>Het programma</h2>
			<p class="mvg-lead" data-reveal>Zes onderdelen, verspreid over vijf weken. Klik op een onderdeel voor tijden, kosten en aanmelden.</p>
		</div>
		<?php echo function_exists( 'do_shortcode' ) ? do_shortcode( '[mvg_programma_kaarten]' ) : ''; ?>
	</div>
</section>
