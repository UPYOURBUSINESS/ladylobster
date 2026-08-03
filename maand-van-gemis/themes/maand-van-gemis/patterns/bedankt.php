<?php
/**
 * Title: Bedankt
 * Slug: maand-van-gemis/bedankt
 * Categories: mvg
 * Inserter: no
 * Description: Bevestiging na aanmelding. Toont wat is aangemeld + .ics + afmeldinfo.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

$token = isset( $_GET['ref'] ) ? sanitize_text_field( wp_unslash( $_GET['ref'] ) ) : '';
$afgemeld = ! empty( $_GET['afgemeld'] );
$aid = $token ? get_transient( 'mvg_bedankt_' . $token ) : 0;
$loc = mvg_locatie();
?>
<section class="mvg-section mvg-section--spacious">
	<div class="mvg-container mvg-container--text mvg-center" style="text-align:center">
		<svg class="mvg-checkmark" viewBox="0 0 52 52" aria-hidden="true"><circle cx="26" cy="26" r="25"/><path d="M14 27l7 7 16-16"/></svg>

		<?php if ( $afgemeld ) : ?>
			<h1>Je afmelding is verwerkt</h1>
			<p class="mvg-lead">We hebben je afmelding ontvangen. Je bent altijd welkom om je later opnieuw aan te melden.</p>
			<a class="mvg-btn mvg-btn--primary" href="<?php echo esc_url( home_url( '/programma/' ) ); ?>">Terug naar het programma</a>

		<?php elseif ( $aid ) :
			$naam = get_post_meta( $aid, '_mvg_naam', true );
			$ids  = (array) get_post_meta( $aid, '_mvg_onderdelen', true );
			$wachtlijst = 'wachtlijst' === get_post_meta( $aid, '_mvg_status', true );
			?>
			<h1>Bedankt voor je aanmelding<?php echo $naam ? ', ' . esc_html( $naam ) : ''; ?></h1>
			<p class="mvg-lead"><?php echo $wachtlijst ? 'Je staat op de wachtlijst. Zodra er plek is, nemen we contact met je op.' : 'Je aanmelding is bij ons binnen. Je ontvangt binnen een paar minuten een bevestiging per e-mail.'; ?></p>

			<div class="mvg-facts" style="text-align:left;margin-block:var(--space-8)">
				<div style="grid-column:1/-1"><dt>Je hebt je aangemeld voor</dt>
					<dd><?php
					$regels = array();
					foreach ( $ids as $oid ) {
						$st = get_post_meta( $aid, '_mvg_onderdeel_' . $oid, true );
						$regels[] = esc_html( get_the_title( $oid ) . ' — ' . mvg_datum_nl( mvg_meta( $oid, 'datum' ), mvg_meta( $oid, 'starttijd' ) ) ) . ( 'wachtlijst' === $st ? ' <em>(wachtlijst)</em>' : '' );
					}
					echo implode( '<br>', $regels );
					?></dd>
				</div>
				<div><dt>Locatie</dt><dd><?php echo esc_html( $loc['naam'] . ', ' . $loc['straat'] . ', ' . $loc['postcode'] . ' ' . $loc['plaats'] ); ?></dd></div>
			</div>

			<div style="display:flex;gap:var(--space-3);flex-wrap:wrap;justify-content:center">
				<a class="mvg-btn mvg-btn--primary" href="<?php echo esc_url( add_query_arg( 'mvg_ics_aanmelding', $token, home_url( '/' ) ) ); ?>"><?php echo mvg_icon( 'calendar', 20 ); ?> Zet in mijn agenda</a>
				<a class="mvg-btn mvg-btn--secondary" href="<?php echo esc_url( home_url( '/programma/' ) ); ?>">Bekijk het programma</a>
			</div>

			<p class="mvg-muted" style="margin-block-start:var(--space-8)">Kun je toch niet? In de bevestigingsmail staat een afmeldlink. Je kunt je ook telefonisch afmelden via <a class="mvg-link" href="tel:+31703000000">070 - 000 00 00</a>.</p>

		<?php else : ?>
			<h1>Bedankt</h1>
			<p class="mvg-lead">Als je je zojuist hebt aangemeld, ontvang je binnen een paar minuten een bevestiging per e-mail. Kwam je hier per ongeluk terecht?</p>
			<a class="mvg-btn mvg-btn--primary" href="<?php echo esc_url( home_url( '/programma/' ) ); ?>">Naar het programma</a>
		<?php endif; ?>
	</div>
</section>
