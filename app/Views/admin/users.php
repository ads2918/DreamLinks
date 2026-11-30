<?php
/** One user's Approve / Disable / Enable button; every one is a POST with a confirm prompt. */
$explain = [
	'approve' => 'They can log in straight away, without clicking the confirmation email.',
	'disable' => 'They won\'t be able to log in on the site or the app, and their profile and dreams are hidden. You can enable them again any time.',
	'enable'  => 'They can log in again, and their profile and dreams come back.',
];
$button = function (string $action, array $user, string $label, string $class) use ($explain) {
	return '<form class="d-inline" action="' . site_url('admin/' . $action . '-user/' . (int) $user['id']) . '" method="post"'
		. ' data-confirm="' . esc($label . ' ' . $user['username'] . '?', 'attr') . '"'
		. ' data-confirm-text="' . esc($explain[$action], 'attr') . '"'
		. ' data-confirm-ok="' . esc($label, 'attr') . '"'
		. ($action === 'disable' ? ' data-confirm-tone="danger"' : '') . '>'
		. csrf_field()
		. '<button type="submit" class="btn btn-sm ' . $class . '">' . esc($label) . '</button></form> ';
};
?>
<h3>Admin</h3><hr>
<h5>Pending Users</h5>
<p class="text-muted small">Signed up but haven't confirmed their email yet (or are left over from manual approval). Approving lets them log in without the email.</p>
<table class='table table-sm' id="pendingUsers">
		<thead>
			<tr>
				<th>Username</th>
				<th>Email</th>
				<th>Status</th>
				<th>Created</th>
				<th>&nbsp;</th>
			</tr>
		</thead>
		<tbody>
<?php if(!empty($pending_user_list)): ?>
	<?php foreach($pending_user_list as $user_record): ?>
		<tr>
			<td><?php echo esc($user_record['username']); ?></td>
			<td><?php echo esc($user_record['email']); ?></td>
			<td><?php echo esc($user_record['status']); ?></td>
			<td><?php echo date('m/d/Y',strtotime($user_record['created_datetime'])); ?></td>
			<td>
				<?= $button('approve', $user_record, 'Approve', 'btn-primary') ?>
				<?= $button('disable', $user_record, 'Disable', 'btn-outline-danger') ?>
			</td>
		</tr>
	<?php endforeach; ?>
<?php endif; ?>
	</tbody>
</table>
<hr>
<h5>Active Users</h5>
<?php if(!empty($active_user_list)): ?>
	<table class='table table-sm' id="activeUsers">
		<thead>
			<tr>
				<th>Username</th>
				<th>Email</th>
				<th>Created</th>
				<th>&nbsp;</th>
			</tr>
		</thead>
		<tbody>
	<?php foreach($active_user_list as $user_record): ?>
		<tr>
			<td><?php echo esc($user_record['username']); ?></td>
			<td><?php echo esc($user_record['email']); ?></td>
			<td><?php echo date('m/d/Y',strtotime($user_record['created_datetime'])); ?></td>
			<td><?= (int) $user_record['id'] === (int) session('user_id') ? '' : $button('disable', $user_record, 'Disable', 'btn-outline-danger') ?></td>
		</tr>
	<?php endforeach; ?>
		</tbody>
	</table>
<?php endif; ?>
<hr>
<h5>Disabled Users</h5>
<p class="text-muted small">Can't log in on the site or the app, and their profile and dreams are hidden. Enabling puts everything back.</p>
<?php if(!empty($disabled_user_list)): ?>
	<table class='table table-sm' id="disabledUsers">
		<thead>
			<tr>
				<th>Username</th>
				<th>Email</th>
				<th>Status</th>
				<th>Created</th>
				<th>&nbsp;</th>
			</tr>
		</thead>
		<tbody>
	<?php foreach($disabled_user_list as $user_record): ?>
		<tr>
			<td><?php echo esc($user_record['username']); ?></td>
			<td><?php echo esc($user_record['email']); ?></td>
			<td><?php echo esc($user_record['status']); ?></td>
			<td><?php echo date('m/d/Y',strtotime($user_record['created_datetime'])); ?></td>
			<td><?= $button('enable', $user_record, 'Enable', 'btn-outline-primary') ?></td>
		</tr>
	<?php endforeach; ?>
		</tbody>
	</table>
<?php endif; ?>
