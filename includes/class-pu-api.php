<?php

if (!defined('ABSPATH')) {
	exit;
}

final class PU_API {

	const OPTION_KEY = 'pu_promotions_data';
	const OPTION_LAST_UPDATED = 'pu_promotions_last_updated';

	private static $api_url = '';

	public static function init($api_url) {
		self::$api_url = esc_url_raw((string) $api_url);
	}

	public static function get_cached_data() {
		$data = get_option(self::OPTION_KEY, []);

		if (!is_array($data)) {
			return [];
		}

		return $data;
	}

	public static function get_last_updated() {
		$time = get_option(self::OPTION_LAST_UPDATED, 0);
		return absint($time);
	}

	public static function refresh_cache() {
		$response = wp_remote_get(self::$api_url, [
			'timeout' => 15,
			'headers' => [
				'Accept' => 'application/json',
			],
		]);

		if (is_wp_error($response)) {
			return false;
		}

		$code = wp_remote_retrieve_response_code($response);
		if ($code < 200 || $code >= 300) {
			return false;
		}

		$body = wp_remote_retrieve_body($response);
		if (!$body) {
			return false;
		}

		$data = json_decode($body, true);
		if (!is_array($data)) {
			return false;
		}

		update_option(self::OPTION_KEY, $data, false);
		update_option(self::OPTION_LAST_UPDATED, time(), false);

		return true;
	}
}
