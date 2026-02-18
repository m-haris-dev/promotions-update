<?php

if (!defined('ABSPATH')) {
	exit;
}

final class PU_Admin {

	public static function init() {
		add_action('admin_menu', [__CLASS__, 'menu']);
		add_action('admin_post_pu_refresh_promotions', [__CLASS__, 'manual_refresh']);
	}

	public static function menu() {
		add_menu_page(
			__('Promotions', 'promotions-update-pu'),
			__('Promotions', 'promotions-update-pu'),
			'manage_options',
			'pu-promotions',
			[__CLASS__, 'page'],
			'dashicons-megaphone',
			56
		);
	}

	public static function manual_refresh() {
		if (!current_user_can('manage_options')) {
			wp_die(__('You are not allowed to do this.', 'promotions-update-pu'));
		}

		check_admin_referer('pu_refresh_promotions');

		if (class_exists('PU_API')) {
			PU_API::refresh_cache();
		}

		wp_safe_redirect(admin_url('admin.php?page=pu-promotions'));
		exit;
	}

	public static function page() {
		if (!current_user_can('manage_options')) {
			return;
		}

		$data = class_exists('PU_API') ? PU_API::get_cached_data() : [];
		$last_updated = class_exists('PU_API') ? PU_API::get_last_updated() : 0;

		?>
		<div class="wrap">
			<h1><?php echo esc_html__('Promotions', 'promotions-update-pu'); ?></h1>

			<p>
				<?php echo esc_html__('This data is fetched from the mock API and cached in the database.', 'promotions-update-pu'); ?>
			</p>

			<form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" style="margin: 12px 0;">
				<input type="hidden" name="action" value="pu_refresh_promotions">
				<?php wp_nonce_field('pu_refresh_promotions'); ?>
				<?php submit_button(__('Refresh Now', 'promotions-update-pu'), 'primary', 'submit', false); ?>
			</form>

			<p style="margin-top: 6px;">
				<strong><?php echo esc_html__('Last Updated:', 'promotions-update-pu'); ?></strong>
				<?php
				if ($last_updated > 0) {
					echo esc_html(wp_date('Y-m-d H:i:s', $last_updated));
				} else {
					echo esc_html__('Never', 'promotions-update-pu');
				}
				?>
			</p>

			<?php if (empty($data)) : ?>
				<div class="notice notice-warning">
					<p><?php echo esc_html__('No data found. Click "Refresh Now" to fetch from API.', 'promotions-update-pu'); ?></p>
				</div>
			<?php else : ?>
				<table class="widefat striped" style="margin-top: 14px;">
					<thead>
						<tr>
							<th><?php echo esc_html__('ID', 'promotions-update-pu'); ?></th>
                            <th><?php echo esc_html__('Image', 'promotions-update-pu'); ?></th>
							<th><?php echo esc_html__('Title', 'promotions-update-pu'); ?></th>
							<th><?php echo esc_html__('Price', 'promotions-update-pu'); ?></th>
							<th><?php echo esc_html__('Date', 'promotions-update-pu'); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ($data as $row) : ?>
							<tr>
								<td><?php echo esc_html($row['id'] ?? '-'); ?></td>
                                <td>
                                <?php if (!empty($row['image'])) : ?>
                                    <img
                                        src="<?php echo esc_url($row['image']); ?>"
                                        alt="<?php echo esc_attr($row['title'] ?? 'Promotion'); ?>"
                                        style="width:50px;height:50px;object-fit:cover;border-radius:6px;"
                                    />
                                <?php else : ?>
                                    -
                                <?php endif; ?>
                                </td>
								<td><?php echo esc_html($row['title'] ?? '-'); ?></td>
								<td><?php echo esc_html($row['price'] ?? '-'); ?></td>
								<td><?php echo esc_html($row['date'] ?? '-'); ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			<?php endif; ?>
		</div>
		<?php
	}
}
