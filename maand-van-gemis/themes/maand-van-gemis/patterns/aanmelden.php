<?php
/**
 * Title: Aanmelden
 * Slug: maand-van-gemis/aanmelden
 * Categories: mvg
 * Inserter: no
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
<section class="mvg-subhero">
	<div class="mvg-subhero__inner">
		<h1>Aanmelden</h1>
		<p class="mvg-lead">Meld je aan voor één of meer onderdelen. Het kost een halve minuut, en je ontvangt meteen een bevestiging per e-mail.</p>
	</div>
</section>

<section class="mvg-section">
	<div class="mvg-container" style="display:grid;gap:var(--space-12);grid-template-columns:1fr">
		<div class="mvg-container--text" style="margin-inline:0;width:100%">
			<?php echo do_shortcode( '[mvg_aanmeldformulier]' ); ?>
		</div>
	</div>
	<div class="mvg-pastoraal mvg-container mvg-container--text" role="note">
		Vind je aanmelden lastig, of lukt het niet online? Bel ons gerust op <a class="mvg-link" href="tel:+31703000000">070 - 000 00 00</a> — we helpen je graag.
	</div>
</section>
