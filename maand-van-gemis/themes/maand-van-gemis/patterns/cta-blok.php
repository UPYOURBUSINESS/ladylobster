<?php
/**
 * Title: CTA-blok (aanmelden)
 * Slug: maand-van-gemis/cta-blok
 * Categories: mvg
 * Description: Donkere aanmeld-oproep, altijd vlak boven de footer. Eén per pagina.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
<section class="mvg-cta" aria-labelledby="cta-titel">
	<div class="mvg-cta__inner">
		<h2 id="cta-titel" data-reveal>Je bent welkom, ook als je niets zegt</h2>
		<p data-reveal>Aanmelden kan in één keer, voor één of meerdere onderdelen. Gratis toegang, en je kunt je altijd weer afmelden.</p>
		<a class="mvg-btn mvg-btn--on-dark mvg-btn--lg" href="<?php echo esc_url( home_url( '/aanmelden/' ) ); ?>" data-reveal>Aanmelden voor de Maand van Gemis</a>
		<p class="mvg-cta__reassure" data-reveal>Aanmelden kost een halve minuut. Je ontvangt binnen een paar minuten een bevestiging per e-mail.</p>
	</div>
</section>
