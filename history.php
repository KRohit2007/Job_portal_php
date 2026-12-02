<?php
require_once "../config/config.php";
requireRole("seeker");
$userId = (int)$_SESSION["user_id"];
$rows = db_all("SELECT s.*, p.title, p.difficulty FROM coding_submissions s JOIN coding_problems p ON p.id = s.problem_id
    WHERE s.user_id = ? ORDER BY s.submitted_at DESC", "i", [$userId]);
$total = count($rows);
$accepted = count(array_filter($rows, fn($r) => $r["status"] === "Accepted"));
$solved = count(array_unique(array_column(array_filter($rows, fn($r) => $r["status"] === "Accepted"), "problem_id")));
$langs = array_count_values(array_column($rows, "language"));
arsort($langs);
$pageTitle = "My Submissions";
include "../includes/header.php";
?>
<section class="page-title">
    <div><p class="eyebrow">CODING ACTIVITY</p><h1>My Submissions</h1><p class="muted">Your complete coding history stored in the coding_submissions table.</p></div>
    <a class="btn" href="index.php">Solve more problems</a>
</section>
<div class="stat-grid">
    <div class="card stat"><strong><?= $total ?></strong><span>Total submissions</span></div>
    <div class="card stat"><strong><?= $solved ?></strong><span>Problems solved</span></div>
    <div class="card stat"><strong><?= $total ? round($accepted / $total * 100) : 0 ?>%</strong><span>Acceptance rate</span></div>
    <div class="card stat"><strong><?= $langs ? clean(array_key_first($langs)) : "—" ?></strong><span>Favourite language</span></div>
</div>
<div class="card table-card section">
<?php if (!$rows): ?><p class="muted">No submissions yet.</p><?php else: ?>
<table class="table">
<tr><th>Problem</th><th>Difficulty</th><th>Language</th><th>Submitted</th><th>Result</th><th>Code</th></tr>
<?php foreach ($rows as $r): ?>
<tr><td><a href="solve.php?id=<?= $r["problem_id"] ?>"><strong><?= clean($r["title"]) ?></strong></a></td><td><?= clean($r["difficulty"]) ?></td><td><?= clean($r["language"]) ?></td>
<td><?= date("d M Y, h:i A", strtotime($r["submitted_at"])) ?></td><td><span class="chip <?= statusClass($r["status"]) ?>"><?= clean($r["status"]) ?></span></td>
<td><details><summary>View</summary><pre><?= htmlspecialchars($r["code"]) ?></pre></details></td></tr>
<?php endforeach; ?>
</table>
<?php endif; ?>
</div>
<?php include "../includes/footer.php"; ?>
