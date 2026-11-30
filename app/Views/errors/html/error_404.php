<?php
// CodeIgniter's own 404, for the rare case the app's 404 page (Errors::show404) can't run.
$code    = '404';
$heading = 'Lost in the dream.';
$text    = 'This page doesn\'t exist, or it drifted off when you woke up. Check the address, or head back home.';
$detail  = $message ?? null;
include __DIR__ . '/_dreamlinks_page.php';
