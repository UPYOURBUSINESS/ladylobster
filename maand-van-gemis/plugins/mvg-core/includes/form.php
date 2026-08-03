<?php
/**
 * Aanmeldformulier: server-side verwerking + rendering.
 * Werkt volledig zonder JavaScript. JS (thema) is alleen verbetering.
 * Spam: honeypot + tijdslot. Geen reCAPTCHA.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Houdt fouten en eerder ingevulde waarden vast tussen verwerking en rendering. */
class MvG_Form_State {
	public static $errors = array();   // veld => melding
	public static $old    = array();   // veld => waarde
	public static $summary = '';       // samenvatting bovenaan
}

/** Onderdelen waarvoor je je kunt aanmelden (aanmeldplicht = ja). */
function mvg_aanmeldbare_onderdelen() {
	$out = array();
	foreach ( mvg_get_programma() as $p ) {
		if ( 'ja' === mvg_meta( $p->ID, 'aanmeldplicht', 'nee' ) ) {
			$out[] = $p;
		}
	}
	return $out;
}

/**
 * Verwerking. Draait vóór rendering op de /aanmelden/-pagina (zelfde URL).
 */
add_action( 'template_redirect', function () {
	if ( empty( $_POST['mvg_form'] ) || 'aanmelding' !== $_POST['mvg_form'] ) {
		return;
	}
	// Nonce.
	if ( ! isset( $_POST['mvg_nonce'] ) || ! wp_verify_nonce( $_POST['mvg_nonce'], 'mvg_aanmelding' ) ) {
		MvG_Form_State::$summary = 'Je aanmelding kon niet worden verwerkt. Probeer het opnieuw.';
		return;
	}
	// Honeypot: verborgen veld moet leeg blijven.
	if ( ! empty( $_POST['mvg_website'] ) ) {
		wp_safe_redirect( home_url( '/bedankt/' ) ); exit; // stil laten mislukken
	}
	// Tijdslot: te snel ingevuld = bot.
	$ts = isset( $_POST['mvg_ts'] ) ? (int) $_POST['mvg_ts'] : 0;
	if ( $ts && ( time() - $ts ) < 3 ) {
		wp_safe_redirect( home_url( '/bedankt/' ) ); exit;
	}

	$old = array(
		'onderdeel'  => isset( $_POST['onderdeel'] ) ? array_map( 'sanitize_text_field', wp_unslash( (array) $_POST['onderdeel'] ) ) : array(),
		'naam'       => sanitize_text_field( wp_unslash( $_POST['naam'] ?? '' ) ),
		'email'      => sanitize_email( wp_unslash( $_POST['email'] ?? '' ) ),
		'aantal'     => (int) ( $_POST['aantal'] ?? 1 ),
		'telefoon'   => sanitize_text_field( wp_unslash( $_POST['telefoon'] ?? '' ) ),
		'wensen'     => sanitize_textarea_field( wp_unslash( $_POST['wensen'] ?? '' ) ),
		'nieuwsbrief'=> ! empty( $_POST['nieuwsbrief'] ),
	);
	MvG_Form_State::$old = $old;
	$errors = array();

	if ( empty( $old['onderdeel'] ) ) {
		$errors['onderdeel'] = 'Kies minstens één onderdeel waarvoor je je wilt aanmelden.';
	}
	if ( '' === $old['naam'] ) {
		$errors['naam'] = 'Vul je naam in, zodat we weten wie er komt.';
	}
	if ( '' === $old['email'] || ! is_email( $old['email'] ) ) {
		$errors['email'] = 'Vul een e-mailadres in waarop je de bevestiging kunt ontvangen.';
	}
	if ( $old['aantal'] < 1 || $old['aantal'] > 6 ) {
		$errors['aantal'] = 'Kies een aantal tussen 1 en 6. Kom je met een grotere groep? Neem dan contact met ons op.';
	}

	// Onderdelen omzetten naar post-ID's + capaciteit opnieuw controleren.
	$gekozen = array();
	foreach ( $old['onderdeel'] as $slug ) {
		$post = get_page_by_path( $slug, OBJECT, 'programmaonderdeel' );
		if ( $post ) { $gekozen[] = $post->ID; }
	}

	if ( $errors ) {
		MvG_Form_State::$errors  = $errors;
		MvG_Form_State::$summary = sprintf(
			'Er %s nog %d %s. Controleer de gemarkeerde velden hieronder.',
			count( $errors ) === 1 ? 'ontbreekt' : 'ontbreken',
			count( $errors ),
			count( $errors ) === 1 ? 'gegeven' : 'gegevens'
		);
		return; // pagina rendert opnieuw met fouten; ingevulde data blijft behouden
	}

	// Aanmelding opslaan.
	$aanmelding_id = wp_insert_post( array(
		'post_type'   => 'mvg_aanmelding',
		'post_status' => 'publish',
		'post_title'  => $old['naam'] . ' — ' . current_time( 'Y-m-d H:i' ),
	) );
	if ( is_wp_error( $aanmelding_id ) || ! $aanmelding_id ) {
		MvG_Form_State::$summary = 'Er ging iets mis bij het opslaan. Probeer het later opnieuw of bel ons.';
		return;
	}

	$per_onderdeel = array(); // id => aangemeld|wachtlijst
	foreach ( $gekozen as $oid ) {
		$vol = mvg_is_vol( $oid );
		$status = $vol && mvg_heeft_wachtlijst( $oid ) ? 'wachtlijst' : ( $vol ? 'geweigerd' : 'aangemeld' );
		$per_onderdeel[ $oid ] = $status;
		if ( 'geweigerd' !== $status ) {
			update_post_meta( $aanmelding_id, '_mvg_onderdeel_' . $oid, $status );
		}
	}
	$heeft_wachtlijst = in_array( 'wachtlijst', $per_onderdeel, true );

	update_post_meta( $aanmelding_id, '_mvg_naam', $old['naam'] );
	update_post_meta( $aanmelding_id, '_mvg_email', $old['email'] );
	update_post_meta( $aanmelding_id, '_mvg_aantal', $old['aantal'] );
	update_post_meta( $aanmelding_id, '_mvg_telefoon', $old['telefoon'] );
	update_post_meta( $aanmelding_id, '_mvg_wensen', $old['wensen'] );
	update_post_meta( $aanmelding_id, '_mvg_nieuwsbrief', $old['nieuwsbrief'] ? 'ja' : 'nee' );
	update_post_meta( $aanmelding_id, '_mvg_status', $heeft_wachtlijst ? 'wachtlijst' : 'aangemeld' );
	update_post_meta( $aanmelding_id, '_mvg_onderdelen', array_keys( $per_onderdeel ) );

	// Nieuwsbrief-opt-in gaat NIET in de site-database; alleen doorzetten naar
	// het externe nieuwsbriefsysteem via een hook (zie OPENSTAAND.md, punt 9).
	if ( $old['nieuwsbrief'] ) {
		do_action( 'mvg_nieuwsbrief_optin', $old['email'], $old['naam'] );
	}

	// Mails: bevestiging naar aanmelder + interne notificatie.
	mvg_verstuur_bevestiging( $aanmelding_id );
	mvg_verstuur_notificatie( $aanmelding_id );

	// Token voor de bedankpagina (geen persoonsgegevens in de URL).
	$token = wp_generate_password( 20, false );
	set_transient( 'mvg_bedankt_' . $token, $aanmelding_id, HOUR_IN_SECONDS );

	wp_safe_redirect( add_query_arg( 'ref', $token, home_url( '/bedankt/' ) ) );
	exit;
} );

