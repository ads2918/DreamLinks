<?php
/**
 * Every DreamLinks email: the site's poster look, built from tables and inline styles because that is
 * all email apps reliably show. Shrikhand loads where the app allows web fonts; elsewhere it falls back
 * to Georgia. Box shadows are a bonus (Gmail drops them), so nothing depends on them.
 *
 * @var string      $heading
 * @var string      $body      HTML; the caller escapes anything a user wrote
 * @var string|null $eyebrow
 * @var string|null $preheader the preview line inbox lists show after the subject
 * @var array|null  $button    ['label' => ..., 'url' => ..., 'tone' => 'danger'?]
 * @var string|null $note      HTML small print under the card
 */
$ink = '#26134a'; $muted = '#5d4f86'; $paper = '#cfd6ff';
$display = "Shrikhand,'Cooper Black',Georgia,serif";
$sans = "'Instrument Sans',Helvetica,Arial,sans-serif";
$mono = "'DM Mono',Consolas,'Courier New',monospace";
$button_bg = ($button['tone'] ?? '') === 'danger' ? '#d6245f' : '#ff4f9a';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="color-scheme" content="light only">
<meta name="supported-color-schemes" content="light">
<title><?= esc($heading) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Shrikhand&family=Instrument+Sans:wght@400;600;700&family=DM+Mono:wght@500&display=swap" rel="stylesheet">
</head>
<body style="margin:0;padding:0;background:<?= $paper ?>;">
<?php if (! empty($preheader)): ?>
<div style="display:none;max-height:0;overflow:hidden;opacity:0;"><?= esc($preheader) ?></div>
<?php endif; ?>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:<?= $paper ?>;">
	<tr>
		<td align="center" style="padding:32px 14px;">
			<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width:540px;">
				<tr>
					<td style="padding:0 6px 16px;">
						<a href="<?= site_url('/') ?>" style="font-family:<?= $display ?>;font-size:30px;line-height:1;color:#ff4f9a;text-decoration:none;text-shadow:2px 2px 0 <?= $ink ?>;">DreamLinks</a>
					</td>
				</tr>
				<tr>
					<td style="background:#ffffff;border:3px solid <?= $ink ?>;border-radius:22px;box-shadow:6px 6px 0 <?= $ink ?>;padding:30px 28px;font-family:<?= $sans ?>;font-size:16px;line-height:1.6;color:<?= $ink ?>;">
						<?php if (! empty($eyebrow)): ?>
							<div style="font-family:<?= $mono ?>;font-size:11px;letter-spacing:2px;text-transform:uppercase;color:<?= $muted ?>;margin:0 0 8px;"><?= esc($eyebrow) ?></div>
						<?php endif; ?>
						<h1 style="margin:0 0 16px;font-family:<?= $display ?>;font-weight:400;font-size:30px;line-height:1.15;color:<?= $ink ?>;"><?= esc($heading) ?></h1>
						<div style="margin:0;"><?= $body ?></div>
						<?php if (! empty($button)): ?>
							<table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin:26px 0 4px;">
								<tr>
									<td style="background:<?= $button_bg ?>;border:3px solid <?= $ink ?>;border-radius:999px;box-shadow:4px 4px 0 <?= $ink ?>;">
										<a href="<?= esc($button['url'], 'attr') ?>" style="display:inline-block;padding:12px 28px;font-family:<?= $sans ?>;font-size:16px;font-weight:700;color:#ffffff;text-decoration:none;"><?= esc($button['label']) ?></a>
									</td>
								</tr>
							</table>
							<p style="margin:18px 0 0;font-size:13px;line-height:1.5;color:<?= $muted ?>;">Button not working? Paste this into your browser:<br><a href="<?= esc($button['url'], 'attr') ?>" style="color:#7a5cff;word-break:break-all;"><?= esc($button['url']) ?></a></p>
						<?php endif; ?>
					</td>
				</tr>
				<tr>
					<td style="padding:20px 8px 0;font-family:<?= $sans ?>;font-size:13px;line-height:1.5;color:<?= $muted ?>;">
						<?php if (! empty($note)): ?><p style="margin:0 0 10px;"><?= $note ?></p><?php endif; ?>
						<p style="margin:0;">Sweet dreams from <a href="<?= site_url('/') ?>" style="color:<?= $muted ?>;">DreamLinks</a>.</p>
					</td>
				</tr>
			</table>
		</td>
	</tr>
</table>
</body>
</html>
