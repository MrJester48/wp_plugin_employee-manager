<?php

namespace WeDevs\EmployeeManager\Api;

use WP_REST_Controller;
use WP_REST_Server;
use WP_Error;
use WP_REST_Request;
use WP_REST_Response;

/**
 * REST API Employees Controller
 *
 * Handles all RESTful interactions for the Employee entity.
 */
class Employees extends WP_REST_Controller {

    /**
     * Constructor
     */
    public function __construct() {
        $this->namespace = 'employee-manager/v1';
        $this->rest_base = 'employees';
    }

    /**
     * Register REST API routes
     *
     * @return void
     */
    public function register_routes() {
        register_rest_route(
            $this->namespace,
            '/' . $this->rest_base,
            [
                [
                    'methods'             => WP_REST_Server::READABLE,
                    'callback'            => [ $this, 'get_items' ],
                    'permission_callback' => [ $this, 'get_items_permissions_check' ],
                ],
                [
                    'methods'             => WP_REST_Server::CREATABLE,
                    'callback'            => [ $this, 'create_item' ],
                    'permission_callback' => [ $this, 'create_item_permissions_check' ],
                    'args'                => $this->get_endpoint_args_for_item_schema( WP_REST_Server::CREATABLE ),
                ],
            ]
        );

        register_rest_route(
            $this->namespace,
            '/' . $this->rest_base . '/(?P<id>[\d]+)',
            [
                [
                    'methods'             => WP_REST_Server::EDITABLE,
                    'callback'            => [ $this, 'update_item' ],
                    'permission_callback' => [ $this, 'create_item_permissions_check' ],
                ],
                [
                    'methods'             => WP_REST_Server::DELETABLE,
                    'callback'            => [ $this, 'delete_item' ],
                    'permission_callback' => [ $this, 'delete_item_permissions_check' ],
                ],
            ]
        );
    }

    /**
     * Check if a given request has access to read/write employees
     */
    public function get_items_permissions_check( $request ) {
        return current_user_can( 'manage_options' );
    }

    public function create_item_permissions_check( $request ) {
        return $this->get_items_permissions_check( $request );
    }

    public function delete_item_permissions_check( $request ) {
        return $this->get_items_permissions_check( $request );
    }

    /**
     * Fetch all employees
     */
    public function get_items( $request ) {
        $list_handler = new \WeDevs\EmployeeManager\Admin\Employee_List();
        $employees    = $list_handler->get_employees();
        $data         = [];

        foreach ( $employees as $employee ) {
            $data[] = $this->prepare_item_for_response( $employee, $request );
        }

        return rest_ensure_response( $data );
    }

    /**
     * Create a new employee
     */
    public function create_item( $request ) {
        $data = $this->prepare_item_for_database( $request );

        if ( empty( $data['full_name'] ) || empty( $data['email'] ) ) {
            return new WP_Error( 'rest_invalid_param', __( 'Name and email are required.', 'employee-manager' ), [ 'status' => 400 ] );
        }

        global $wpdb;
        $inserted = $wpdb->insert( $wpdb->prefix . 'em_employees', $data );

        if ( ! $inserted ) {
            return new WP_Error( 'rest_db_error', __( 'Database insertion failed.', 'employee-manager' ), [ 'status' => 500 ] );
        }

        return rest_ensure_response( [ 'message' => __( 'Employee successfully created!', 'employee-manager' ) ] );
    }

    /**
     * Update an employee
     */
    public function update_item( $request ) {
        $id   = (int) $request['id'];
        $data = $this->prepare_item_for_database( $request );

        global $wpdb;
        $updated = $wpdb->update( $wpdb->prefix . 'em_employees', $data, [ 'id' => $id ] );

        if ( false === $updated ) {
            return new WP_Error( 'rest_db_error', __( 'Failed to update record.', 'employee-manager' ), [ 'status' => 500 ] );
        }

        return rest_ensure_response( [ 'message' => __( 'Employee successfully updated!', 'employee-manager' ) ] );
    }

    /**
     * Delete an employee
     */
    public function delete_item( $request ) {
        $id = (int) $request['id'];

        global $wpdb;
        $deleted = $wpdb->delete( $wpdb->prefix . 'em_employees', [ 'id' => $id ] );

        if ( ! $deleted ) {
            return new WP_Error( 'rest_not_found', __( 'Record not found.', 'employee-manager' ), [ 'status' => 404 ] );
        }

        return rest_ensure_response( [ 'message' => __( 'Employee deleted successfully.', 'employee-manager' ) ] );
    }

    /**
     * Prepare data for database entry
     */
    protected function prepare_item_for_database( $request ) {
        return [
            'full_name'  => sanitize_text_field( $request->get_param( 'full_name' ) ),
            'email'      => sanitize_email( $request->get_param( 'email' ) ),
            'department' => sanitize_text_field( $request->get_param( 'department' ) ),
            'job_title'  => sanitize_text_field( $request->get_param( 'job_title' ) ),
            'status'     => 'active',
            'created_at' => current_time( 'mysql' ),
        ];
    }

    /**
     * Prepare item for API response
     */
    public function prepare_item_for_response( $item, $request ) {
        return [
            'id'         => (int) $item->id,
            'full_name'  => esc_html( $item->full_name ),
            'email'      => esc_html( $item->email ),
            'department' => esc_html( $item->department ),
            'job_title'  => esc_html( $item->job_title ),
        ];
    }
}