<?php
/**
 * Title: Uitgelicht onderdeel
 * Slug: maand-van-gemis/uitgelicht
 * Categories: mvg
 * Description: Groot uitgelicht onderdeel (standaard de Manu Keirse-lezing).
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

$mvg_feat = null;
if ( function_exists( 'mvg_get_programma' ) ) {
	foreach ( mvg_get_programma() as $p ) {
		if ( false !== stripos( get_the_title( $p ), 'Keirse' ) ) { $mvg_feat = $p; break; }
	}
	if ( ! $mvg_feat ) { $items = mvg_get_programma(); $mvg_feat = $items ? end( $items ) : null; }
}
if ( ! $mvg_feat ) { return; }
$mvg_img = (int) mvg_meta( $mvg_feat->ID, 'beeld_169' );
?>
<section class="mvg-section mvg-section--spacious" style="background:var(--primary-100)" aria-labelledby="uitgelicht-titel">
	<div class="mvg-container">
		<div class="mvg-feature">
			<div class="mvg-feature__body" data-reveal>
				<p class="mvg-eyebrow">Uitgelicht</p>
				<h2 id="uitgelicht-titel"><?php echo esc_html( get_the_title( $mvg_feat ) ); ?></h2>
				<p><?php echo esc_html( mvg_meta( $mvg_feat->ID, 'samenvatting' ) ?: 'Meer informatie over dit onderdeel vind je op de detailpagina.' ); ?></p>
				<p class="mvg-card__meta"><?php echo esc_html( mvg_datum_nl( mvg_meta( $mvg_feat->ID, 'datum' ), mvg_meta( $mvg_feat->ID, 'starttijd' ) ) ); ?></p>
				<a class="mvg-btn mvg-btn--primary" href="<?php echo esc_url( get_permalink( $mvg_feat ) ); ?>">Meer over <?php echo esc_html( get_the_title( $mvg_feat ) ); ?></a>
			</div>
			<div class="mvg-feature__media" data-reveal>
				<?php if ( $mvg_img ) {
					echo wp_get_attachment_image( $mvg_img, 'large', false, array( 'loading' => 'lazy', 'alt' => esc_attr( get_the_title( $mvg_feat ) ) ) );
				} else {
					echo '<img src="' . esc_url( get_template_directory_uri() . '/assets/img/placeholder-16x9.svg' ) . '" width="1200" height="675" alt="" loading="lazy">';
				} ?>
			</div>
		</div>
	</div>
</section>
