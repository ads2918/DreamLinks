<?php

// Plain-English versions of the core messages. {field} is the label a rule set gives
// (e.g. 'Username'), so every rule set should give one; forms add field-specific errors where it helps.
return [
	'required'              => '{field} can\'t be empty.',
	'min_length'            => '{field} needs at least {param} characters.',
	'max_length'            => '{field} can be {param} characters at most.',
	'valid_email'           => '{field} doesn\'t look like an email address. Check for typos, like a missing @.',
	'is_unique'             => '{field} is already taken.',
	'matches'               => '{field} doesn\'t match.',
	'in_list'               => 'Choose one of the options for {field}.',
	'valid_date'            => '{field} isn\'t a real date.',
	'integer'               => '{field} has to be a whole number.',
	'greater_than_equal_to' => '{field} has to be {param} or more.',
	'less_than_equal_to'    => '{field} has to be {param} or less.',
	'is_image'              => '{field} has to be an image.',
	'mime_in'               => '{field} has to be a JPG or PNG.',
	'max_size'              => '{field} is too big.',
	'uploaded'              => '{field} didn\'t upload. Try again.',
];
