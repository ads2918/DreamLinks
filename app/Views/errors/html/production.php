<?php
// Shown in production when something breaks. Kept free of the app's services on purpose.
$code    = '500';
$heading = 'Something slipped.';
$text    = 'We hit a snag on our end. It isn\'t anything you did. Give it a moment and try again.';
include __DIR__ . '/_dreamlinks_page.php';
