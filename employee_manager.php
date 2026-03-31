<?php
/**
 * Copyright (c) 2026 weDevs (email: mehedi@weDevs.com). All rights reserved.
 *
 * Released under the GPL license
 * http://www.opensource.org/licenses/gpl-license.php
 *
 * This is an add-on for WordPress
 * http://wordpress.org/
 *
 * ****************************************************************************
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 2 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program; if not, write to the Free Software
 * Foundation, Inc., 51 Franklin St, Fifth Floor, Boston, MA 02110-1301 USA
 *
 * ****************************************************************************
 */

/**
 * Plugin Name:       Employee Manager
 * Plugin URI:        https://wordpress.org/plugins/employee-manager/
 * Description:       A professional tool for managing employee records and internal team data.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Md. Mehedi Hasan
 * Author URI:        https://weDevs.com/
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       employee-manager
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**if( is_admin() ){
    require_once dirname( __FILE__ ) . '/includes/admin/profile.php';
}*/

/**
 * Print SEO tags in the header
 * * @return void
 */
function employee_manager_seo_tags() {
    ?>
    <meta name="description" content="Employee Management System | Powered by weDevs" />
    <meta name="keywords" content="employee, manager, hr, php, wordpress, wedevs" />
    <?php
}
add_action( 'wp_head', 'employee_manager_seo_tags' );

/**
 * Add a custom message to the site footer
 */
