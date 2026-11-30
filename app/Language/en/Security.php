<?php

// The CSRF check fails most often because a page sat open until its session ran out.
return [
	'disallowedAction' => 'That page was open too long, so we couldn\'t accept the form. Refresh the page and try again.',
];
