/**
 * BP Lock Admin AJAX Handler
 * Handles tab-specific saves with better UX
 */

(function($) {
    'use strict';

    const { __ } = wp.i18n;

    $(document).ready(function() {

        // Protection Rules UI update function
        function updateProtectionRulesUI() {
            var selectedOption = $('.lr-form:checked').data('id');
            
            if (selectedOption == 'custom_form') {
                $('.custom_form').show();
                $('#wp-bplock-locked-content-wrap-view').hide();
                $('#logout_redirect_page').hide();
            } else if (selectedOption == 'page_redirect') {
                $('#logout_redirect_page').show();
                $('.custom_form').hide();
                $('#wp-bplock-locked-content-wrap-view').hide();
            } else {
                $('#wp-bplock-locked-content-wrap-view').show();
                $('.custom_form').hide();
                $('#logout_redirect_page').hide();
            }
        }

        // Override form submission for each tab
        $('.wbcom-tab-content form').on('submit', function(e) {
            e.preventDefault();

            var $form = $(this);
            var $submitBtn = $form.find('input[type="submit"]');
            var originalBtnText = $submitBtn.val();
            var currentTab = new URLSearchParams(window.location.search).get('tab') || 'welcome';

            // Show saving state
            $submitBtn.val(__('Saving...', 'bp-lock')).prop('disabled', true);

            // Add spinner
            if (!$submitBtn.next('.spinner').length) {
                $submitBtn.after('<span class="spinner is-active" style="float: none; margin: 0 0 0 5px;"></span>');
            }

            // Collect form data
            var formData = new FormData(this);
            formData.append('action', 'bplock_save_tab_settings');
            formData.append('tab', currentTab);
            formData.append('nonce', bplock_admin_js_object.save_nonce || bplock_admin_js_object.nonce);

            // Send AJAX request
            $.ajax({
                url: bplock_admin_js_object.ajaxurl,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        // Show success message
                        showNotification(__('Settings saved successfully!', 'bp-lock'), 'success');

                        // Update button
                        $submitBtn.val(__('Saved!', 'bp-lock')).removeClass('button-primary').addClass('button-success');

                        // Update Protection Rules UI if on protection-rules tab
                        if (currentTab === 'protection-rules') {
                            updateProtectionRulesUI();
                        }

                        setTimeout(function() {
                            $submitBtn.val(originalBtnText).removeClass('button-success').addClass('button-primary').prop('disabled', false);
                        }, 2000);
                    } else {
                        showNotification(response.data || __('Error saving settings. Please try again.', 'bp-lock'), 'error');
                        $submitBtn.val(originalBtnText).prop('disabled', false);
                    }

                    // Remove spinner
                    $submitBtn.next('.spinner').remove();
                },
                error: function() {
                    showNotification(__('Connection error. Please check your network and try again.', 'bp-lock'), 'error');
                    $submitBtn.val(originalBtnText).prop('disabled', false);
                    $submitBtn.next('.spinner').remove();
                }
            });
        });

        // Show notification function
        function showNotification(message, type) {
            // Remove any existing notifications
            $('.bplock-notice').remove();

            var noticeClass = type === 'success' ? 'notice-success' : 'notice-error';
            var icon = type === 'success' ? 'dashicons-yes' : 'dashicons-warning';

            var $notice = $('<div class="notice bplock-notice ' + noticeClass + ' is-dismissible" style="margin: 15px 0;">' +
                '<p><span class="dashicons ' + icon + '" style="color: ' + (type === 'success' ? '#00a32a' : '#d63638') + '; margin-right: 5px;"></span>' +
                '<strong>' + message + '</strong></p>' +
                '<button type="button" class="notice-dismiss"><span class="screen-reader-text">' + __('Dismiss this notice.', 'bp-lock') + '</span></button>' +
                '</div>');

            $('.wbcom-admin-title-section').after($notice);

            // Auto dismiss after 5 seconds
            setTimeout(function() {
                $notice.fadeOut(function() {
                    $(this).remove();
                });
            }, 5000);

            // Handle manual dismiss
            $notice.find('.notice-dismiss').on('click', function() {
                $notice.fadeOut(function() {
                    $(this).remove();
                });
            });

            // Scroll to notice
            $('html, body').animate({
                scrollTop: $notice.offset().top - 50
            }, 300);
        }

        // Add visual feedback for unsaved changes
        var formChanged = false;

        $('.wbcom-tab-content form :input').on('change input', function() {
            if (!formChanged) {
                formChanged = true;
                var $submitBtn = $(this).closest('form').find('input[type="submit"]');
                $submitBtn.addClass('button-primary-emphasis');

                // Add unsaved indicator
                if (!$('.unsaved-indicator').length) {
                    $('.wbcom-admin-title-section h3').append('<span class="unsaved-indicator" style="color: #d63638; font-size: 14px; margin-left: 10px; font-weight: normal;">' + __('• Unsaved changes', 'bp-lock') + '</span>');
                }
            }
        });

        // Clear unsaved indicator on save
        $('.wbcom-tab-content form').on('submit', function() {
            formChanged = false;
            $('.unsaved-indicator').fadeOut(function() {
                $(this).remove();
            });
            $(this).find('input[type="submit"]').removeClass('button-primary-emphasis');
        });

        // Warn before leaving with unsaved changes
        $(window).on('beforeunload', function(e) {
            if (formChanged) {
                var message = __('You have unsaved changes. Are you sure you want to leave?', 'bp-lock');
                e.returnValue = message;
                return message;
            }
        });

        // Clear warning when switching tabs intentionally
        $('.nav-tab').on('click', function() {
            if (formChanged) {
                if (!confirm(__('You have unsaved changes. Do you want to leave without saving?', 'bp-lock'))) {
                    return false;
                }
                formChanged = false;
            }
        });

        // Initialize Protection Rules UI on page load
        if ($('.lr-form').length > 0) {
            updateProtectionRulesUI();
            
            // Add click handlers for Protection Rules radio buttons
            $('.lr-form').on('click', function() {
                updateProtectionRulesUI();
            });
        }
    });

})(jQuery);