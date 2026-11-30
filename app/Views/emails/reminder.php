<?= view('emails/layout', [
	'eyebrow'   => 'Morning reminder',
	'heading'   => 'Morning, ' . $user['username'] . '.',
	'preheader' => 'Anything from last night? Write it down before it fades.',
	'body'      => '<p style="margin:0;">Anything from last night? Even one image or feeling is worth writing down before it fades.</p>',
	'button'    => ['label' => 'Log a dream', 'url' => site_url('dream/add')],
	'note'      => 'You get this because morning reminders are on. <a href="' . site_url('user/edit') . '" style="color:#5d4f86;">Turn them off or change the time</a>.',
]) ?>
