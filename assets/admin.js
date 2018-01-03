jQuery(document).ready(function($){
	var ajaxurl = 	'/wp-admin/admin-ajax.php';
    
    if($('[name="wp404arsp_settings[fallback][type]"]').length > 0 && $('[name="wp404arsp_settings[fallback][url]"]').length > 0 && $('[name="wp404arsp_settings[fallback][home_url]"]').length > 0){
        $('[name="wp404arsp_settings[fallback][type]"]').change(function(){
            
            $('[name="wp404arsp_settings[fallback][url]"]').val($('[name="wp404arsp_settings[fallback][home_url]"]').val());
            $('[name="wp404arsp_settings[fallback][url]"]').prop('readOnly', true);
            $('[name="wp404arsp_settings[fallback][url]"]').removeClass('hidden');
            $('[name="wp404arsp_settings[fallback][url]"]').addClass('disabled');
            
            if($(this).val() == 'custom'){
                $('[name="wp404arsp_settings[fallback][url]"]').prop('readOnly', false);
                $('[name="wp404arsp_settings[fallback][url]"]').removeClass('disabled');
                
            }else if($(this).val() == 'disabled'){
                $('[name="wp404arsp_settings[fallback][url]"]').addClass('hidden');
                
            }
        });
    }
	
	if($('#wp404arsp_settings_redirection_preview').length > 0){
		$('#wp404arsp_settings_redirection_preview .button').click(function(){
            $button = $(this);
            $loading = $('#wp404arsp_settings_redirection_preview .loading');
            $button.prop('disabled', true);
            $loading.addClass('is-active');
			$request = $('#wp404arsp_settings_redirection_preview input[type=text]').val();
			if($request.length == 0)
				return;
			
			if($request.substring(0,1) != '/'){
				$request = '/' + $request;
				$('#wp404arsp_settings_redirection_preview input[type=text]').val($request)
			}
			
			data = {
					action: 	'wp404arsp_ajax_test',
					request: 	$request,
			};
			$.post(ajaxurl, data)
				.done(function(response){
                    $button.prop('disabled', false);
                    $loading.removeClass('is-active');
                    $('#wp404arsp_settings_redirection_preview .results').html(response);
                });
		});
	}
	
});