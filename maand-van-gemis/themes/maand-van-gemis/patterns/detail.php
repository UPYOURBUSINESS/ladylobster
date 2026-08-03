<?php
/**
 * Title: Detailpagina programmaonderdeel
 * Slug: maand-van-gemis/detail
 * Categories: mvg
 * Inserter: no
 * Description: Volledige detailweergave van één programmaonderdeel.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
if ( ! is_singular( 'programmaonderdeel' ) ) { return; }

$id       = get_the_ID();
$titel    = get_the_title();
$type     = mvg_meta( $id, 'type', 'praktisch' );
$types    = mvg_types();
$typelabel = isset( $types[ $type ] ) ? $types[ $type ]['label'] : '';
$img_id   = (int) mvg_meta( $id, 'beeld_169' );
$aanmeldplicht = 'ja' === mvg_meta( $id, 'aanmeldplicht', 'nee' );
$vol      = mvg_is_vol( $id );
$spreker  = mvg_meta( $id, 'spreker' );
$slug     = get_post_field( 'post_name', $id );
$aanmeld_url = home_url( '/aanmelden/?onderdeel=' . $slug );
?>
<div class="mvg-progress" role="presentation"></div>

<section class="mvg-hero" style="min-height:auto" aria-labelledby="detail-titel">
	<?php if ( $img_id ) : ?>
		<div class="mvg-hero__media">
			<?php echo wp_get_attachment_image( $img_id, 'full', false, array( 'fetchpriority' => 'high', 'alt' => esc_attr( $titel ) ) ); ?>
		</div>
	<?php endif; ?>
	<div class="mvg-hero__inner">
		<div class="mvg-hero__col" style="max-width:var(--measure-heading);text-align:left;margin-inline:0">
			<p class="mvg-breadcrumb" style="color:var(--primary-200)"><a href="<?php echo esc_url( home_url( '/programma/' ) ); ?>" style="color:var(--primary-200)">Programma</a> › <span aria-current="page" style="color:var(--white)"><?php echo esc_html( $titel ); ?></span></p>
			<?php if ( $typelabel ) : ?><p class="mvg-eyebrow"><?php echo esc_html( $typelabel ); ?></p><?php endif; ?>
			<h1 class="mvg-hero__title" id="detail-titel"><?php echo esc_html( $titel ); ?></h1>
			<p class="mvg-hero__lead"><?php echo esc_html( mvg_datum_nl( mvg_meta( $id, 'datum' ), mvg_meta( $id, 'starttijd' ) ) ); ?> · <?php echo esc_html( mvg_meta( $id, 'duur' ) ?: 'Duur volgt' ); ?> · <?php echo esc_html( mvg_meta( $id, 'prijs' ) ?: 'Prijs volgt' ); ?></p>
			<?php if ( $aanmeldplicht && ! $vol ) : ?>
				<a class="mvg-btn mvg-btn--on-dark mvg-btn--lg" href="<?php echo esc_url( $aanmeld_url ); ?>">Aanmelden voor <?php echo esc_html( $titel ); ?></a>
			<?php elseif ( $aanmeldplicht && $vol ) : ?>
				<a class="mvg-btn mvg-btn--on-dark mvg-btn--lg" href="<?php echo esc_url( $aanmeld_url ); ?>">Op de wachtlijst</a>
			<?php else : ?>
				<p><strong style="color:var(--accent-300)">Vrije inloop — je hoeft je niet aan te melden.</strong></p>
			<?php endif; ?>
		</div>
	</div>
</section>

<section class="mvg-section">
	<div class="mvg-container">
		<div class="mvg-detail">
			<div class="mvg-detail__main">
				<div class="mvg-container--text" style="margin-inline:0">
					<h2 data-reveal>Wat er gebeurt</h2>
					<div data-reveal><?php echo apply_filters( 'the_content', get_post_field( 'post_content', $id ) ); ?></div>

					<h2 data-reveal>Voor wie is dit?</h2>
					<p data-reveal>Dit onderdeel is er voor iedereen die zich erin herkent. Je hoeft geen lid te zijn van de kerk en niets te geloven. Kom je alleen, dan is dat prima; kom je samen, ook goed.</p>

					<?php if ( $spreker ) : ?>
						<h2 data-reveal>Spreker</h2>
						<p data-reveal><strong><?php echo esc_html( $spreker ); ?></strong><br>
						<span class="mvg-placeholder">Bio en portretfoto volgen</span></p>
					<?php endif; ?>

					<h2 data-reveal>Praktische feiten</h2>
					<div data-reveal><?php echo do_shortcode( '[mvg_feitenblok]' ); ?></div>

					<div style="margin-block-start:var(--space-8)" data-reveal>
						<?php if ( $aanmeldplicht ) : ?>
							<a class="mvg-btn mvg-btn--primary mvg-btn--lg" href="<?php echo esc_url( $aanmeld_url ); ?>"><?php echo $vol ? 'Op de wachtlijst' : 'Aanmelden voor ' . esc_html( $titel ); ?></a>
						<?php endif; ?>
						<?php echo do_shortcode( '[mvg_ics_knop]' ); ?>
					</div>
				</div>
			</div>

			<aside class="mvg-detail__aside" aria-label="Aanmelden">
				<div class="mvg-signup-card">
					<h2>Meedoen</h2>
					<?php if ( $aanmeldplicht ) : ?>
						<p class="mvg-muted"><?php echo $vol ? 'Dit onderdeel is vol. Je kunt je op de wachtlijst zetten.' : 'Aanmelden kost een halve minuut. Gratis toegang.'; ?></p>
						<a class="mvg-btn mvg-btn--primary" href="<?php echo esc_url( $aanmeld_url ); ?>"><?php echo $vol ? 'Op de wachtlijst' : 'Aanmelden'; ?></a>
					<?php else : ?>
						<p class="mvg-muted">Vrije inloop. Je hoeft je niet aan te melden — loop gerust binnen.</p>
					<?php endif; ?>
					<ul class="mvg-trust" style="list-style:none;padding:0;margin-top:var(--space-4)">
						<li><?php echo mvg_icon( 'check', 18 ); ?> <span>Nieuwe Badkapel, Den Haag</span></li>
						<li><?php echo mvg_icon( 'check', 18 ); ?> <span>Gratis toegang</span></li>
						<li><?php echo mvg_icon( 'check', 18 ); ?> <span>Je kunt je altijd weer afmelden</span></li>
					</ul>
					<p class="mvg-trust"><a class="mvg-link" href="tel:+31703000000">070 - 000 00 00</a></p>
				</div>
			</aside>
		</div>
	</div>
</section>

<section class="mvg-section mvg-section--compact">
	<div class="mvg-container">
		<div class="mvg-section__head"><h2 data-reveal>Andere onderdelen</h2></div>
		<?php echo do_shortcode( '[mvg_gerelateerd]' ); ?>
	</div>
</section>

<div class="mvg-pastoraal mvg-container mvg-container--text" role="note">
	Raakt dit onderwerp je? Je hoeft er niet alleen mee te blijven zitten. Neem gerust <a class="mvg-link" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">contact op met het pastoraal team</a>.
</div>

<?php if ( $aanmeldplicht ) : ?>
<div class="mvg-sticky-cta" aria-hidden="false">
	<div class="mvg-sticky-cta__info"><strong><?php echo esc_html( $titel ); ?></strong><?php echo esc_html( mvg_meta( $id, 'prijs' ) ?: 'Gratis' ); ?></div>
	<a class="mvg-btn mvg-btn--primary mvg-btn--sm" href="<?php echo esc_url( $aanmeld_url ); ?>"><?php echo $vol ? 'Wachtlijst' : 'Aanmelden'; ?></a>
</div>
<?php endif; ?>
