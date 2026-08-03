<?php
/**
 * Title: Contact
 * Slug: maand-van-gemis/pagina-contact
 * Categories: mvg
 * Inserter: no
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$loc = mvg_locatie();
?>
<section class="mvg-subhero">
	<div class="mvg-subhero__inner">
		<h1>Contact</h1>
		<p class="mvg-lead">Een vraag over het programma, je aanmelding, of gewoon behoefte aan een gesprek? We horen graag van je.</p>
	</div>
</section>

<section class="mvg-section">
	<div class="mvg-container mvg-container--text">
		<h2>Praktische vragen</h2>
		<p>Voor vragen over aanmelden, tijden of toegankelijkheid:</p>
		<ul>
			<li>Telefoon: <a class="mvg-link" href="tel:+31703000000">070 - 000 00 00</a> <span class="mvg-placeholder">(nummer volgt)</span></li>
			<li>E-mail: <a class="mvg-link" href="mailto:maandvangemis@nieuwebadkapel.nl">maandvangemis@nieuwebadkapel.nl</a></li>
			<li>Adres: <?php echo esc_html( $loc['naam'] . ', ' . $loc['straat'] . ', ' . $loc['postcode'] . ' ' . $loc['plaats'] ); ?></li>
		</ul>
		<p class="mvg-placeholder">Bereikbaarheid en reactietermijn volgen.</p>

		<div class="mvg-pastoraal" role="note">
			<h2 style="margin-top:0">Behoefte aan een gesprek?</h2>
			<p>Verlies kan zwaar zijn, en soms wil je gewoon even praten met iemand. Het pastoraal team van de Nieuwe Badkapel staat voor je klaar — of je nu bij de kerk hoort of niet. Er zijn geen kosten aan verbonden en je zit nergens aan vast.</p>
			<p><strong>Pastoraal contact:</strong> <a class="mvg-link" href="tel:+31703000000">070 - 000 00 00</a> · <a class="mvg-link" href="mailto:pastoraat@nieuwebadkapel.nl">pastoraat@nieuwebadkapel.nl</a><br>
			<span class="mvg-placeholder">Openingstijden en reactietermijn volgen.</span></p>
			<p>Is er acuut nood en kan het niet wachten? Bel dan 113 Zelfmoordpreventie via <a class="mvg-link" href="tel:0800-0113">0800-0113</a> (gratis, dag en nacht).</p>
		</div>
	</div>
</section>
