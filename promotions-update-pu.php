<?php
/**
 * Plugin Name: Promotions Update
 * Description: Fetches promotions data from a mock API and displays it in WordPress admin. Includes daily cron updates.
 * Version: 1.0.0
 * Author: Muhammad Haris
 * Text Domain: promotions-update-pu
 */

if (!defined('ABSPATH')) {
	exit;
}

final class PU_Promotions_Update_Plugin {

	const VERSION = '1.0.0';
	const API_URL = 'https://6912089152a60f10c8205b76.mockapi.io/test/ecommerce/TestData';

	private static $instance = null;

	public static function instance() {
		if (null === self::$instance) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action('plugins_loaded', [$this, 'boot']);
		register_activation_hook(__FILE__, [$this, 'activate']);
		register_deactivation_hook(__FILE__, [$this, 'deactivate']);
	}

	public function boot() {
		$this->includes();

		PU_API::init(self::API_URL);
		PU_Admin::init();
		PU_Cron::init();
	}

	private function includes() {
		require_once plugin_dir_path(__FILE__) . 'includes/class-pu-api.php';
		require_once plugin_dir_path(__FILE__) . 'includes/class-pu-admin.php';
		require_once plugin_dir_path(__FILE__) . 'includes/class-pu-cron.php';
	}

	public function activate() {
		$this->includes();

		PU_API::init(self::API_URL);
		PU_Cron::schedule();

		PU_API::refresh_cache();
	}

	public function deactivate() {
		$this->includes();
		PU_Cron::unschedule();
	}
}

PU_Promotions_Update_Plugin::instance();
