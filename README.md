# Promotions Update WooCommerce Plugin

## Description
Fetches mock API data and displays it in WordPress admin under a new "Promotions" menu. Optionally updates daily via cron.

## Features
- Fetch data from API using `wp_remote_get`
- Display promotions in admin dashboard
- Optional daily cron update
- Modular class-based design

## Installation
1. Upload `promotions-update` folder to `/wp-content/plugins/`.
2. Activate plugin from WordPress admin.
3. Visit **Promotions** menu to view data.

## Hooks Used
- `admin_menu` → create admin page
- `wp_remote_get` → fetch API safely
- `wp_schedule_event` → schedule cron job

## Notes
- Mock API: https://6912089152a60f10c8205b76.mockapi.io/test/ecommerce/TestData
- Admin displays `date`, `title`, `image`, `price`, `id` in a table
- Images show directly in table, not just links
