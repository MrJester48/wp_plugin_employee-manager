<?php

namespace WeDevs\EmployeeManager;

/**
 * Installer class to handle plugin setup
 */
class Installer {

    /**
     * Run the installation process
     */
    public function run() {
        $this->add_version();
        $this->create_tables();
    }

    /**
     * Record installation time and version
     */
    public function add_version() {
        $installed = get_option( 'employee_manager_installed' );

        if ( ! $installed ) {
            update_option( 'employee_manager_installed', time() );
        }

        update_option( 'employee_manager_version', EMPLOYEE_MANAGER_VERSION );
    }

    /**
     * Create custom database tables for employees
     */
    public function create_tables() {
        global $wpdb;

        $charset_collate = $wpdb->get_charset_collate();
        $table_name      = $wpdb->prefix . 'em_employees';

        // weDevs Standard SQL: Double spaces after PRIMARY KEY
        $sql = "CREATE TABLE $table_name (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            full_name varchar(100) NOT NULL,
            email varchar(100) NOT NULL,
            phone varchar(20) DEFAULT '',
            department varchar(50) DEFAULT '',
            job_title varchar(50) DEFAULT '',
            salary decimal(10,2) DEFAULT 0.00,
            date_joined date DEFAULT '0000-00-00' NOT NULL,
            photo_id bigint(20) UNSIGNED DEFAULT NULL,
            status varchar(20) DEFAULT 'active',
            created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            PRIMARY KEY  (id),
            UNIQUE KEY email (email)
        ) $charset_collate;";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta( $sql );
    }
}