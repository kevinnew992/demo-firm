<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_user_login();

$user = current_user();
$pdo = db();
$stmt = $pdo->prepare('SELECT * FROM project_requests WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$user['id']]);
$requests = $stmt->fetchAll();

$pageTitle = 'Dashboard — NovaWeb Studios';
$navActive = 'dashboard';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero container reveal">
  <p class="section__eyebrow">Client dashboard</p>
  <h1>Welcome back, <?= e($user['full_name']) ?></h1>
  <p class="section__lead">Track your website requests, edit pending briefs, or launch a new project.</p>
  <div class="inline-actions" style="margin-top:1rem;">
    <a class="btn btn--primary" href="<?= e(asset('request-project.php')) ?>">Create new request</a>
    <a class="btn btn--ghost" href="<?= e(asset('logout.php')) ?>">Logout</a>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section__head reveal">
      <h2 class="section__title">Your requests</h2>
      <p class="section__lead">Statuses update as our team moves through discovery, build, and launch.</p>
    </div>

    <?php if (!$requests): ?>
      <div class="glass-card reveal">
        <p class="card__text">No requests yet. When you are ready, start your first project brief.</p>
        <a class="btn btn--primary" style="margin-top:1rem;" href="<?= e(asset('request-project.php')) ?>">Start project</a>
      </div>
    <?php else: ?>
      <div class="table-wrap reveal">
        <table class="data-table">
          <thead>
            <tr>
              <th>Website</th>
              <th>Type</th>
              <th>Status</th>
              <th>Updated</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($requests as $r): ?>
              <tr>
                <td><strong><?= e($r['website_name']) ?></strong><br><span class="muted" style="font-size:.85rem;"><?= e($r['company_name']) ?></span></td>
                <td><?= e($r['website_type']) ?></td>
                <td><span class="status-pill" data-status="<?= e($r['status']) ?>"><?= e($r['status']) ?></span></td>
                <td class="muted" style="font-size:.85rem;"><?= e($r['updated_at']) ?></td>
                <td>
                  <?php if ($r['status'] === 'Pending'): ?>
                    <a class="btn btn--sm btn--ghost" href="<?= e(asset('edit-request.php?id=' . (int) $r['id'])) ?>">Edit</a>
                  <?php else: ?>
                    <span class="muted" style="font-size:.85rem;">Locked</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
