<?php

namespace WeDevs\EmployeeManager;

/**
 * REST API Handler class
 */
class Api {

    /**
     * Initialize the class
     */
    public function __construct() {
        add_action( 'rest_api_init', [ $this, 'register_routes' ] );
    }

    /**
     * Register the API routes
     *
     * @return void
     */
    public function register_routes() {
        (new Api\Employees())->register_routes();
    }
}