/** Waarde voor herpopulatie na een fout. */
function mvg_old( $key, $default = '' ) {
	return MvG_Form_State::$old[ $key ] ?? $default;
}
function mvg_err( $key ) {
	return MvG_Form_State::$errors[ $key ] ?? '';
}

/** Foutmeldingsblokje onder een veld. */
function mvg_error_html( $key ) {
	$msg = mvg_err( $key );
	if ( ! $msg ) { return ''; }
	return '<p class="mvg-error" id="err-' . esc_attr( $key ) . '" data-just-shown>' . mvg_icon( 'alert', 18 ) . '<span>' . esc_html( $msg ) . '</span></p>';
}

/**
 * [mvg_aanmeldformulier] — het formulier zelf.
 */
add_shortcode( 'mvg_aanmeldformulier', function () {
	$onderdelen = mvg_aanmeldbare_onderdelen();
	$voorkeuze  = isset( $_GET['onderdeel'] ) ? sanitize_title( wp_unslash( $_GET['onderdeel'] ) ) : '';
	$gekozen    = mvg_old( 'onderdeel', $voorkeuze ? array( $voorkeuze ) : array() );

	ob_start(); ?>
	<form class="mvg-form" id="aanmeldformulier" method="post" action="<?php echo esc_url( home_url( '/aanmelden/' ) ); ?>" novalidate>
		<?php wp_nonce_field( 'mvg_aanmelding', 'mvg_nonce' ); ?>
		<input type="hidden" name="mvg_form" value="aanmelding">
		<input type="hidden" name="mvg_ts" value="<?php echo esc_attr( time() ); ?>">
		<div class="mvg-hp" aria-hidden="true" style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden">
			<label>Laat dit veld leeg<input type="text" name="mvg_website" tabindex="-1" autocomplete="off"></label>
		</div>

		<?php if ( MvG_Form_State::$summary ) : ?>
			<div class="mvg-alert" role="alert" tabindex="-1" id="mvg-form-alert">
				<?php echo mvg_icon( 'alert', 24 ); ?>
				<div><strong><?php echo esc_html( MvG_Form_State::$summary ); ?></strong></div>
			</div>
		<?php endif; ?>

		<fieldset class="mvg-fieldset" aria-describedby="<?php echo mvg_err( 'onderdeel' ) ? 'err-onderdeel' : ''; ?>">
			<legend>Voor welk onderdeel meld je je aan?</legend>
			<p class="mvg-help">Je kunt meerdere avonden tegelijk kiezen.</p>
			<?php foreach ( $onderdelen as $p ) :
				$slug = $p->post_name;
				$vol  = mvg_is_vol( $p->ID );
				$checked = in_array( $slug, (array) $gekozen, true ); ?>
				<div class="mvg-check">
					<input type="checkbox" id="ond-<?php echo esc_attr( $slug ); ?>" name="onderdeel[]" value="<?php echo esc_attr( $slug ); ?>"
						<?php checked( $checked ); ?> <?php echo $vol && ! mvg_heeft_wachtlijst( $p->ID ) ? 'disabled' : ''; ?>>
					<label class="mvg-check__label" for="ond-<?php echo esc_attr( $slug ); ?>">
						<strong><?php echo esc_html( get_the_title( $p ) ); ?></strong><br>
						<span class="mvg-muted"><?php echo esc_html( mvg_datum_nl( mvg_meta( $p->ID, 'datum' ), mvg_meta( $p->ID, 'starttijd' ) ) ); ?></span>
						<?php if ( $vol ) : ?>
							<span class="mvg-error" style="margin-top:4px"><?php echo mvg_icon( 'alert', 16 ); ?><span><?php echo mvg_heeft_wachtlijst( $p->ID ) ? 'Vol — je komt op de wachtlijst.' : 'Vol.'; ?></span></span>
						<?php endif; ?>
					</label>
				</div>
			<?php endforeach; ?>
			<?php echo mvg_error_html( 'onderdeel' ); ?>
		</fieldset>

		<div class="mvg-field">
			<label class="mvg-label" for="naam">Naam</label>
			<input class="mvg-input" type="text" id="naam" name="naam" autocomplete="name" required
				value="<?php echo esc_attr( mvg_old( 'naam' ) ); ?>" <?php echo mvg_err( 'naam' ) ? 'aria-invalid="true" aria-describedby="err-naam"' : ''; ?>>
			<?php echo mvg_error_html( 'naam' ); ?>
		</div>

		<div class="mvg-field">
			<label class="mvg-label" for="email">E-mailadres</label>
			<span class="mvg-help">Hierheen sturen we je bevestiging.</span>
			<input class="mvg-input" type="email" id="email" name="email" inputmode="email" autocomplete="email" required
				value="<?php echo esc_attr( mvg_old( 'email' ) ); ?>" <?php echo mvg_err( 'email' ) ? 'aria-invalid="true" aria-describedby="err-email"' : ''; ?>>
			<?php echo mvg_error_html( 'email' ); ?>
		</div>

		<div class="mvg-field">
			<label class="mvg-label" for="aantal">Aantal personen</label>
			<input class="mvg-input" type="number" id="aantal" name="aantal" min="1" max="6" step="1" inputmode="numeric"
				value="<?php echo esc_attr( mvg_old( 'aantal', 1 ) ); ?>" <?php echo mvg_err( 'aantal' ) ? 'aria-invalid="true" aria-describedby="err-aantal"' : ''; ?>>
			<?php echo mvg_error_html( 'aantal' ); ?>
		</div>

		<div class="mvg-field">
			<label class="mvg-label" for="telefoon">Telefoonnummer <span class="mvg-optional">(optioneel)</span></label>
			<span class="mvg-help">Alleen voor last-minute wijzigingen.</span>
			<input class="mvg-input" type="tel" id="telefoon" name="telefoon" inputmode="tel" autocomplete="tel"
				value="<?php echo esc_attr( mvg_old( 'telefoon' ) ); ?>">
		</div>

		<div class="mvg-field">
			<label class="mvg-label" for="wensen">Toegankelijkheid of wensen <span class="mvg-optional">(optioneel)</span></label>
			<span class="mvg-help">Heb je iets nodig om mee te kunnen doen? Denk aan rolstoeltoegang, ringleiding of een plek dicht bij de uitgang.</span>
			<textarea class="mvg-textarea" id="wensen" name="wensen" rows="3"><?php echo esc_textarea( mvg_old( 'wensen' ) ); ?></textarea>
		</div>

		<div class="mvg-field">
			<div class="mvg-check">
				<input type="checkbox" id="nieuwsbrief" name="nieuwsbrief" value="ja" <?php checked( mvg_old( 'nieuwsbrief' ) ); ?>>
				<label class="mvg-check__label" for="nieuwsbrief">Houd me op de hoogte van de volgende editie. Je kunt je altijd weer afmelden.</label>
			</div>
		</div>

		<p class="mvg-help">We gebruiken je gegevens alleen voor deze aanmelding en verwijderen ze uiterlijk 3 maanden na afloop. Lees onze <a class="mvg-link" href="<?php echo esc_url( home_url( '/privacy/' ) ); ?>">privacyverklaring</a>.</p>

		<button class="mvg-btn mvg-btn--primary mvg-btn--lg mvg-btn--block-mobile" type="submit" aria-busy="false">
			<span class="mvg-spinner" aria-hidden="true"></span> Aanmelding versturen
		</button>
		<p class="mvg-help" style="margin-top:8px">Je ontvangt binnen een paar minuten een bevestiging per e-mail.</p>
	</form>
	<?php
	return ob_get_clean();
} );
