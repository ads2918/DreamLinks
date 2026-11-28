$(document).ready(function() {
	new DataTable('#activeUsers', {
		responsive: true
	});
	new DataTable('#pendingUsers', {
		responsive: true
	});
	if ($('#disabledUsers').length) {
		new DataTable('#disabledUsers', {
			responsive: true
		});
	}
});
