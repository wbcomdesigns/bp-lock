jQuery(document).ready(function($){
	$(document).on('change', '#lockbp-display-items', function(){
		var display_val = $(this).val();
		if( display_val == '' ) {
			$('.lockbp-display-panel').hide()
		} else {
			$('.lockbp-display-panel').show()
		}
	});
});

