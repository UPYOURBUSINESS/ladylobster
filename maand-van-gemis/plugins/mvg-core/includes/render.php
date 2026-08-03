<?php
/**
 * Server-side rendering van programma-onderdelen.
 * Beschikbaar als shortcodes zodat block patterns en templates ze hergebruiken.
 * Alle overzichten halen hun data uit het CPT — nooit dubbel onderhouden.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Kleine inline-icoonset (Lucide-stijl, currentColor). Altijd aria-hidden. */
function mvg_icon( $name, $size = 20 ) {
	$paths = array(
		'arrow'    => '<line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>',
		'chevron'  => '<polyline points="6 9 12 15 18 9"/>',
		'calendar' => '<rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>',
		'clock'    => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
		'euro'     => '<path d="M14 8.5A4 4 0 1 0 14 15.5"/><line x1="6" y1="10" x2="13" y2="10"/><line x1="6" y1="13" x2="12" y2="13"/>',
		'check'    => '<polyline points="20 6 9 17 4 12"/>',
		'alert'    => '<circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>',
		'heart'    => '<path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 0 0-7.8 7.8l1 1L12 21l7.8-7.6 1-1a5.5 5.5 0 0 0 0-7.8z"/>',
		'open'     => '<path d="M17 21v-8H7v8"/><path d="M7 3v5h8"/>',
		'users'    => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/>',
	);
	if ( ! isset( $paths[ $name ] ) ) { return ''; }
	return '<svg class="mvg-i" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $paths[ $name ] . '</svg>';
}

/** Beeldplaceholder (16:9) uit een plugin-bundled SVG. Decoratief (alt=""). */
function mvg_placeholder_img() {
	return '<img class="mvg-card__placeholder" src="' . esc_url( MVG_CORE_URL . 'assets/placeholder-16x9.svg' ) . '" width="1200" height="675" alt="" loading="lazy">';
}

/** Metaregel: tijd · duur · prijs, met nette placeholders. */
function mvg_metaregel( $post_id ) {
	$tijd  = mvg_meta( $post_id, 'starttijd' );
	$duur  = mvg_meta( $post_id, 'duur' );
	$prijs = mvg_meta( $post_id, 'prijs' );
	$delen = array();
	$delen[] = $tijd ? str_replace( ':', '.', $tijd ) . ' uur' : 'Tijd volgt';
	$delen[] = $duur ? $duur : 'Duur volgt';
	$delen[] = $prijs ? $prijs : 'Prijs volgt';
	return implode( ' · ', array_map( 'esc_html', $delen ) );
}

/** Eén programmakaart. */
function mvg_render_card( $post_id ) {
	$type   = mvg_meta( $post_id, 'type', 'praktisch' );
	$types  = mvg_types();
	$titel  = get_the_title( $post_id );
	$url    = get_permalink( $post_id );
	$sam    = mvg_meta( $post_id, 'samenvatting' );
	$chips  = array_filter( array_map( 'trim', explode( ',', (string) mvg_meta( $post_id, 'datumchips' ) ) ) );
	$status = mvg_status_label( $post_id );
	$img_id = (int) mvg_meta( $post_id, 'beeld_169' );

	$classes = 'mvg-card mvg-card--' . sanitize_html_class( $type );
	if ( 'vol' === $status['mod'] ) { $classes .= ' mvg-card--vol'; }

	ob_start(); ?>
	<article class="<?php echo esc_attr( $classes ); ?>" data-reveal>
		<div class="mvg-card__stripe" aria-hidden="true"></div>
		<?php if ( $status && 'open' !== $status['mod'] ) : ?>
			<span class="mvg-card__status mvg-card__status--<?php echo esc_attr( $status['mod'] ); ?>">
				<?php echo 'vol' === $status['mod'] ? mvg_icon( 'alert', 16 ) : ''; ?><?php echo esc_html( $status['tekst'] ); ?>
			</span>
		<?php endif; ?>
		<div class="mvg-card__media">
			<?php if ( $img_id ) {
				echo wp_get_attachment_image( $img_id, 'large', false, array( 'loading' => 'lazy', 'alt' => esc_attr( $titel ) ) );
			} else {
				echo mvg_placeholder_img();
			} ?>
		</div>
		<div class="mvg-card__body">
			<?php if ( $chips ) : ?>
				<p class="mvg-card__datelabel"><?php esc_html_e( 'Vier woensdagen', 'mvg-core' ); ?></p>
				<h3 class="mvg-card__title"><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $titel ); ?></a></h3>
				<ul class="mvg-chips" data-reveal-chips>
					<?php foreach ( $chips as $c ) : ?>
						<li data-reveal><span class="mvg-chip"><?php echo esc_html( mvg_datum_nl( $c ) ); ?></span></li>
					<?php endforeach; ?>
				</ul>
			<?php else : ?>
				<p class="mvg-card__datelabel"><?php echo esc_html( mvg_datum_nl( mvg_meta( $post_id, 'datum' ) ) ); ?></p>
				<h3 class="mvg-card__title"><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $titel ); ?></a></h3>
			<?php endif; ?>
			<?php if ( $sam ) : ?><p class="mvg-card__summary"><?php echo esc_html( $sam ); ?></p><?php endif; ?>
			<p class="mvg-card__meta"><?php echo mvg_metaregel( $post_id ); ?></p>
			<span class="mvg-card__more"><?php esc_html_e( 'Meer informatie', 'mvg-core' ); ?> <?php echo mvg_icon( 'arrow', 18 ); ?></span>
		</div>
	</article>
	<?php
	return ob_get_clean();
}

