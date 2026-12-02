<?php
require_once "../config/config.php";
requireRole("admin");
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int)($_POST["job_id"] ?? 0);
    $action = $_POST["action"] ?? "";
    if ($action === "delete") { db_exec("DELETE FROM jobs WHERE id = ?", "i", [$id]); flash("success", "Job deleted."); }
    elseif (in_array($action, ["active", "closed", "pending"], true)) { db_exec("UPDATE jobs SET status = ? WHERE id = ?", "si", [$action, $id]); flash("success", "Job status set to $action."); }
    redirect("jobs.php");
}
$status = $_GET["status"] ?? "";
$sql = "SELECT j.*, c.name company_name, (SELECT COUNT(*) FROM applications a WHERE a.job_id = j.id) apps FROM jobs j JOIN companies c ON c.id = j.company_id";
$jobs = in_array($status, ["active", "closed", "pending"], true) ? db_all($sql . " WHERE j.status = ? ORDER BY j.created_at DESC", "s", [$status]) : db_all($sql . " ORDER BY j.created_at DESC");
$pageTitle = "Manage Jobs";
include "../includes/header.php";
include "../includes/flash.php";
?>
<section class="page-title"><div><p class="eyebrow">ADMIN · JOBS</p><h1>Moderate job posts</h1><p class="muted">Activate, close or remove any job on the platform.</p></div></section>
<div class="tabs"><a class="<?= $status === "" ? "on" : "" ?>" href="jobs.php">All</a><a class="<?= $status === "active" ? "on" : "" ?>" href="?status=active">Active</a><a class="<?= $status === "closed" ? "on" : "" ?>" href="?status=closed">Closed</a><a class="<?= $status === "pending" ? "on" : "" ?>" href="?status=pending">Pending</a></div>
<div class="card table-card">
<table class="table">
<tr><th>Job</th><th>Company</th><th>Salary</th><th>Posted</th><th>Applications</th><th>Status</th><th>Actions</th></tr>
<?php foreach ($jobs as $j): ?>
<tr><td><a href="<?= BASE_URL ?>/jobs/view.php?id=<?= $j["id"] ?>"><strong><?= clean($j["title"]) ?></strong></a><br><small class="muted"><?= clean($j["location"]) ?></small></td><td><?= clean($j["company_name"]) ?></td>
<td>₹<?= money($j["min_salary"]) ?>–<?= money($j["max_salary"]) ?> LPA</td><td><?= date("d M Y", strtotime($j["created_at"])) ?></td><td><?= $j["apps"] ?></td>
<td><span class="chip <?= statusClass($j["status"]) ?>"><?= $j["status"] ?></span></td>
<td class="actions"><form method="post"><?= csrf_field() ?><input type="hidden" name="job_id" value="<?= $j["id"] ?>">
<?php if ($j["status"] !== "active"): ?><button class="link-btn" name="action" value="active">Activate</button><?php else: ?><button class="link-btn" name="action" value="closed">Close</button><?php endif; ?>
<button class="link-btn danger-text" name="action" value="delete" data-confirm="Delete this job?">Delete</button></form></td></tr>
<?php endforeach; ?>
</table>
</div>
<?php include "../includes/footer.php"; ?>
