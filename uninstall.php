<?php
/**
 * Runs when the plugin is deleted. Drops the log table and removes options.
 */

if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

global $wpdb;
$honeill_update_log_table = $wpdb->prefix . 'honeill_update_log';

// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, PluginCheck.Security.DirectDB.UnescapedDBParameter, WordPress.DB.DirectDatabaseQuery.SchemaChange -- dropping this plugin's own table on uninstall
$wpdb->query("DROP TABLE IF EXISTS {$honeill_update_log_table}");

delete_option('honeill_update_log_db_version');
delete_option('honeill_update_log_versions');
