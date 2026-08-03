<?php
/**
 * Title: Header
 * Slug: maand-van-gemis/header
 * Categories: mvg
 * Block Types: core/template-part/header
 * Inserter: no
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

$mvg_nav = array(
	'/programma/' => 'Programma',
	'/praktisch/' => 'Praktisch',
	'/over/'      => 'Over',
	'/contact/'   => 'Contact',
);
$mvg_current = trailingslashit( wp_parse_url( home_url( add_query_arg( array() ) ), PHP_URL_PATH ) );
?>
<a class="skip-link" href="#inhoud">Direct naar de inhoud</a>
<span class="mvg-header-sentinel" aria-hidden="true"></span>
<header class="mvg-header">
	<div class="mvg-header__inner">
		<a class="mvg-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<span class="mvg-brand__mark">Maand van Gemis</span>
			<span class="mvg-brand__sub">van de Nieuwe Badkapel</span>
		</a>

		<nav class="mvg-nav" aria-label="Hoofdmenu">
			<ul>
				<?php foreach ( $mvg_nav as $path => $label ) :
					$is = ( $mvg_current === trailingslashit( $path ) ); ?>
					<li><a href="<?php echo esc_url( home_url( $path ) ); ?>"<?php echo $is ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $label ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</nav>

		<div class="mvg-header__actions">
			<a class="mvg-btn mvg-btn--primary mvg-btn--sm" href="<?php echo esc_url( home_url( '/aanmelden/' ) ); ?>">Aanmelden</a>

			<details class="mvg-menu-wrap">
				<summary class="mvg-burger" aria-label="Menu openen">
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
				</summary>
				<nav class="mvg-menu" aria-label="Mobiel menu">
					<div class="mvg-menu__top">
						<span class="mvg-brand__mark">Maand van Gemis</span>
						<button type="button" class="mvg-menu__close" aria-label="Menu sluiten" onclick="this.closest('details').open=false">
							<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
						</button>
					</div>
					<ul>
						<?php foreach ( $mvg_nav as $path => $label ) : ?>
							<li><a href="<?php echo esc_url( home_url( $path ) ); ?>"><?php echo esc_html( $label ); ?></a></li>
						<?php endforeach; ?>
						<li><a href="<?php echo esc_url( home_url( '/aanmelden/' ) ); ?>">Aanmelden</a></li>
					</ul>
				</nav>
			</details>
		</div>
	</div>
</header>
