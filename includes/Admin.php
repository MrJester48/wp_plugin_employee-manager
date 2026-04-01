<?php

namespace WeDevs\EmployeeManager;

/**
 * Admin handler class
 */
class Admin {

    /**
     * Initialize the class
     */
    public function __construct() {
        add_action( 'admin_menu', [ $this, 'admin_menu' ] );
    }

    /**
     * Register the admin menu
     *
     * @return void
     */
    public function admin_menu() {
        $parent_slug = 'employee-manager';
        $capability  = 'manage_options';

        add_menu_page(
            __( 'Employee Manager', 'employee-manager' ),
            __( 'Employee Manager', 'employee-manager' ),
            $capability,
            $parent_slug,
            [ $this, 'plugin_page' ],
            'dashicons-businessman',
            25
        );
    }

    /**
     * Render the plugin page
     *
     * @return void
     */
    public function plugin_page() {
        echo '<div class="wrap"><h1>' . __( 'Employee Manager', 'employee-manager' ) . '</h1></div>';
    }
}