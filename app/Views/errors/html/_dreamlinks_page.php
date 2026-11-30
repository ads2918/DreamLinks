<?php
/**
 * The DreamLinks look for error pages CodeIgniter shows on its own (crashes, bad requests, 404s that
 * happen before the app's 404 page can run). These pages can't count on the app working, so the
 * styles are inline and nothing here touches the database or session.
 *
 * @var string      $code     e.g. '404'
 * @var string      $heading
 * @var string      $text
 * @var string|null $detail   only shown outside production
 */
?>
<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="robots" content="noindex">
	<title><?= esc($heading) ?> · DreamLinks</title>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Shrikhand&family=Instrument+Sans:wght@400;600;700&family=DM+Mono:wght@500&display=swap" rel="stylesheet">
	<style>
		:root { --paper: #cfd6ff; --ink: #26134a; --muted: #5d4f86; --pink: #ff4f9a; --yellow: #ffd93d; color-scheme: light; }
		* { box-sizing: border-box; }
		body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px 16px; background: var(--paper); color: var(--ink); font: 400 16px/1.6 "Instrument Sans", system-ui, sans-serif; }
		.brand { position: fixed; top: 20px; left: 24px; font: 400 26px/1 "Shrikhand", "Cooper Black", Georgia, serif; color: var(--pink); text-shadow: 2px 2px 0 var(--ink); text-decoration: none; }
		.card { width: 100%; max-width: 460px; background: #fff; border: 2.5px solid var(--ink); border-radius: 22px; box-shadow: 8px 8px 0 var(--ink); padding: 32px 28px; display: grid; gap: 14px; }
		.code { font: 400 84px/1 "Shrikhand", "Cooper Black", Georgia, serif; color: var(--ink); text-shadow: 3px 3px 0 var(--pink), 6px 6px 0 var(--yellow); margin: 0 0 6px; }
		.eyebrow { font: 500 11px/1.3 "DM Mono", ui-monospace, monospace; letter-spacing: .16em; text-transform: uppercase; color: var(--muted); }
		h1 { font: 400 32px/1.1 "Shrikhand", "Cooper Black", Georgia, serif; margin: 0; }
		p { margin: 0; color: var(--muted); }
		.btn { display: inline-flex; justify-content: center; margin-top: 8px; border: 2.5px solid var(--ink); border-radius: 999px; padding: 11px 22px; font-weight: 700; background: var(--pink); color: #fff; text-decoration: none; box-shadow: 4px 4px 0 var(--ink); }
		.btn:hover { transform: translate(-1px, -1px); box-shadow: 5px 5px 0 var(--ink); }
		.btn:focus-visible { outline: 3px solid var(--pink); outline-offset: 3px; }
		.detail { font: 500 13px/1.5 "DM Mono", ui-monospace, monospace; background: #f1f3ff; border-radius: 10px; padding: 10px 12px; color: var(--ink); overflow-wrap: anywhere; }
	</style>
</head>
<body>
	<a class="brand" href="/">DreamLinks</a>
	<main class="card">
		<div class="code" aria-hidden="true"><?= esc($code) ?></div>
		<div class="eyebrow">Error <?= esc($code) ?></div>
		<h1><?= esc($heading) ?></h1>
		<p><?= esc($text) ?></p>
		<?php if (! empty($detail) && ENVIRONMENT !== 'production'): ?>
			<div class="detail"><?= nl2br(esc($detail)) ?></div>
		<?php endif; ?>
		<a class="btn" href="/">Back to DreamLinks</a>
	</main>
</body>
</html>
