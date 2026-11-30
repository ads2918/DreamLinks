<section class="dl-auth">
	<?= view('templates/auth-poster', [
		'heading' => 'Lost in the dream.',
		'blurb'   => 'This page doesn\'t exist, or it drifted off when you woke up. Check the address, or head back and pick up where you left off.',
	]) ?>

	<div class="dl-auth-card dl-sticker dl-form">
		<div>
			<div class="dl-eyebrow">Error 404</div>
			<h2>Page not found</h2>
		</div>
		<p style="margin:0">The link may be old, or the dream it pointed to was deleted or made private.</p>
		<a class="dl-btn is-block" href="<?= site_url('/'); ?>">Back to DreamLinks</a>
		<?php if (session('user_id')): ?>
			<a class="dl-btn is-block is-plain" href="<?= site_url('user/' . (int) session('user_id') . '/dreams'); ?>">Open my journal</a>
		<?php endif; ?>
	</div>
</section>
