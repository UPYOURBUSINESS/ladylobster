<?php
/**
 * Title: 404
 * Slug: maand-van-gemis/pagina-404
 * Categories: mvg
 * Inserter: no
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
<section class="mvg-section mvg-section--spacious">
	<div class="mvg-container mvg-container--text mvg-center" style="text-align:center">
		<p class="mvg-eyebrow">Pagina niet gevonden</p>
		<h1>Deze pagina is er niet (meer)</h1>
		<p class="mvg-lead">Misschien klopt de link niet, of is de pagina verplaatst. Geen zorgen — je vindt hieronder snel je weg terug.</p>
		<div style="display:flex;gap:var(--space-3);flex-wrap:wrap;justify-content:center">
			<a class="mvg-btn mvg-btn--primary" href="<?php echo esc_url( home_url( '/programma/' ) ); ?>">Naar het programma</a>
			<a class="mvg-btn mvg-btn--secondary" href="<?php echo esc_url( home_url( '/' ) ); ?>">Naar de homepage</a>
		</div>
	</div>
</section>
