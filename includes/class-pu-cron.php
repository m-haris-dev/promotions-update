<?php

if (!defined('ABSPATH')) {
	exit;
}

final class PU_Cron {

	const HOOK = 'pu_daily_promotions_update';

	public static function init() {
		add_action(self::HOOK, [__CLASS__, 'run']);
	}

	public static function schedule() {
		if (wp_next_scheduled(self::HOOK)) {
			return;
		}

		wp_schedule_event(time() + 60, 'daily', self::HOOK);
	}

	public static function unschedule() {
		$timestamp = wp_next_scheduled(self::HOOK);

		while ($timestamp) {
			wp_unschedule_event($timestamp, self::HOOK);
			$timestamp = wp_next_scheduled(self::HOOK);
		}
	}

	public static function run() {
		if (class_exists('PU_API')) {
			PU_API::refresh_cache();
		}
	}
}
