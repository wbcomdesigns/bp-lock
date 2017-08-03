jQuery(document).ready(function($){
	$(document).on('change', '#lockbp-display-items', function(){
		var display_val = $(this).val();
		if( display_val == '' ) {
			$('.lockbp-display-panel').hide()
		} else {
			$('.lockbp-display-panel').show()
		}
	});

	//Support tab accordian
	var acc = document.getElementsByClassName("lockbp-accordion");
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

	jQuery(document).on('click', '.lockbp-accordion', function(){
		return false;
	});
});

