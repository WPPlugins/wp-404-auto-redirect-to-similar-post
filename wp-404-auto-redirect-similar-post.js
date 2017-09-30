jQuery(document).ready(function($){
	var ajaxurl = 	'/wp-admin/admin-ajax.php';
	
	if($('#wp404arsp_settings_test').length > 0){
		$('#wp404arsp_settings_test .button').click(function(){
			$request = $('#wp404arsp_settings_test input[type=text]').val();
			if($request.length == 0)
				return;
			
			if($request.substring(0,1) != '/'){
				$request = '/' + $request;
				$('#wp404arsp_settings_test input[type=text]').val($request)
			}
			
			data = {
					action: 	'wp404arsp_ajax_test',
					request: 	$request,
			};
			$.post(ajaxurl, data)
				.done(
					function(response){
						$('#wp404arsp_settings_test .results').html(response);
					}
				);
		});
	}
	
});