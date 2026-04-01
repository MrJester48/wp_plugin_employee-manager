<?php

namespace WeDevs\EmployeeManager\Admin;

/**
 * Admin Menu handler class
 */
class Menu {

    /**
     * Initialize the class
     */
    public function __construct() {
        // Register the menu in the WordPress Sidebar
        add_action( 'admin_menu', [ $this, 'admin_menu' ] );

        // Register the success/error notices
        add_action( 'admin_notices', [ $this, 'show_notices' ] );
    }

    /**
     * Register the admin menu page
     * * @return void
     */
    public function admin_menu() {
        $parent_slug = 'employee-manager';
        $capability  = 'manage_options';

        $hook = add_menu_page(
            __( 'Employee Manager', 'employee-manager' ),
            __( 'Employee Manager', 'employee-manager' ),
            $capability,
            $parent_slug,
            [ $this, 'plugin_page' ],
            'dashicons-businessman',
            25
        );

        // Load CSS/JS only on this specific admin page using the $hook suffix
        add_action( 'admin_print_styles-' . $hook, [ $this, 'enqueue_assets' ] );
    }

    /**
     * Enqueue registered assets for the admin page
     * * @return void
     */
    public function enqueue_assets() {
        wp_enqueue_style( 'em-admin-style' );
        wp_enqueue_script( 'em-admin-script' );
    }

    /**
     * Show admin notices based on URL parameters
     * * @return void
     */
    public function show_notices() {
        if ( isset( $_GET['inserted'] ) ) {
            printf( '<div class="notice notice-success is-dismissible"><p>%s</p></div>', __( 'Employee has been saved successfully!', 'employee-manager' ) );
        }

        if ( isset( $_GET['deleted'] ) ) {
            printf( '<div class="notice notice-success is-dismissible"><p>%s</p></div>', __( 'Employee has been deleted successfully!', 'employee-manager' ) );
        }
    }

    /**
     * Render the plugin page content
     * * Switches between the List View and the Form View based on the URL 'action'
     * * @return void
     */
    public function plugin_page() {
        $action = isset( $_GET['action'] ) ? $_GET['action'] : 'list';

        switch ( $action ) {
            case 'new':
                $template = EMPLOYEE_MANAGER_PATH . '/templates/employee-form.php';
                break;
            
            default:
                $template = EMPLOYEE_MANAGER_PATH . '/templates/employee-list.php';
                break;
        }

        if ( file_exists( $template ) ) {
            include $template;
        } else {
            echo '<div class="error"><p>' . __( 'Template file not found!', 'employee-manager' ) . '</p></div>';
        }
    }
}