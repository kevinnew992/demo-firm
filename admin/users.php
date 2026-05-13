<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/init.php';

$stmt = db()->query('SELECT id, full_name, email, phone, created_at FROM users ORDER BY created_at DESC');
$users = $stmt->fetchAll();

$pageTitle = 'Clients — Admin';
$navActive = 'users';
require_once __DIR__ . '/inc/layout_start.php';
?>

<div class="admin-top">
  <div>
    <h1 style="margin:0;font-family:var(--display);font-size:1.45rem;">Registered clients</h1>
    <p class="muted" style="margin:0;">Account emails and phones from registration.</p>
  </div>
</div>

<div class="table-wrap">
  <table class="data-table">
    <thead>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Joined</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!$users): ?>
        <tr><td colspan="5" class="muted">No users yet.</td></tr>
      <?php else: ?>
        <?php foreach ($users as $u): ?>
          <tr>
            <td>#<?= (int) $u['id'] ?></td>
            <td><?= htmlspecialchars($u['full_name'], ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></td>
            <td><a href="mailto:<?= htmlspecialchars($u['email'], ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>"><?= htmlspecialchars($u['email'], ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></a></td>
            <td><?= htmlspecialchars($u['phone'], ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></td>
            <td class="muted" style="font-size:.85rem;"><?= htmlspecialchars($u['created_at'], ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php require_once __DIR__ . '/inc/layout_end.php'; ?>
