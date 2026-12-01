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

		<div class="dl-field">
			<label for="human"><?= esc($question) ?></label>
			<input class="dl-input" type="text" name="human" id="human" inputmode="numeric" pattern="[0-9]*" maxlength="3" autocomplete="off" required>
			<p class="dl-hint">Keeps bots out. Answer with a number.</p>
		</div>

		<!-- People never see this; bots fill it in. -->
		<div style="position:absolute;left:-10000px;width:1px;height:1px;overflow:hidden;" aria-hidden="true">
			<label for="website">Leave this empty</label>
			<input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
		</div>

		<button class="dl-btn is-block" type="submit">Send message</button>
	</form>
</section>
