<?php
require_once "../config/config.php";
requireRole("admin");
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (($_POST["action"] ?? "") === "delete") {
        db_exec("DELETE FROM coding_problems WHERE id = ?", "i", [(int)$_POST["problem_id"]]);
        flash("success", "Problem deleted.");
    } else {
        $title = trim($_POST["title"] ?? ""); $desc = trim($_POST["description"] ?? "");
        if ($title === "" || $desc === "") { flash("error", "Title and description are required."); }
        else {
            db_exec("INSERT INTO coding_problems (title, description, topic, difficulty, example, check_keywords) VALUES (?,?,?,?,?,?)", "ssssss",
                [$title, $desc, trim($_POST["topic"] ?? ""), $_POST["difficulty"] ?? "Easy", trim($_POST["example"] ?? ""), trim($_POST["check_keywords"] ?? "")]);
            flash("success", "Coding problem added.");
        }
    }
    redirect("problems.php");
}
$problems = db_all("SELECT p.*, (SELECT COUNT(*) FROM coding_submissions s WHERE s.problem_id = p.id) subs,
    (SELECT COUNT(*) FROM coding_submissions s WHERE s.problem_id = p.id AND s.status = 'Accepted') acc FROM coding_problems p ORDER BY p.id");
$pageTitle = "Manage Problems";
include "../includes/header.php";
include "../includes/flash.php";
?>
<section class="page-title"><div><p class="eyebrow">ADMIN · CODING</p><h1>Coding problems</h1><p class="muted">Add practice questions and see how often they are solved.</p></div></section>
<div class="job-detail-grid">
<div class="card table-card">
<table class="table">
<tr><th>#</th><th>Problem</th><th>Topic</th><th>Difficulty</th><th>Submissions</th><th>Accepted</th><th></th></tr>
<?php foreach ($problems as $p): ?>
<tr><td><?= $p["id"] ?></td><td><strong><?= clean($p["title"]) ?></strong></td><td><?= clean($p["topic"]) ?></td><td><?= clean($p["difficulty"]) ?></td><td><?= $p["subs"] ?></td><td><?= $p["acc"] ?></td>
<td><form method="post"><?= csrf_field() ?><input type="hidden" name="problem_id" value="<?= $p["id"] ?>"><button class="link-btn danger-text" name="action" value="delete" data-confirm="Delete this problem?">Delete</button></form></td></tr>
<?php endforeach; ?>
</table>
</div>
<form class="card" method="post">
    <?= csrf_field() ?>
    <h2>Add problem</h2>
    <label>Title</label><input name="title" required>
    <div class="form-grid"><div><label>Topic</label><input name="topic" placeholder="Arrays"></div><div><label>Difficulty</label><select name="difficulty"><option>Easy</option><option>Medium</option><option>Hard</option></select></div></div>
    <label>Description</label><textarea name="description" rows="3" required></textarea>
    <label>Example</label><textarea name="example" rows="2" placeholder="Input: ...&#10;Output: ..."></textarea>
    <label>Check keywords (separated by |)</label><input name="check_keywords" placeholder="for|while|sort">
    <button class="btn" style="margin-top:14px">Add Problem</button>
</form>
</div>
<?php include "../includes/footer.php"; ?>
