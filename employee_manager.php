<?php
/**
 * Plugin Name:       Employee Manager
 * Plugin URI:        https://wedevs.com/
 * Description:       A structured system for managing employee records inside WordPress.
 * Version:           1.0.0
 * Author:            weDevs
 * Author URI:        https://wedevs.com/
 * License:           GPL v2 or later
 * Text Domain:       employee-manager
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

// Load the Composer autoloader
require_once __DIR__ . '/vendor/autoload.php';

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

        // Activation hook to run the installer
        register_activation_hook( __FILE__, [ $this, 'activate' ] );

        // Initialize the plugin after all plugins are loaded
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
     */
    public function define_constants() {
        define( 'EMPLOYEE_MANAGER_VERSION', self::version );
        define( 'EMPLOYEE_MANAGER_FILE', __FILE__ );
        define( 'EMPLOYEE_MANAGER_PATH', __DIR__ );
        define( 'EMPLOYEE_MANAGER_URL', plugins_url( '', EMPLOYEE_MANAGER_FILE ) );
        define( 'EMPLOYEE_MANAGER_ASSETS', EMPLOYEE_MANAGER_URL . '/assets' );
    }

    /**
     * Initialize the plugin components
     */
    public function init_plugin() {
        // Initialize Assets handler
        new WeDevs\EmployeeManager\Assets();
        new WeDevs\EmployeeManager\Api();

        if ( is_admin() ) {
            new WeDevs\EmployeeManager\Admin();
        }
    }

    /**
     * Run the installer on plugin activation
     */
    public function activate() {
        $installer = new WeDevs\EmployeeManager\Installer();
        $installer->run();
    }
}

/**
 * Initializes the main plugin helper function
 *
 * @return \Employee_Manager
 */
function employee_manager() {
    return Employee_Manager::init();
}

// Kick-off the plugin
employee_manager();