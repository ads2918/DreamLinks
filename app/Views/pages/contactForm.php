<section class="dl-auth">
	<?= view('templates/auth-poster', [
		'heading' => 'Say hello.',
		'blurb'   => 'Questions, ideas, something not working, or a dream you can\'t stop thinking about. We read every message and reply by email.',
	]) ?>

	<form class="dl-auth-card dl-sticker dl-form" action="<?= site_url('contact/send'); ?>" method="post">
		<?= csrf_field() ?>
		<div>
			<div class="dl-eyebrow">Contact</div>
			<h2>Send us a note</h2>
		</div>

		<div class="dl-field">
			<label for="name">Your name</label>
			<input class="dl-input" type="text" name="name" id="name" value="<?= esc(set_value('name')) ?>" maxlength="100" autocomplete="name" required>
		</div>

		<div class="dl-field">
			<label for="email">Your email</label>
			<input class="dl-input" type="email" name="email" id="email" value="<?= esc(set_value('email')) ?>" autocomplete="email" required>
			<p class="dl-hint">We only use it to reply to you.</p>
		</div>

		<div class="dl-field">
			<label for="message">Message</label>
			<textarea class="dl-input" name="message" id="message" rows="6" maxlength="5000" required><?= esc(set_value('message')) ?></textarea>
		</div>

		<button class="dl-btn is-block" type="submit">Send message</button>
	</form>
</section>
