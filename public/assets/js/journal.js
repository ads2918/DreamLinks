// Journal: filters apply as soon as a dropdown changes. Deleting asks first through data-confirm (dreamlinks.js).
(function () {
	var form = document.querySelector('form[data-autosubmit]');
	if (form) {
		form.classList.add('is-live'); // hides the Search button; Enter in the search box still submits
		form.querySelectorAll('select').forEach(function (select) {
			select.addEventListener('change', function () { form.submit(); });
		});
	}
})();
