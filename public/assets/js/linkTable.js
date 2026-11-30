$(document).ready(function() {
	new DataTable('#linkTable', {
		searching: false,
		paging: false,
		responsive: true,
	});
});

$(".unlink").click(function() {
	var href = $(this).attr('href');
	dlConfirm({
		title: 'Unlink from this dreamer?',
		text: 'You will both stop seeing each other\'s friends-only dreams. You can ask to link again later.',
		ok: 'Unlink',
		tone: 'danger',
	}).then(function (yes) {
		if (yes) $.post(href).always(function(){ window.location.reload(); });
	});
});
