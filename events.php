<?php
require_once "../config/config.php";
requireRole("admin");
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "create";
    $id = (int)($_POST["event_id"] ?? 0);
    if ($action === "create") {
        $title = trim($_POST["title"] ?? ""); $type = trim($_POST["event_type"] ?? "");
        $date = $_POST["event_date"] ?? ""; $prize = (float)($_POST["prize_amount"] ?? 0);
        if ($title === "" || $type === "" || !strtotime($date)) { $error = "Title, type and a valid date are required."; }
        else {
            db_exec("INSERT INTO events (title, event_type, description, event_date, prize_amount) VALUES (?,?,?,?,?)", "ssssd",
                [$title, $type, trim($_POST["description"] ?? ""), $date, $prize]);
            flash("success", "Event created and published."); redirect("events.php");
        }
    } elseif ($action === "delete") { db_exec("DELETE FROM events WHERE id = ?", "i", [$id]); flash("success", "Event deleted."); redirect("events.php"); }
    elseif (in_array($action, ["active", "closed"], true)) { db_exec("UPDATE events SET status = ? WHERE id = ?", "si", [$action, $id]); flash("success", "Event updated."); redirect("events.php"); }
}
$events = db_all("SELECT e.*, (SELECT COUNT(*) FROM event_participants p WHERE p.event_id = e.id) participants FROM events e ORDER BY e.event_date");
$pageTitle = "Manage Events";
include "../includes/header.php";
include "../includes/flash.php";
?>
<section class="page-title"><div><p class="eyebrow">ADMIN · EVENTS</p><h1>Events & competitions</h1><p class="muted">Create events, close them and record leaderboard scores.</p></div></section>
<div class="job-detail-grid">
<div class="card table-card">
<table class="table">
<tr><th>Event</th><th>Date</th><th>Prize</th><th>Entries</th><th>Status</th><th>Actions</th></tr>
<?php foreach ($events as $e): ?>
<tr><td><strong><?= clean($e["title"]) ?></strong><br><small class="muted"><?= clean($e["event_type"]) ?></small></td><td><?= date("d M Y", strtotime($e["event_date"])) ?></td><td>₹<?= number_format($e["prize_amount"]) ?></td>
<td><?= $e["participants"] ?></td><td><span class="chip <?= statusClass($e["status"]) ?>"><?= $e["status"] ?></span></td>
<td class="actions"><a href="<?= BASE_URL ?>/events/leaderboard.php?id=<?= $e["id"] ?>">Scores</a>
<form method="post"><?= csrf_field() ?><input type="hidden" name="event_id" value="<?= $e["id"] ?>"><button class="link-btn" name="action" value="<?= $e["status"] === "active" ? "closed" : "active" ?>"><?= $e["status"] === "active" ? "Close" : "Reopen" ?></button>
<button class="link-btn danger-text" name="action" value="delete" data-confirm="Delete this event?">Delete</button></form></td></tr>
<?php endforeach; ?>
</table>
</div>
<form class="card" method="post">
    <?= csrf_field() ?><input type="hidden" name="action" value="create">
    <h2>Create event</h2>
    <?php if ($error): ?><div class="alert error"><?= clean($error) ?></div><?php endif; ?>
    <label>Title</label><input name="title" required placeholder="Campus Code Clash">
    <label>Type</label><select name="event_type"><option>Hackathon</option><option>Coding Competition</option><option>Quiz</option><option>Workshop</option></select>
    <div class="form-grid"><div><label>Date</label><input type="date" name="event_date" required></div><div><label>Prize (₹)</label><input type="number" name="prize_amount" min="0" value="0"></div></div>
    <label>Description</label><textarea name="description" rows="4"></textarea>
    <button class="btn" style="margin-top:14px">Publish Event</button>
</form>
</div>
<?php include "../includes/footer.php"; ?>
