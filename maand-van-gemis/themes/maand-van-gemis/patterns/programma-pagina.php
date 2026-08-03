<?php
/**
 * Title: Programmapagina
 * Slug: maand-van-gemis/programma-pagina
 * Categories: mvg
 * Inserter: no
 * Description: Volledig programma: hero, kaarten, chronologische lijst, agenda-download.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
<div class="mvg-progress" role="presentation"></div>

<section class="mvg-subhero">
	<div class="mvg-subhero__inner">
		<p class="mvg-eyebrow">31 oktober – 28 november 2026</p>
		<h1>Het volledige programma</h1>
		<p class="mvg-lead">Alle onderdelen op een rij, op volgorde van datum. Kies een kaart voor tijden, kosten en aanmelden.</p>
		<p><a class="mvg-btn mvg-btn--secondary" href="<?php echo esc_url( add_query_arg( 'mvg_ics', 'all', home_url( '/' ) ) ); ?>"><?php echo mvg_icon( 'calendar', 20 ); ?> Zet het hele programma in je agenda</a></p>
	</div>
</section>

<section class="mvg-section" aria-label="Programma in kaarten">
	<div class="mvg-container">
		<?php echo do_shortcode( '[mvg_programma_kaarten]' ); ?>
	</div>
</section>

<div class="mvg-container"><div class="mvg-signature" role="presentation"><span class="mvg-signature__line"></span><span class="mvg-signature__dot"></span></div></div>

<section class="mvg-section mvg-section--compact" aria-labelledby="lijst-titel">
	<div class="mvg-container">
		<div class="mvg-section__head"><h2 id="lijst-titel">Chronologisch overzicht</h2></div>
		<?php echo do_shortcode( '[mvg_programma_lijst]' ); ?>
	</div>
</section>

<div class="mvg-sticky-cta" aria-hidden="false">
	<div class="mvg-sticky-cta__info"><strong>Maand van Gemis</strong>Gratis toegang</div>
	<a class="mvg-btn mvg-btn--primary mvg-btn--sm" href="<?php echo esc_url( home_url( '/aanmelden/' ) ); ?>">Aanmelden</a>
</div>
