<?php
/**
 * Boots the plugin's interface.
 *
 * @since 4.48 every site loads the new interface. Sites still on the previous
 * (legacy, pre-2.0) interface are converted once by the DB update
 * (HT_CTC_Legacy_Migration::legacy_interface_update()). prev/ stays on disk for now.
 *
 * @package ClickToChat
 * @since 2.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'HT_CTC_Switch' ) ) {

	/**
	 * Handles switching between new and legacy plugin interfaces.
	 */
	class HT_CTC_Switch {

		/**
		 * Constructor.
		 */
		public function __construct() {
			$this->define_constants();
			$this->includes();
			$this->to_switch();
		}

		/**
		 * Define plugin-wide constants.
		 *
		 * @return void
		 */
		private function define_constants() {

			$this->define( 'HT_CTC_WP_MIN_VERSION', '4.6' );
			$this->define( 'HT_CTC_PLUGIN_DIR_URL', plugin_dir_url( HT_CTC_PLUGIN_FILE ) );
			$this->define( 'HT_CTC_PLUGIN_BASENAME', plugin_basename( HT_CTC_PLUGIN_FILE ) );
			$this->define( 'HT_CTC_BLOG_NAME', get_bloginfo( 'name' ) );
			// $this->define( 'HT_CTC_SITE_URL', get_site_url() );
			// $this->define( 'HT_CTC_HOME_URL', home_url('/') );
			// $this->define( 'HT_CTC_HOME_URL', get_bloginfo('url') );

			$this->define( 'HT_CTC_PLUGIN_SLUG', 'click-to-chat-for-whatsapp' );

			do_action( 'ht_ctc_ah_define_constants' );
		}

		/**
		 * Include required files.
		 *
		 * @return void
		 */
		private function includes() {
			// Load utils for request handling.
			if ( defined( 'HT_CTC_PLUGIN_DIR' ) ) {
				$utils_path = HT_CTC_PLUGIN_DIR . 'new/inc/utils/class-ht-ctc-utils.php';
				if ( file_exists( $utils_path ) ) {
					require_once $utils_path;
				}
			}
		}

		/**
		 * Define a constant if it does not already exist.
		 *
		 * @param string $name  Constant name.
		 * @param mixed  $value Constant value.
		 */
		private function define( $name, $value ) {
			if ( ! defined( $name ) ) {
				define( $name, $value );
			}
		}

		/**
		 * Load the new interface (HT_CTC_IS_NEW = 'yes').
		 */
		public function to_switch() {

			// Exit early stage. if utils is not loaded.
			if ( ! class_exists( 'HT_CTC_Utils' ) ) {
				return;
			}

			// Integrity check. HT_CTC_Utils is the shared helper used across boot and
			// the entire render path. A stale or partial deploy (or a stale OpCache copy)
			// can leave the class present but missing a method the plugin calls, which
			// would fatal with "call to undefined method" mid-render. If any required
			// method is absent, bail so the site renders normally without the widget.
			foreach ( array( 'get_request_var', 'get_option', 'load_file', 'load_class', 'debug_log', 'pro_url', 'doc_url' ) as $required_util_method ) {
				if ( ! method_exists( 'HT_CTC_Utils', $required_util_method ) ) {
					return;
				}
			}

			/**
			 * New interface for everyone.
			 *
			 * @since 4.48 legacy users (ccw_options['number'] set) load the new
			 * interface too. Their settings are converted once by the DB update
			 * (HT_CTC_Legacy_Migration::legacy_interface_update()), which runs on
			 * plugins_loaded, before the widget renders.
			 */
			$is_new = 'yes';

			// (for testing) forces the new interface. Keep it commented -
			// if you uncomment the line below, add a 'todo(release):' so it cannot ship enabled.
			// $is_new = 'yes';

			// Define HT_CTC_IS_NEW.
			if ( ! defined( 'HT_CTC_IS_NEW' ) ) {
				define( 'HT_CTC_IS_NEW', $is_new );
			}

			// Include related files.
			if ( 'yes' === HT_CTC_IS_NEW ) {
				// New interface.

				// Do not remove this. Required for addons compatibility.
				if ( ! defined( 'HT_CTC_ADMIN_UI' ) ) {
					define( 'HT_CTC_ADMIN_UI', '2026' );
				}

				// Register hooks.
				include_once HT_CTC_PLUGIN_DIR . 'new/inc/class-ht-ctc-register.php';
				register_activation_hook( HT_CTC_PLUGIN_FILE, array( 'HT_CTC_Register', 'activate' ) );
				register_deactivation_hook( HT_CTC_PLUGIN_FILE, array( 'HT_CTC_Register', 'deactivate' ) );
				register_uninstall_hook( HT_CTC_PLUGIN_FILE, array( 'HT_CTC_Register', 'uninstall' ) );

				// Include main file - new.
				include_once HT_CTC_PLUGIN_DIR . 'new/class-ht-ctc.php';

				/**
				 * Retrieve the singleton instance of the Click to Chat core class.
				 *
				 * @return HT_CTC
				 */
				function ht_ctc() {
					return HT_CTC::instance();
				}

				// Boot only if the core class actually loaded. A corrupt or partial
					// deploy (core file missing) then degrades to "no widget" instead of a
					// fatal error on every page load.
				if ( class_exists( 'HT_CTC' ) ) {
					ht_ctc();
				}
			} else {
				// Previous interface. 2017

				// Include main file - previous.
				include_once HT_CTC_PLUGIN_DIR . 'prev/inc/class-ht-ccw.php';

				/**
				 * Retrieve the singleton instance of the legacy Click to Chat class.
				 *
				 * @return HT_CCW
				 */
				function ht_ccw() {
					return HT_CCW::instance();
				}

				// Boot only if the legacy core class actually loaded (see note above).
				if ( class_exists( 'HT_CCW' ) ) {
					ht_ccw();
				}
			}
		}
	}

	new HT_CTC_Switch();

} // END class_exists check
