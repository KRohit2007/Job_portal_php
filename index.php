<?php
require_once "../config/config.php";
requireRole("admin");
$s = db_one("SELECT
    (SELECT COUNT(*) FROM users WHERE role='seeker') seekers,
    (SELECT COUNT(*) FROM users WHERE role='employer') employers,
    (SELECT COUNT(*) FROM companies) companies,
    (SELECT COUNT(*) FROM jobs WHERE status='active') active_jobs,
    (SELECT COUNT(*) FROM applications) applications,
    (SELECT COUNT(*) FROM event_participants) participations,
    (SELECT COUNT(*) FROM coding_submissions) submissions,
    (SELECT COUNT(*) FROM reviews) reviews");
$byStatus = db_all("SELECT status, COUNT(*) c FROM applications GROUP BY status ORDER BY c DESC");
$maxStatus = max(array_merge([1], array_column($byStatus, "c")));
$topJobs = db_all("SELECT j.title, c.name company_name, COUNT(a.id) apps FROM jobs j JOIN companies c ON c.id = j.company_id
    LEFT JOIN applications a ON a.job_id = j.id GROUP BY j.id ORDER BY apps DESC LIMIT 5");
$newUsers = db_all("SELECT name, email, role, created_at FROM users ORDER BY created_at DESC, id DESC LIMIT 5");

$pageTitle = "Admin Overview";
include "../includes/header.php";
include "../includes/flash.php";
?>
<section class="page-title"><div><p class="eyebrow">ADMIN PANEL</p><h1>Platform overview</h1><p class="muted">Live totals calculated with SQL COUNT queries across all JobCode tables.</p></div></section>
<div class="stat-grid">
    <div class="card stat"><strong><?= $s["seekers"] ?></strong><span>Job seekers</span></div>
    <div class="card stat"><strong><?= $s["employers"] ?></strong><span>Employers</span></div>
    <div class="card stat"><strong><?= $s["active_jobs"] ?></strong><span>Active jobs</span></div>
    <div class="card stat"><strong><?= $s["applications"] ?></strong><span>Applications</span></div>
    <div class="card stat"><strong><?= $s["companies"] ?></strong><span>Companies</span></div>
    <div class="card stat"><strong><?= $s["participations"] ?></strong><span>Event entries</span></div>
    <div class="card stat"><strong><?= $s["submissions"] ?></strong><span>Code submissions</span></div>
    <div class="card stat"><strong><?= $s["reviews"] ?></strong><span>Company reviews</span></div>
</div>
<div class="dashboard-grid">
    <div class="card">
        <h2>Applications by status</h2>
        <?php foreach ($byStatus as $b): ?>
            <div class="bar-row"><span><?= clean($b["status"]) ?></span><div class="bar"><div style="width:<?= round($b["c"] / $maxStatus * 100) ?>%"></div></div><b><?= $b["c"] ?></b></div>
        <?php endforeach; ?>
    </div>
    <div class="card">
        <h2>Most applied jobs</h2>
        <?php foreach ($topJobs as $j): ?><div class="list-row"><div><strong><?= clean($j["title"]) ?></strong><p class="muted"><?= clean($j["company_name"]) ?></p></div><span class="chip"><?= $j["apps"] ?> applications</span></div><?php endforeach; ?>
    </div>
</div>
<div class="card section">
    <div class="section-head"><h2>Newest users</h2><a href="users.php">Manage users</a></div>
    <?php foreach ($newUsers as $u): ?><div class="list-row"><div><strong><?= clean($u["name"]) ?></strong><p class="muted"><?= clean($u["email"]) ?></p></div><span class="chip"><?= clean($u["role"]) ?></span></div><?php endforeach; ?>
</div>
<?php include "../includes/footer.php"; ?>
