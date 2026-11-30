<?php
// Bad requests, e.g. a form sent with something the site can't read.
$code    = '400';
$heading = 'That didn\'t come through right.';
$text    = 'The page got a request it couldn\'t understand. Go back, refresh the page and try again.';
$detail  = $message ?? null;
include __DIR__ . '/_dreamlinks_page.php';
