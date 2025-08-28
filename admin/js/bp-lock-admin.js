if (typeof wp !== 'undefined' && wp.i18n) {
	const { __ } = wp.i18n;
}

jQuery(document).ready(function($) {
	'use strict';
	/**
	 * Support Tab JS
	 */
	var acc = document.getElementsByClassName("wbcom-faq-accordion");
	var i;
	for (i = 0; i < acc.length; i++) {
		acc[i].onclick = function() {
			this.classList.toggle("active");
			var panel = this.nextElementSibling;
			if (panel.style.maxHeight) {
				panel.style.maxHeight = null;
			} else {
				panel.style.maxHeight = panel.scrollHeight + "px";
			}
		}
	}
	$(document).on('click', '.wbcom-faq-accordion', function() {
		return false;
	});

	// Selectize code removed - using checkboxes and textarea now

	$('.lr-form').click(function() {
		var option = $(this).data('id');

		if (option == 'custom_form') {
			$('.custom_form').show();
			$('#wp-bplock-locked-content-wrap, #wp-bplock-locked-content-wrap-view').closest("div").show();
			$('#logout_redirect_page').hide();
		} else if (option == 'page_redirect') {
			$('#logout_redirect_page').show();
			$('.custom_form').hide();
			$('#wp-bplock-locked-content-wrap, #wp-bplock-locked-content-wrap-view').closest("div").hide();
		} else {
			$('#wp-bplock-locked-content-wrap, #wp-bplock-locked-content-wrap-view').closest("div").show();
			$('.custom_form').hide();
			$('#logout_redirect_page').hide();
		}
	});

	// Select all functionality removed - no longer needed
});
