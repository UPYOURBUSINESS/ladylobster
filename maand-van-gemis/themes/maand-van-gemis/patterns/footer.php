<?php
/**
 * Title: Footer
 * Slug: maand-van-gemis/footer
 * Categories: mvg
 * Block Types: core/template-part/footer
 * Inserter: no
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$mvg_loc = function_exists( 'mvg_locatie' ) ? mvg_locatie() : array( 'naam' => 'Nieuwe Badkapel', 'straat' => 'Nieuwe Parklaan 90', 'postcode' => '2587 BV', 'plaats' => 'Den Haag' );
?>
<footer class="mvg-footer">
	<div class="mvg-footer__grid">
		<div>
			<p class="mvg-footer__brand-mark">Maand van Gemis 2026</p>
			<p>Een maand rond verlies, rouw en gemis. Onderdeel van de Nieuwe Badkapel – Zorgvlietkerk in Den Haag.</p>
			<p><a href="https://nieuwebadkapel.nl/" rel="noopener">Nieuwe Badkapel <span class="screen-reader-text">(opent in nieuw venster)</span></a></p>
		</div>
		<div>
			<h2>Programma</h2>
			<ul>
				<li><a href="<?php echo esc_url( home_url( '/programma/' ) ); ?>">Alle onderdelen</a></li>
				<li><a href="<?php echo esc_url( home_url( '/aanmelden/' ) ); ?>">Aanmelden</a></li>
				<li><a href="<?php echo esc_url( home_url( '/over/' ) ); ?>">Over de maand</a></li>
			</ul>
		</div>
		<div>
			<h2>Praktisch</h2>
			<address style="font-style:normal">
				<?php echo esc_html( $mvg_loc['naam'] ); ?><br>
				<?php echo esc_html( $mvg_loc['straat'] ); ?><br>
				<?php echo esc_html( $mvg_loc['postcode'] . ' ' . $mvg_loc['plaats'] ); ?><br>
				<a href="tel:+31703000000">070 - 000 00 00 <span class="mvg-placeholder">(nummer volgt)</span></a><br>
				<a href="mailto:maandvangemis@nieuwebadkapel.nl">maandvangemis@nieuwebadkapel.nl</a>
			</address>
		</div>
		<div>
			<h2>Hulp nodig?</h2>
			<p>Zit je ergens mee, of wil je even praten? Neem contact op met het pastoraal team van de Nieuwe Badkapel.</p>
			<p><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Pastoraal contact</a></p>
		</div>
	</div>
	<div class="mvg-footer__bottom">
		<span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> Nieuwe Badkapel</span>
		<a href="<?php echo esc_url( home_url( '/privacy/' ) ); ?>">Privacyverklaring</a>
		<a href="https://nieuwebadkapel.nl/" rel="noopener">nieuwebadkapel.nl</a>
	</div>
</footer>
