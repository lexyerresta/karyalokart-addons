<?php
/**
 * Removes the plugin's only stored data when it is deleted from the Plugins screen.
 *
 * @package Karyalokart\Addons
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'karyalokart_addons_disabled_widgets' );
