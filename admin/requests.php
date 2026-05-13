<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/init.php';

$pdo = db();
$allowedStatus = ['Pending', 'Reviewing', 'In Progress', 'Completed', 'Rejected'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = sanitize_string($_POST['action'] ?? '', 24);
    $id = (int) ($_POST['id'] ?? 0);

    if ($action === 'delete' && $id > 0) {
        $del = $pdo->prepare('DELETE FROM project_requests WHERE id = ?');
        $del->execute([$id]);
        set_flash('success', 'Request deleted.');
        header('Location: ' . site_url('admin/requests.php'));
        exit;
    }

    if ($action === 'status' && $id > 0) {
        $status = sanitize_string($_POST['status'] ?? '', 32);
        if (in_array($status, $allowedStatus, true)) {
            $upd = $pdo->prepare('UPDATE project_requests SET status = ? WHERE id = ?');
            $upd->execute([$status, $id]);
            set_flash('success', 'Status updated.');
        } else {
            set_flash('error', 'Invalid status.');
        }
        header('Location: ' . site_url('admin/requests.php'));
        exit;
    }
}

$q = sanitize_string($_GET['q'] ?? '', 120);
$sql = 'SELECT pr.*, u.email AS account_email, u.full_name AS account_name
        FROM project_requests pr
        INNER JOIN users u ON u.id = pr.user_id';
$params = [];
if ($q !== '') {
    $sql .= ' WHERE (
        pr.website_name LIKE ? OR pr.company_name LIKE ? OR pr.full_name LIKE ? OR pr.email LIKE ? OR pr.phone LIKE ?
        OR pr.description LIKE ? OR u.email LIKE ? OR u.full_name LIKE ?
    )';
    $like = '%' . $q . '%';
    $params = [$like, $like, $like, $like, $like, $like, $like, $like];
}
$sql .= ' ORDER BY pr.created_at DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

$pageTitle = 'Project requests — Admin';
$navActive = 'req';
require_once __DIR__ . '/inc/layout_start.php';
?>

<div class="admin-top">
  <div>
    <h1 style="margin:0;font-family:var(--display);font-size:1.45rem;">Project requests</h1>
    <p class="muted" style="margin:0;">Search, update status, delete, or email clients.</p>
  </div>
</div>

<form class="glass-card" method="get" action="" style="padding:1rem;margin-bottom:1rem;display:flex;gap:.75rem;flex-wrap:wrap;align-items:center;">
  <input class="input" type="search" name="q" placeholder="Search name, email, phone, company, site, description…" value="<?= htmlspecialchars($q, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>" style="flex:1;min-width:220px;">
  <button class="btn btn--primary btn--sm" type="submit">Search</button>
  <?php if ($q !== ''): ?>
    <a class="btn btn--ghost btn--sm" href="<?= htmlspecialchars(asset('admin/requests.php'), ENT_QUOTES, 'UTF-8') ?>">Clear</a>
  <?php endif; ?>
</form>

<div class="table-wrap">
  <table class="data-table">
    <thead>
      <tr>
        <th>ID</th>
        <th>Client</th>
        <th>Contact</th>
        <th>Company / Site</th>
        <th>Details</th>
        <th>Budget / Due</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!$rows): ?>
        <tr><td colspan="8" class="muted">No requests found.</td></tr>
      <?php endif; ?>
      <?php foreach ($rows as $r): ?>
        <?php
        $desc = $r['description'];
        $short = mb_strlen($desc) > 100 ? mb_substr($desc, 0, 100) . '…' : $desc;
        $mailto = 'mailto:' . rawurlencode($r['email']) . '?subject=' . rawurlencode('NovaWeb — Request #' . $r['id'] . ' (' . $r['website_name'] . ')');
        ?>
        <tr>
          <td>#<?= (int) $r['id'] ?></td>
          <td>
            <strong><?= htmlspecialchars($r['full_name'], ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></strong><br>
            <span class="muted" style="font-size:.8rem;">Acct: <?= htmlspecialchars($r['account_name'], ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></span>
          </td>
          <td>
            <a href="<?= htmlspecialchars($mailto, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>"><?= htmlspecialchars($r['email'], ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></a><br>
            <span class="muted"><?= htmlspecialchars($r['phone'], ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></span>
          </td>
          <td>
            <strong><?= htmlspecialchars($r['website_name'], ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></strong><br>
            <span class="muted"><?= htmlspecialchars($r['company_name'], ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></span><br>
            <span class="muted" style="font-size:.8rem;"><?= htmlspecialchars($r['website_type'], ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></span>
          </td>
          <td style="max-width:260px;">
            <span title="<?= htmlspecialchars($desc, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>"><?= htmlspecialchars($short, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></span>
            <?php if ($r['color_theme'] !== ''): ?>
              <div class="muted" style="font-size:.78rem;margin-top:.35rem;">Theme: <?= htmlspecialchars($r['color_theme'], ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></div>
            <?php endif; ?>
          </td>
          <td>
            <?= htmlspecialchars($r['budget_range'], ENT_QUOTES | ENT_HTML5, 'UTF-8') ?><br>
            <span class="muted" style="font-size:.8rem;"><?= htmlspecialchars((string) $r['deadline'], ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></span>
          </td>
          <td>
            <form method="post" action="" class="stack" style="gap:.35rem;">
              <input type="hidden" name="action" value="status">
              <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
              <select class="select" name="status" style="font-size:.85rem;padding:.45rem;">
                <?php foreach ($allowedStatus as $st): ?>
                  <option value="<?= htmlspecialchars($st, ENT_QUOTES, 'UTF-8') ?>" <?= $r['status'] === $st ? 'selected' : '' ?>><?= htmlspecialchars($st, ENT_QUOTES, 'UTF-8') ?></option>
                <?php endforeach; ?>
              </select>
              <button class="btn btn--sm btn--primary" type="submit">Save</button>
            </form>
          </td>
          <td>
            <a class="btn btn--sm btn--ghost" href="<?= htmlspecialchars($mailto, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>">Email</a>
            <form method="post" action="" onsubmit="return confirm('Delete this request permanently?');" style="margin-top:.35rem;">
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
              <button class="btn btn--sm btn--danger" type="submit">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php require_once __DIR__ . '/inc/layout_end.php'; ?>
