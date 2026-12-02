<?php
require_once "../config/config.php";
$userId = (int)($_SESSION["user_id"] ?? 0);
$difficulty = $_GET["difficulty"] ?? "";
$sql = "SELECT cp.*,
        (SELECT COUNT(*) FROM coding_submissions s WHERE s.problem_id = cp.id AND s.status = 'Accepted') accepted,
        (SELECT COUNT(DISTINCT s.user_id) FROM coding_submissions s WHERE s.problem_id = cp.id) attempted_by,
        (SELECT COUNT(*) FROM coding_submissions s WHERE s.problem_id = cp.id AND s.user_id = ? AND s.status = 'Accepted') solved_by_me
        FROM coding_problems cp";
$types = "i"; $params = [$userId];
if (in_array($difficulty, ["Easy", "Medium", "Hard"], true)) { $sql .= " WHERE cp.difficulty = ?"; $types .= "s"; $params[] = $difficulty; }
$problems = db_all($sql . " ORDER BY FIELD(cp.difficulty,'Easy','Medium','Hard'), cp.id", $types, $params);
$solvedCount = count(array_filter($problems, fn($p) => $p["solved_by_me"] > 0));

$pageTitle = "Coding Practice";
include "../includes/header.php";
?>
<section class="page-title">
    <div><p class="eyebrow">CODING PRACTICE</p><h1>Practice. Improve. Get noticed.</h1><p class="muted">Every accepted solution adds activity to your JobCode profile.</p></div>
    <?php if (currentRole() === "seeker"): ?><a class="btn outline-dark" href="history.php">My submissions</a><?php endif; ?>
</section>
<div class="tabs">
    <a class="<?= $difficulty === "" ? "on" : "" ?>" href="index.php">All</a>
    <a class="<?= $difficulty === "Easy" ? "on" : "" ?>" href="?difficulty=Easy">Easy</a>
    <a class="<?= $difficulty === "Medium" ? "on" : "" ?>" href="?difficulty=Medium">Medium</a>
    <?php if (currentRole() === "seeker"): ?><span class="tabs-note">You solved <b><?= $solvedCount ?></b> of <?= count($problems) ?></span><?php endif; ?>
</div>
<div class="problem-grid">
<?php foreach ($problems as $problem): ?>
    <div class="card problem-card">
        <span class="chip <?= $problem["difficulty"] === "Medium" ? "warn" : "" ?>"><?= clean($problem["difficulty"]) ?></span>
        <?php if ($problem["solved_by_me"]): ?><span class="chip ok">✓ Solved</span><?php endif; ?>
        <h2><?= clean($problem["title"]) ?></h2>
        <p><?= clean($problem["description"]) ?></p>
        <p class="muted">Topic: <?= clean($problem["topic"]) ?> · <?= (int)$problem["accepted"] ?> accepted · <?= (int)$problem["attempted_by"] ?> coders tried</p>
        <a class="btn" href="solve.php?id=<?= $problem["id"] ?>">Solve Problem</a>
    </div>
<?php endforeach; ?>
</div>
<?php include "../includes/footer.php"; ?>
