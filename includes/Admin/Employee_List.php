<?php

namespace WeDevs\EmployeeManager\Admin;

/**
 * Data Management Class
 */
class Employee_List {

    /**
     * Retrieve employees with optional filtering
     *
     * @param array $args Query arguments.
     * @return array List of employee objects.
     */
    public function get_employees( $args = [] ) {
        global $wpdb;

        $defaults = [
            'number'  => 20,
            'offset'  => 0,
            'orderby' => 'id',
            'order'   => 'ASC',
            's'       => '',
        ];

        $args  = wp_parse_args( $args, $defaults );
        $table = $wpdb->prefix . 'em_employees';
        $sql   = "SELECT * FROM {$table}";
        $where = "";

        if ( ! empty( $args['s'] ) ) {
            $search = $wpdb->esc_like( $args['s'] );
            $where  = $wpdb->prepare( 
                " WHERE full_name LIKE %s OR email LIKE %s OR department LIKE %s", 
                '%' . $search . '%', '%' . $search . '%', '%' . $search . '%' 
            );
        }

        $order = " ORDER BY {$args['orderby']} {$args['order']}";
        $limit = $wpdb->prepare( " LIMIT %d, %d", $args['offset'], $args['number'] );

        return $wpdb->get_results( $sql . $where . $order . $limit );
    }
}