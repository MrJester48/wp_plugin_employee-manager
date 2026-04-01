<?php
/**
 * Employee List View Template
 */

$search_term  = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';
$list_handler = new \WeDevs\EmployeeManager\Admin\Employee_List();
$employees    = $list_handler->get_employees( [ 's' => $search_term ] );
?>

<div class="wrap">
    <h1 class="wp-heading-inline"><?php esc_html_e( 'Employees', 'employee-manager' ); ?></h1>
    <a href="<?php echo esc_url( admin_url( 'admin.php?page=employee-manager&action=new' ) ); ?>" class="page-title-action">
        <?php esc_html_e( 'Add New', 'employee-manager' ); ?>
    </a>
    
    <hr class="wp-header-end">

    <div class="em-list-header">
        <form method="get" class="search-form">
            <input type="hidden" name="page" value="employee-manager">
            <p class="search-box">
                <input type="search" name="s" value="<?php echo esc_attr( $search_term ); ?>" placeholder="<?php esc_attr_e( 'Search Employees...', 'employee-manager' ); ?>">
                <?php submit_button( __( 'Search', 'employee-manager' ), 'button', '', false ); ?>
                <?php if ( $search_term ) : ?>
                    <a href="<?php echo esc_url( admin_url( 'admin.php?page=employee-manager' ) ); ?>" class="button"><?php esc_html_e( 'Clear', 'employee-manager' ); ?></a>
                <?php endif; ?>
            </p>
        </form>
    </div>

    <table class="wp-list-table widefat fixed striped table-view-list employees">
        <thead>
            <tr>
                <th scope="col" class="manage-column column-primary"><?php esc_html_e( 'Name', 'employee-manager' ); ?></th>
                <th scope="col"><?php esc_html_e( 'Email', 'employee-manager' ); ?></th>
                <th scope="col"><?php esc_html_e( 'Department', 'employee-manager' ); ?></th>
                <th scope="col"><?php esc_html_e( 'Job Title', 'employee-manager' ); ?></th>
                <th scope="col" class="column-actions"><?php esc_html_e( 'Actions', 'employee-manager' ); ?></th>
            </tr>
        </thead>
        <tbody id="the-list">
            <?php if ( ! empty( $employees ) ) : ?>
                <?php foreach ( $employees as $employee ) : ?>
                    <tr id="employee-row-<?php echo (int) $employee->id; ?>">
                        <td class="column-primary"><strong><?php echo esc_html( $employee->full_name ); ?></strong></td>
                        <td><?php echo esc_html( $employee->email ); ?></td>
                        <td><?php echo esc_html( $employee->department ); ?></td>
                        <td><?php echo esc_html( $employee->job_title ); ?></td>
                        <td class="column-actions">
                            <a href="<?php echo esc_url( admin_url( 'admin.php?page=employee-manager&action=edit&id=' . (int) $employee->id ) ); ?>"><?php esc_html_e( 'Edit', 'employee-manager' ); ?></a> |
                            <a href="#" class="submitdelete em-delete-row" data-id="<?php echo (int) $employee->id; ?>"><?php esc_html_e( 'Delete', 'employee-manager' ); ?></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr class="no-items">
                    <td colspan="5"><?php esc_html_e( 'No employee records found.', 'employee-manager' ); ?></td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>