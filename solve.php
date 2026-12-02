<?php
require_once "../config/config.php";
requireRole("seeker");
$id = (int)($_GET["id"] ?? 0);
$problem = db_one("SELECT * FROM coding_problems WHERE id = ?", "i", [$id]);
if (!$problem) die("Problem not found.");
$userId = (int)$_SESSION["user_id"];
$languages = ["PHP", "Python", "Java", "C", "C++", "JavaScript"];

$message = ""; $code = ""; $language = "PHP";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $code = trim($_POST["code"] ?? "");
    $language = in_array($_POST["language"] ?? "", $languages, true) ? $_POST["language"] : "PHP";

    // Basic automatic check (no code is executed on the server):
    // the solution must be reasonably complete and use an expected approach keyword.
    $keywords = array_filter(explode("|", strtolower($problem["check_keywords"] ?? "")));
    $usesKeyword = !$keywords;
    foreach ($keywords as $k) { if (strpos(strtolower($code), $k) !== false) { $usesKeyword = true; break; } }
    $status = (strlen($code) >= 20 && $usesKeyword) ? "Accepted" : "Wrong Answer";

    db_exec("INSERT INTO coding_submissions (problem_id, user_id, language, code, status) VALUES (?, ?, ?, ?, ?)", "iisss", [$id, $userId, $language, $code, $status]);
    $message = $status === "Accepted" ? "Accepted! Your solution was recorded on your profile." : "Wrong Answer — your solution looks incomplete. Check the approach and try again.";
}
$history = db_all("SELECT language, status, submitted_at FROM coding_submissions WHERE problem_id = ? AND user_id = ? ORDER BY submitted_at DESC LIMIT 5", "ii", [$id, $userId]);

$pageTitle = "Solve " . $problem["title"];
include "../includes/header.php";
?>
<div class="coding-layout">
    <div>
        <div class="card">
            <span class="chip"><?= clean($problem["difficulty"]) ?></span> <span class="chip"><?= clean($problem["topic"]) ?></span>
            <h1><?= clean($problem["title"]) ?></h1>
            <p><?= nl2br(clean($problem["description"])) ?></p>
            <h3>Example</h3>
            <pre><?= clean($problem["example"]) ?></pre>
        </div>
        <div class="card section">
            <div class="section-head"><h2>Your attempts</h2><a href="history.php">Full history</a></div>
            <?php if (!$history): ?><p class="muted">No submissions yet.</p><?php endif; ?>
            <?php foreach ($history as $h): ?>
                <div class="list-row"><div><strong><?= clean($h["language"]) ?></strong><p class="muted"><?= date("d M Y, h:i A", strtotime($h["submitted_at"])) ?></p></div><span class="chip <?= statusClass($h["status"]) ?>"><?= clean($h["status"]) ?></span></div>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="card code-editor">
        <h2>Your Solution</h2>
        <?php if ($message): ?><div class="alert <?= str_starts_with($message, "Accepted") ? "success" : "error" ?>"><?= clean($message) ?></div><?php endif; ?>
        <form method="post">
            <?= csrf_field() ?>
            <label>Language</label>
            <select name="language"><?php foreach ($languages as $l): ?><option <?= $l === $language ? "selected" : "" ?>><?= $l ?></option><?php endforeach; ?></select>
            <label>Code</label>
            <textarea name="code" rows="16" spellcheck="false" placeholder="// Write your solution here..."><?= htmlspecialchars($code) ?></textarea>
            <button class="btn">Submit Solution</button>
        </form>
    </div>
</div>
<?php include "../includes/footer.php"; ?>
