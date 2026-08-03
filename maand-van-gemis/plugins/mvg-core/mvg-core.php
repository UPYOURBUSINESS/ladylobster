<?php
/**
 * Plugin Name:       MvG Core
 * Plugin URI:        https://maandvangemis.nieuwebadkapel.nl/
 * Description:        Content en logica voor de Maand van Gemis: custom post type programmaonderdeel, aanmeldformulier, capaciteit/wachtlijst, .ics-generatie, CSV-export en schema.org Event. Bewust los van het thema zodat de content een themawissel overleeft.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      8.0
 * Author:            Nieuwe Badkapel
 * License:           GPL-2.0-or-later
 * Text Domain:       mvg-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MVG_CORE_VERSION', '1.0.0' );
define( 'MVG_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'MVG_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once MVG_CORE_DIR . 'includes/helpers.php';
require_once MVG_CORE_DIR . 'includes/cpt.php';
require_once MVG_CORE_DIR . 'includes/meta.php';
require_once MVG_CORE_DIR . 'includes/capacity.php';
require_once MVG_CORE_DIR . 'includes/render.php';
require_once MVG_CORE_DIR . 'includes/form.php';
require_once MVG_CORE_DIR . 'includes/ics.php';
require_once MVG_CORE_DIR . 'includes/csv-export.php';
require_once MVG_CORE_DIR . 'includes/schema.php';
require_once MVG_CORE_DIR . 'includes/mail-template.php';
require_once MVG_CORE_DIR . 'includes/seed.php';

/**
 * Activatie: post types registreren en permalinks verversen.
 */
function mvg_core_activate() {
	mvg_register_cpt();
	mvg_seed_programma();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'mvg_core_activate' );

function mvg_core_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'mvg_core_deactivate' );
