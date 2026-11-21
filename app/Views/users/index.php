<div class="page-head">
    <div>
        <h1>Users</h1>
        <p class="muted"><?= count($users) ?> user<?= count($users) === 1 ? '' : 's' ?> found</p>
    </div>
    <a class="btn btn-primary" href="<?= e(url('user-form')) ?>">+ Add user</a>
</div>

<form method="get" action="<?= e(BASE_PATH . '/index.php') ?>" class="toolbar">
    <input type="hidden" name="route" value="users">
    <input type="search" name="q" value="<?= e($filters['q']) ?>" placeholder="Search username, email or phone">
    <select name="role" aria-label="Filter by role">
        <option value="">All roles</option>
        <option value="client" <?= $filters['role'] === 'client' ? 'selected' : '' ?>>Clients</option>
        <option value="admin" <?= $filters['role'] === 'admin' ? 'selected' : '' ?>>Admins</option>
    </select>
    <button type="submit" class="btn btn-outline btn-sm">Filter</button>
    <?php if ($filters['q'] !== '' || $filters['role'] !== ''): ?>
        <a class="btn btn-outline btn-sm" href="<?= e(url('users')) ?>">Clear</a>
    <?php endif; ?>
</form>

<section class="card">
    <?php if (!$users): ?>
        <p class="muted">No users found.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Username</th><th>Email</th><th>Phone</th><th>Role</th><th>Appointments</th><th>Joined</th><th>Actions</th></tr>
                </thead>
                <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?= e($u['username']) ?><?= (int)$u['user_id'] === $myId ? ' <small class="muted">(you)</small>' : '' ?></td>
                        <td><?= e($u['email']) ?></td>
                        <td><?= e($u['phone'] ?? '-') ?></td>
                        <td><span class="badge badge-<?= e($u['role']) ?>"><?= e(ucfirst($u['role'])) ?></span></td>
                        <td><?= e((string)$u['appointment_count']) ?></td>
                        <td><?= e(date('d M Y', strtotime($u['created_at']))) ?></td>
                        <td class="actions">
                            <a class="btn btn-outline btn-sm" href="<?= e(url('user-view', ['id' => $u['user_id']])) ?>">View</a>
                            <a class="btn btn-outline btn-sm" href="<?= e(url('user-form', ['id' => $u['user_id']])) ?>">Edit</a>
                            <?php if ((int)$u['user_id'] !== $myId): ?>
                                <form method="post" action="<?= e(url('user-delete')) ?>" class="inline-form"
                                      data-confirm="Delete user <?= e($u['username']) ?>? This cannot be undone.">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= e((string)$u['user_id']) ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
