(function($){

	$(document).on('click','#pac_check_btn', function(e){
		e.preventDefault();

		var $zip = $('#pac_zip_input').val().trim();
		if(!$zip){
			$('#pac_feedback').html('<span>' + (PAC_Vars && PAC_Vars.i18n ? PAC_Vars.i18n.enter_zip : 'Please enter a ZIP') + '</span>');
			return;
		}

		$('#pac_feedback').html('<em>Checking…</em>');

		$.ajax({
			url: PAC_Vars.ajax_url,
			type:'POST',
			dataType:'json',
			data:{
				action: 'pac_check_zip',
				zip: $zip,
				nonce: PAC_Vars.nonce
			},
			success: function(res){
				if(res && res.success){
					var data = res.data || {};
					var msg = '';
					
					if(data.status==='available'){
						msg = '<span style="color:#007cba;">Available</span>';
						if(data.message){ 
							msg += ' — ' + $('<div>').text(data.message).html(); 
						}
						$('#pac_feedback').html(msg);
						$('.single_add_to_cart_button').prop('disabled', false).removeClass('disabled');
					
					}else{
						msg = '<span style="color:#cc1818;">Unavailable</span>';
						if(data.message){ 
							msg += ' — ' + $('<div>').text(data.message).html(); 
						}
						$('#pac_feedback').html(msg);
						$('.single_add_to_cart_button').prop('disabled', true).addClass('disabled');
					}

				}else{
					$('#pac_feedback').html('<span>Unexpected response.</span>');
				}
			},
			error: function(xhr){
				var txt='Error';
				try{
					var js = JSON.parse(xhr.responseText);
					if(js && js.data && js.data.message){ 
						txt = js.data.message; 
					} 
				}catch(e){ }
				$('#pac_feedback').html('<span>'+ $('<div>').text(txt).html() +'</span>');
			}

		}); 
	});

})(jQuery);
