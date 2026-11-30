$(document).ready(function() {
	$('.profile-block-link').on('click', function() {
		$link_id = $(this).attr('link_id');
		$link = $(this);
		dlConfirm(dlBlockQuestion).then(function (result) {
			if(result){
				$.ajax({
					url: "/user/block-link/"+ $link_id,
					method: "POST",
					data: {},
					success: function(response) {
					   if($.isNumeric(response)){
						  window.location.reload();
					   }
					},
					error: function(xhr, status, error) {
						console.error("Error:", error);
					}
				});
			}
		});
    });
 
});

$(document).ready(function() {	
	$('.request-link').on('click', function() {
		$link_id = $(this).attr('link_id');
		$link = $(this);
        $.ajax({
            url: "/user/request-link/"+ $link_id, 
            method: "POST",
            data: {},      
            success: function(response) {
			   dlNotice({ title: 'Link request sent', text: 'They will see it the next time they visit. Once they accept, you can read each other\'s friends-only dreams.' });
            },
            error: function(xhr, status, error) {
                console.error("Error:", error);
            }
        });
    });
});
 
