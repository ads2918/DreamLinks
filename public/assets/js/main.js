 /* tags field */
if($('input[name=tags]').length){
	var input = document.querySelector('input[name=tags]');
	window.dlTagify = new Tagify(input,{
			pattern: /^[\p{L}\p{N} _'-]{1,25}$/u,
			maxTags: 15, // Limits the number of tags to 10
	});
}

if($('#dataTable').length){
	let table = new DataTable('#dataTable');
}
 
$(document).ready(function() {
    $('.accept-link').on('click', function() {
		$link_id = $(this).attr('link_id');
		$link = $(this);
        $.ajax({
            url: "/user/accept-link/"+ $link_id , // Your CI4 route
            method: "POST",
            data: {},      
            success: function(response) {
               if($.isNumeric(response)){
				   $link.parent().parent().hide('slow');
				   if(response == 0){
						$('#dropdownMenuButton2').hide('slow');
				   }else{
						$('.pending-link-count').html(response);  
				   }
			   }
            },
            error: function(xhr, status, error) {
                console.error("Error:", error);
            }
        });
    });
	
	$('.block-link').on('click', function() {
		// ask first; on yes, run this same handler again with the answer remembered
		var btn = this;
		if (!btn.dlConfirmed) {
			dlConfirm(dlBlockQuestion).then(function (yes) { if (yes) { btn.dlConfirmed = true; $(btn).trigger('click'); } });
			return;
		}
		btn.dlConfirmed = false;
		$link_id = $(this).attr('link_id');
		$link = $(this);
        $.ajax({
            url: "/user/block-link/"+ $link_id,
            method: "POST",
            data: {},
            success: function(response) {
               if($.isNumeric(response)){
				   response = response - 1;
				   $link.parent().parent().hide('slow');
				   if(response <= 0){
						$('#dropdownMenuButton2').hide('slow');
				   }else{
					   	
						$('.pending-link-count').html(response);  
				   }
			   }
            },
            error: function(xhr, status, error) {
                console.error("Error:", error);
            }
        });
    });
	
	$('.decline-link').on('click', function() {
		$link_id = $(this).attr('link_id');
		$link = $(this);
        $.ajax({
            url: "/user/decline-link/"+ $link_id,  
            method: "POST",
            data: {},      
            success: function(response) {
               if($.isNumeric(response)){
				   $link.parent().parent().hide('slow');
				   if(response == 0){
						$('#dropdownMenuButton2').hide('slow');
				   }else{
						$('.pending-link-count').html(response);  
				   }
			   }
            },
            error: function(xhr, status, error) {
                console.error("Error:", error);
            }
        });
    });
});
 

 
