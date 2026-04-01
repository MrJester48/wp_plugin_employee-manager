<?php

namespace WeDevs\EmployeeManager\Admin;

/**
 * Form Handler class
 * * Handles form submissions and data deletion.
 */
class Form_Handler {

    /**
     * Initialize the class
     */
    public function __construct() {
        add_action( 'admin_init', [ $this, 'handle_form' ] );
    }

    /**
     * Handle the form submission and deletion
     * * @return void
     */
    public function handle_form() {
        // 1. Handle Delete Action
        if ( isset( $_GET['action'] ) && $_GET['action'] === 'delete' ) {
            $this->handle_delete();
        }

        // 2. Handle Add New Employee Submission
        if ( ! isset( $_POST['submit_employee'] ) ) {
            return;
        }

        // Security: Check Nonce
        if ( ! wp_verify_nonce( $_POST['_wpnonce'], 'em-new-employee' ) ) {
            wp_die( __( 'Are you cheating?', 'employee-manager' ) );
        }

        // Security: Check Permissions
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( __( 'Permission Denied', 'employee-manager' ) );
        }

        // Sanitize Input Data
        $full_name  = isset( $_POST['full_name'] ) ? sanitize_text_field( $_POST['full_name'] ) : '';
        $email      = isset( $_POST['email'] ) ? sanitize_email( $_POST['email'] ) : '';
        $department = isset( $_POST['department'] ) ? sanitize_text_field( $_POST['department'] ) : '';
        $job_title  = isset( $_POST['job_title'] ) ? sanitize_text_field( $_POST['job_title'] ) : '';

        // Simple Validation
        if ( empty( $full_name ) || empty( $email ) ) {
            return;
        }

        global $wpdb;

        // Insert into Database
        $inserted = $wpdb->insert(
            $wpdb->prefix . 'em_employees',
            [
                'full_name'  => $full_name,
                'email'      => $email,
                'department' => $department,
                'job_title'  => $job_title,
                'status'     => 'active',
                'created_at' => current_time( 'mysql' ),
            ],
            [
                '%s', '%s', '%s', '%s', '%s', '%s'
            ]
        );

        if ( ! $inserted ) {
            wp_die( __( 'Failed to insert data', 'employee-manager' ) );
        }

        // Redirect with success message
        $redirect_to = admin_url( 'admin.php?page=employee-manager&inserted=1' );
        wp_redirect( $redirect_to );
        exit;
    }

    /**
     * Handle the deletion of an employee
     * * @return void
     */
    private function handle_delete() {
        $id = isset( $_GET['id'] ) ? intval( $_GET['id'] ) : 0;

        // Security: Check Nonce
        if ( ! wp_verify_nonce( $_GET['_wpnonce'], 'em-delete-employee' ) ) {
            wp_die( __( 'Security check failed', 'employee-manager' ) );
        }

        // Security: Check Permissions
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( __( 'Permission Denied', 'employee-manager' ) );
        }

        global $wpdb;
        $wpdb->delete( $wpdb->prefix . 'em_employees', [ 'id' => $id ], [ '%d' ] );

        // Redirect with delete success message
        $redirect_to = admin_url( 'admin.php?page=employee-manager&deleted=1' );
        wp_redirect( $redirect_to );
        exit;
    }
}