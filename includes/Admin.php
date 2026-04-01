<?php

namespace WeDevs\EmployeeManager;

/**
 * Admin handler class
 */
class Admin {

    /**
     * Class constructor
     */
    public function __construct() {
        // Instantiate Admin Menu from the sub-folder
        new Admin\Menu();
        new Admin\Form_Handler();
    }
}