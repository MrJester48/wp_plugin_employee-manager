<?php

namespace WeDevs\EmployeeManager;

/**
 * Assets handler class
 */
class Assets {

    /**
     * Class constructor
     */
    public function __construct() {
        add_action( 'wp_enqueue_scripts', [ $this, 'register_assets' ] );
        add_action( 'admin_enqueue_scripts', [ $this, 'register_assets' ] );
    }

    /**
     * Define the scripts for the plugin
     */
    public function get_scripts() {
        return [
            'em-admin-script' => [
                'src'     => EMPLOYEE_MANAGER_ASSETS . '/js/admin.js',
                'deps'    => [ 'jquery', 'wp-util' ],
                'version' => filemtime( EMPLOYEE_MANAGER_PATH . '/assets/js/admin.js' ),
            ],
        ];
    }

    /**
     * Define the styles for the plugin
     */
    public function get_styles() {
        return [
            'em-admin-style' => [
                'src'     => EMPLOYEE_MANAGER_ASSETS . '/css/admin.css',
                'version' => filemtime( EMPLOYEE_MANAGER_PATH . '/assets/css/admin.css' ),
            ],
        ];
    }

    /**
     * Register all scripts and styles
     */
    public function register_assets() {
        $scripts = $this->get_scripts();
        $styles  = $this->get_styles();

        foreach ( $scripts as $handle => $script ) {
            $deps = isset( $script['deps'] ) ? $script['deps'] : false;
            wp_register_script( $handle, $script['src'], $deps, $script['version'], true );

            // Pass data to JavaScript
            if ( 'em-admin-script' === $handle ) {
                wp_localize_script( $handle, 'weDevsEmployeeManager', [
                    'root'    => esc_url_raw( rest_url( 'employee-manager/v1' ) ),
                    'nonce'   => wp_create_nonce( 'wp_rest' ),
                    'confirm' => __( 'Are you sure?', 'employee-manager' )
                ] );
            }
        }

        foreach ( $styles as $handle => $style ) {
            wp_register_style( $handle, $style['src'], [], $style['version'] );
        }
    }
}