jQuery(document).ready(function($) {
	'use strict';
	/** 
	 * Support Tab JS
	 */
	var acc = document.getElementsByClassName("bplock-accordion");
	var i;
	for (i = 0; i < acc.length; i++) {
		acc[i].onclick = function() {
			this.classList.toggle("active");
			var panel = this.nextElementSibling;
			if (panel.style.maxHeight){
				panel.style.maxHeight = null;
			} else {
				panel.style.maxHeight = panel.scrollHeight + "px";
			} 
		}
	}
	$(document).on('click', '.bplock-accordion', function(){
		return false;
	});
	
	$('#bplock-cpt-list').selectize({
		placeholder		: "Select custom post types",
		plugins			: ['remove_button']
	});

	$('#bplock-pages-list').selectize({
		placeholder		: "Select pages",
		plugins			: ['remove_button']
	});

	$('#bplock-bp-components-list').selectize({
		placeholder		: "Select buddypress components",
		plugins			: ['remove_button']
	});

	$('.lr-form').click(function(){
		var option = $(this).data('id');
		if( option == 'custom_form' ){
			$('.custom_form').show();
		}else{
			$('.custom_form').hide();
		}
 	});
});