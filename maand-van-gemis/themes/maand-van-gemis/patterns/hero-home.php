<?php
/**
 * Title: Hero home
 * Slug: maand-van-gemis/hero-home
 * Categories: mvg
 * Block Types: core/post-content
 * Description: Hero van de homepage met periode, titel, één zin en CTA.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

// Beeld van het sterkste onderdeel (Allerzielenconcert) als hero-beeld, indien aanwezig.
$mvg_hero_img = 0;
if ( function_exists( 'mvg_get_programma' ) ) {
	foreach ( mvg_get_programma() as $p ) {
		if ( 'concert' === mvg_meta( $p->ID, 'type' ) && mvg_meta( $p->ID, 'beeld_169' ) ) {
			$mvg_hero_img = (int) mvg_meta( $p->ID, 'beeld_169' );
			break;
		}
	}
}
?>
<section class="mvg-hero" aria-labelledby="hero-titel">
	<?php if ( $mvg_hero_img ) : ?>
		<div class="mvg-hero__media">
			<?php echo wp_get_attachment_image( $mvg_hero_img, 'full', false, array(
				'fetchpriority' => 'high',
				'alt'           => 'Kaarslicht in de Nieuwe Badkapel tijdens het Allerzielenconcert',
			) ); ?>
		</div>
	<?php endif; ?>
	<div class="mvg-hero__inner">
		<div class="mvg-hero__col">
			<p class="mvg-eyebrow">31 oktober – 28 november 2026</p>
			<h1 class="mvg-hero__title" id="hero-titel">Maand van Gemis</h1>
			<p class="mvg-hero__lead">Een maand lang ruimte voor verlies, rouw en gemis. Met concerten, stiltevieringen, een symposium en gesprekken — in de Nieuwe Badkapel in Den Haag.</p>
			<div class="mvg-hero__actions">
				<a class="mvg-btn mvg-btn--on-dark mvg-btn--lg" href="<?php echo esc_url( home_url( '/aanmelden/' ) ); ?>">Aanmelden</a>
				<a class="mvg-link" href="<?php echo esc_url( home_url( '/programma/' ) ); ?>" style="color:var(--primary-200)">Bekijk het programma</a>
			</div>
		</div>
	</div>
</section>