add_shortcode( 'mvg_programma_kaarten', function () {
	$items = mvg_get_programma();
	if ( ! $items ) { return '<p class="mvg-muted">' . esc_html__( 'Het programma wordt binnenkort aangevuld.', 'mvg-core' ) . '</p>'; }
	$out = '<div class="mvg-grid" data-reveal-group>';
	foreach ( $items as $p ) { $out .= mvg_render_card( $p->ID ); }
	$out .= '</div>';
	return $out;
} );

add_shortcode( 'mvg_programma_lijst', function () {
	$items = mvg_get_programma();
	if ( ! $items ) { return ''; }
	$out = '<ul class="mvg-list">';
	foreach ( $items as $p ) {
		$id    = $p->ID;
		$kort  = mvg_datum_kort( mvg_meta( $id, 'datum' ) );
		$chips = array_filter( array_map( 'trim', explode( ',', (string) mvg_meta( $id, 'datumchips' ) ) ) );
		$status = mvg_status_label( $id );
		$out .= '<li class="mvg-list__item" data-reveal>';
		$out .= '<div class="mvg-list__date"><span class="mvg-list__day">' . esc_html( $kort['dag'] ) . '</span><span class="mvg-list__month">' . esc_html( $kort['maand'] ) . '</span></div>';
		$out .= '<div class="mvg-list__body"><h3><a href="' . esc_url( get_permalink( $id ) ) . '">' . esc_html( get_the_title( $id ) ) . '</a></h3>';
		if ( $chips ) {
			$out .= '<ul class="mvg-chips">';
			foreach ( $chips as $c ) { $out .= '<li><span class="mvg-chip">' . esc_html( mvg_datum_nl( $c ) ) . '</span></li>'; }
			$out .= '</ul>';
		}
		$out .= '<p class="mvg-card__meta">' . mvg_metaregel( $id ) . '</p></div>';
		if ( 'vol' === $status['mod'] ) {
			$out .= '<div class="mvg-list__action"><span class="mvg-card__status mvg-card__status--vol">' . mvg_icon( 'alert', 16 ) . 'Vol</span></div>';
		} elseif ( 'inloop' === $status['mod'] ) {
			$out .= '<div class="mvg-list__action mvg-muted">Vrije inloop</div>';
		} else {
			$out .= '<div class="mvg-list__action"><a class="mvg-btn mvg-btn--secondary mvg-btn--sm" href="' . esc_url( home_url( '/aanmelden/?onderdeel=' . $p->post_name ) ) . '">Aanmelden</a></div>';
		}
		$out .= '</li>';
	}
	$out .= '</ul>';
	return $out;
} );

/** Feitenblok (<dl>) voor de detailpagina. */
add_shortcode( 'mvg_feitenblok', function () {
	$id = get_the_ID();
	if ( ! $id ) { return ''; }
	$loc = mvg_locatie();
	$rows = array(
		'Datum'            => mvg_datum_nl( mvg_meta( $id, 'datum' ) ) ?: 'Volgt',
		'Tijd'             => mvg_meta( $id, 'starttijd' ) ? str_replace( ':', '.', mvg_meta( $id, 'starttijd' ) ) . ' uur' : 'Volgt',
		'Duur'             => mvg_meta( $id, 'duur' ) ?: 'Volgt',
		'Locatie'          => mvg_meta( $id, 'locatie' ) ?: $loc['naam'] . ', ' . $loc['straat'] . ', ' . $loc['plaats'],
		'Kosten'           => mvg_meta( $id, 'prijs' ) ?: 'Volgt',
		'Aanmelden'        => 'ja' === mvg_meta( $id, 'aanmeldplicht', 'nee' ) ? 'Ja, via het formulier' : 'Niet nodig — vrije inloop',
		'Toegankelijkheid' => mvg_meta( $id, 'toegankelijk' ) ?: 'Rolstoeltoegankelijk; vraag gerust naar wat je nodig hebt',
	);
	$out = '<dl class="mvg-facts">';
	foreach ( $rows as $dt => $dd ) {
		$out .= '<div><dt>' . esc_html( $dt ) . '</dt><dd>' . esc_html( $dd ) . '</dd></div>';
	}
	$out .= '</dl>';
	return $out;
} );

/** Twee gerelateerde onderdelen (eerstvolgende andere). */
add_shortcode( 'mvg_gerelateerd', function () {
	$id = get_the_ID();
	$items = mvg_get_programma( array( 'post__not_in' => array( $id ), 'posts_per_page' => 2 ) );
	if ( ! $items ) { return ''; }
	$out = '<div class="mvg-grid" data-reveal-group>';
	foreach ( $items as $p ) { $out .= mvg_render_card( $p->ID ); }
	$out .= '</div>';
	return $out;
} );

/** ".ics" agenda-knop voor het huidige onderdeel. */
add_shortcode( 'mvg_ics_knop', function () {
	$id = get_the_ID();
	if ( ! $id ) { return ''; }
	$url = add_query_arg( 'mvg_ics', $id, home_url( '/' ) );
	return '<a class="mvg-btn mvg-btn--secondary" href="' . esc_url( $url ) . '">' . mvg_icon( 'calendar', 20 ) . ' Zet in mijn agenda</a>';
});
