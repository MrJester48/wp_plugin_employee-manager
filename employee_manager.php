<?php
/**
 * Plugin Name:       Employee Manager
 * Plugin URI:        https://wedevs.com/
 * Description:       A professional tool for managing employee records and internal team data.
 * Version:           1.0.0
 * Author:            weDevs
 * Author URI:        https://wedevs.com/
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       employee-manager
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Check if composer autoload exists (Phase 1 preparation)
if ( file_exists( __DIR__ . '/vendor/autoload.php' ) ) {
    require_once __DIR__ . '/vendor/autoload.php';
}

/**
 * The main plugin class
 */
final class Employee_Manager {

    /**
     * Plugin version
     *
     * @var string
     */
    const version = '1.0.0';

    /**
     * Class constructor
     */
    private function __construct() {
        $this->define_constants();

        register_activation_hook( __FILE__, [ $this, 'activate' ] );

        add_action( 'plugins_loaded', [ $this, 'init_plugin' ] );
    }

    /**
     * Initializes a singleton instance
     *
     * @return \Employee_Manager
     */
    public static function init() {
        static $instance = false;

        if ( ! $instance ) {
            $instance = new self();
        }

        return $instance;
    }

    /**
     * Define the required plugin constants
     *
     * @return void
     */
    public function define_constants() {
        define( 'EMPLOYEE_MANAGER_VERSION', self::version );
        define( 'EMPLOYEE_MANAGER_FILE', __FILE__ );
        define( 'EMPLOYEE_MANAGER_PATH', __DIR__ );
        define( 'EMPLOYEE_MANAGER_URL', plugins_url( '', EMPLOYEE_MANAGER_FILE ) );
        define( 'EMPLOYEE_MANAGER_ASSETS', EMPLOYEE_MANAGER_URL . '/assets' );
    }

    /**
     * Initialize the plugin
     *
     * @return void
     */
    public function init_plugin() {
        if ( is_admin() ) {
            new WeDevs\EmployeeManager\Admin();
        }
    }

    /**
     * Do stuff upon plugin activation
     *
     * @return void
     */
    public function activate() {
        $installed = get_option( 'employee_manager_installed' );

        if ( ! $installed ) {
            update_option( 'employee_manager_installed', time() );
        }

        update_option( 'employee_manager_version', EMPLOYEE_MANAGER_VERSION );
        
        // This is also where we will call our Database Table creation function later
    }
}

/**
 * Initializes the main plugin
 *
 * @return \Employee_Manager
 */
function employee_manager() {
    return Employee_Manager::init();
}

// kick-off the plugin
employee_manager();