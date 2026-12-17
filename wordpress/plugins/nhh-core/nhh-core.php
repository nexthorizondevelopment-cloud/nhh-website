<?php
/**
 * Plugin Name:       NHH Core
 * Description:       Site functionality for Next Horizon Homes: projects, home plans and ADUs, their fields and filters, project blocks, search-engine guard and structured data. Content lives here so it survives any theme change.
 * Version:           0.6.89
 * Requires at least: 6.6
 * Requires PHP:      8.1
 * Author:            Next Horizon Homes
 * Text Domain:       nhh-core
 *
 * @package NHH_Core
 */

defined( 'ABSPATH' ) || exit;

define( 'NHH_CORE_VERSION', '0.6.89' );
define( 'NHH_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'NHH_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once NHH_CORE_DIR . 'includes/post-types.php';
require_once NHH_CORE_DIR . 'includes/fields.php';
require_once NHH_CORE_DIR . 'includes/helpers.php';
require_once NHH_CORE_DIR . 'includes/filters.php';
require_once NHH_CORE_DIR . 'includes/blocks.php';
require_once NHH_CORE_DIR . 'includes/plans.php';
require_once NHH_CORE_DIR . 'includes/breadcrumbs.php';
require_once NHH_CORE_DIR . 'includes/import.php';
require_once NHH_CORE_DIR . 'includes/import-admin.php';
require_once NHH_CORE_DIR . 'includes/import-projects.php';
require_once NHH_CORE_DIR . 'includes/import-journal.php';
require_once NHH_CORE_DIR . 'includes/inquiry.php';
require_once NHH_CORE_DIR . 'includes/land-journal.php';
require_once NHH_CORE_DIR . 'includes/journal-seo.php';
require_once NHH_CORE_DIR . 'includes/remote-media.php';
require_once NHH_CORE_DIR . 'includes/environment.php';
require_once NHH_CORE_DIR . 'includes/security.php';
require_once NHH_CORE_DIR . 'includes/seo-meta.php';
require_once NHH_CORE_DIR . 'includes/landing.php';
require_once NHH_CORE_DIR . 'includes/guides.php';
require_once NHH_CORE_DIR . 'includes/site-icon.php';
require_once NHH_CORE_DIR . 'includes/schema.php';
require_once NHH_CORE_DIR . 'includes/portfolio.php';
require_once NHH_CORE_DIR . 'includes/jobtread-sync.php';
require_once NHH_CORE_DIR . 'includes/reviews.php';
require_once NHH_CORE_DIR . 'includes/rank-math.php';
require_once NHH_CORE_DIR . 'includes/preconstruction.php';
require_once NHH_CORE_DIR . 'includes/call-intake.php';
require_once NHH_CORE_DIR . 'includes/relocation.php';
require_once NHH_CORE_DIR . 'includes/ai-visibility.php';
require_once NHH_CORE_DIR . 'includes/faq.php';
require_once NHH_CORE_DIR . 'includes/barndominiums.php';
require_once NHH_CORE_DIR . 'includes/lead-attribution.php';
require_once NHH_CORE_DIR . 'includes/agents-page.php';
require_once NHH_CORE_DIR . 'includes/journal-new.php';
require_once NHH_CORE_DIR . 'includes/project-merges.php';
require_once NHH_CORE_DIR . 'includes/portal/data.php';
require_once NHH_CORE_DIR . 'includes/portal/accounts.php';
require_once NHH_CORE_DIR . 'includes/portal/warranty.php';
require_once NHH_CORE_DIR . 'includes/portal/admin.php';
require_once NHH_CORE_DIR . 'includes/portal/view.php';

register_activation_hook(
	__FILE__,
	static function () {
		nhh_register_content_types();
		nhh_seed_terms();
		nhh_register_plan_data();
		nhh_seed_plan_terms();
		flush_rewrite_rules();
	}
);

register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
