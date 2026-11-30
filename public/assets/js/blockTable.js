$(document).ready(function() {
	new DataTable('.blockTable', {
		searching: false,
		paging: false,
		responsive: true,
	});
});

$(".unblock").click(function() {
	var href = $(this).attr('href');
	dlConfirm({
		title: 'Unblock this dreamer?',
		text: 'They will be able to find you, read your public dreams and ask to link with you again.',
		ok: 'Unblock',
	}).then(function (yes) {
		if (yes) $.post(href).always(function(){ window.location.reload(); });
	});
});
