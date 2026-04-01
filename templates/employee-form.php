<?php
/**
 * Employee Management Form Template
 */

$id       = isset( $_GET['id'] ) ? (int) $_GET['id'] : 0;
$employee = null;

if ( $id ) {
    global $wpdb;
    $employee = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$wpdb->prefix}em_employees WHERE id = %d", $id ) );
}

$is_edit = (bool) $employee;
?>

<div class="wrap">
    <h1><?php echo $is_edit ? esc_html__( 'Edit Employee', 'employee-manager' ) : esc_html__( 'Add New Employee', 'employee-manager' ); ?></h1>
    
    <div id="em-ajax-notice" style="display:none;"></div>

    <form id="em-employee-form" class="em-card-form">
        <input type="hidden" id="employee_id" value="<?php echo (int) $id; ?>">
        
        <table class="form-table">
            <tr>
                <th scope="row"><label for="full_name"><?php esc_html_e( 'Full Name', 'employee-manager' ); ?></label></th>
                <td><input type="text" id="full_name" class="regular-text" value="<?php echo $is_edit ? esc_attr( $employee->full_name ) : ''; ?>" required></td>
            </tr>
            <tr>
                <th scope="row"><label for="email"><?php esc_html_e( 'Email', 'employee-manager' ); ?></label></th>
                <td><input type="email" id="email" class="regular-text" value="<?php echo $is_edit ? esc_attr( $employee->email ) : ''; ?>" required></td>
            </tr>
            <tr>
                <th scope="row"><label for="department"><?php esc_html_e( 'Department', 'employee-manager' ); ?></label></th>
                <td><input type="text" id="department" class="regular-text" value="<?php echo $is_edit ? esc_attr( $employee->department ) : ''; ?>"></td>
            </tr>
            <tr>
                <th scope="row"><label for="job_title"><?php esc_html_e( 'Job Title', 'employee-manager' ); ?></label></th>
                <td><input type="text" id="job_title" class="regular-text" value="<?php echo $is_edit ? esc_attr( $employee->job_title ) : ''; ?>"></td>
            </tr>
        </table>

        <?php wp_nonce_field( 'wp_rest' ); ?>

        <p class="submit">
            <button type="submit" id="submit_employee" class="button button-primary">
                <?php echo $is_edit ? esc_html__( 'Update Profile', 'employee-manager' ) : esc_html__( 'Save Employee', 'employee-manager' ); ?>
            </button>
            <span class="spinner"></span>
        </p>
    </form>
</div>