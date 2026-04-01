/**
 * Employee Manager Admin Scripts
 */
(function($) {
    'use strict';

    const EM_Admin = {
        /**
         * Initialize Actions
         */
        init: function() {
            this.handleFormSubmission();
            this.handleRowDeletion();
        },

        /**
         * Create or Update Employee
         */
        handleFormSubmission: function() {
            const $form = $('#em-employee-form');
            if ( ! $form.length ) return;

            $form.on('submit', function(e) {
                e.preventDefault();

                const id       = $('#employee_id').val();
                const isUpdate = ( id > 0 );
                const $btn     = $('#submit_employee');
                const $spinner = $('.spinner');
                const $notice  = $('#em-ajax-notice');

                const method = isUpdate ? 'PUT' : 'POST';
                const url    = isUpdate ? `${weDevsEmployeeManager.root}/employees/${id}` : `${weDevsEmployeeManager.root}/employees`;

                const data = {
                    full_name:  $('#full_name').val(),
                    email:      $('#email').val(),
                    department: $('#department').val(),
                    job_title:  $('#job_title').val()
                };

                $btn.prop('disabled', true);
                $spinner.addClass('is-active');
                $notice.fadeOut();

                $.ajax({
                    url: url,
                    method: method,
                    beforeSend: function(xhr) {
                        xhr.setRequestHeader('X-WP-Nonce', weDevsEmployeeManager.nonce);
                    },
                    data: JSON.stringify(data),
                    contentType: 'application/json',
                    success: function(res) {
                        $spinner.removeClass('is-active');
                        $btn.prop('disabled', false);

                        $notice.attr('class', 'notice notice-success is-dismissible')
                               .html(`<p>${res.message}</p>`)
                               .fadeIn();

                        if ( ! isUpdate ) $form[0].reset();
                    },
                    error: function(err) {
                        $spinner.removeClass('is-active');
                        $btn.prop('disabled', false);
                        const msg = err.responseJSON ? err.responseJSON.message : weDevsEmployeeManager.error;
                        $notice.attr('class', 'notice notice-error is-dismissible').html(`<p>${msg}</p>`).fadeIn();
                    }
                });
            });
        },

        /**
         * Remove Employee Row via API
         */
        handleRowDeletion: function() {
            $('.employees').on('click', '.em-delete-row', function(e) {
                e.preventDefault();
                
                const $el  = $(this);
                const id   = $el.data('id');
                const $row = $el.closest('tr');

                if ( ! confirm(weDevsEmployeeManager.confirm) ) return;

                $.ajax({
                    url: `${weDevsEmployeeManager.root}/employees/${id}`,
                    method: 'DELETE',
                    beforeSend: function(xhr) {
                        xhr.setRequestHeader('X-WP-Nonce', weDevsEmployeeManager.nonce);
                        $row.css('opacity', '0.5');
                    },
                    success: function() {
                        $row.fadeOut(400, function() { $(this).remove(); });
                    }
                });
            });
        }
    };

    $(document).ready(() => EM_Admin.init());

})(jQuery);