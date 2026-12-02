<?php
require_once "../config/config.php";
requireRole("admin");
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int)($_POST["user_id"] ?? 0);
    if ($id === (int)$_SESSION["user_id"]) { flash("error", "You cannot change your own admin account here."); redirect("users.php"); }
    if (($_POST["action"] ?? "") === "delete") {
        db_exec("DELETE FROM users WHERE id = ?", "i", [$id]);
        flash("success", "User deleted (related records removed by ON DELETE CASCADE).");
    } elseif (in_array($_POST["role"] ?? "", ["seeker", "employer", "admin"], true)) {
        db_exec("UPDATE users SET role = ? WHERE id = ?", "si", [$_POST["role"], $id]);
        if ($_POST["role"] === "seeker") db_exec("INSERT IGNORE INTO profiles (user_id) VALUES (?)", "i", [$id]);
        flash("success", "Role updated.");
    }
    redirect("users.php");
}
$q = trim($_GET["q"] ?? ""); $role = $_GET["role"] ?? "";
$sql = "SELECT u.*, (SELECT COUNT(*) FROM applications a WHERE a.user_id = u.id) apps FROM users u WHERE 1";
$types = ""; $params = [];
if ($q !== "") { $sql .= " AND (u.name LIKE ? OR u.email LIKE ?)"; $types .= "ss"; $params[] = "%$q%"; $params[] = "%$q%"; }
if (in_array($role, ["seeker", "employer", "admin"], true)) { $sql .= " AND u.role = ?"; $types .= "s"; $params[] = $role; }
$users = db_all($sql . " ORDER BY u.id", $types, $params);
$pageTitle = "Manage Users";
include "../includes/header.php";
include "../includes/flash.php";
?>
<section class="page-title"><div><p class="eyebrow">ADMIN · USERS</p><h1>Manage users</h1><p class="muted">Search, change roles or remove accounts.</p></div></section>
<form class="card filters" method="get"><div class="form-grid four">
    <div><label>Search</label><input name="q" value="<?= clean($q) ?>" placeholder="Name or email"></div>
    <div><label>Role</label><select name="role"><option value="">All roles</option><?php foreach (["seeker", "employer", "admin"] as $r): ?><option <?= $role === $r ? "selected" : "" ?>><?= $r ?></option><?php endforeach; ?></select></div>
    <div class="filter-button"><button class="btn">Filter</button> <a class="btn outline-dark" href="users.php">Reset</a></div>
</div></form>
<div class="card table-card section">
<table class="table">
<tr><th>#</th><th>Name</th><th>Email</th><th>Joined</th><th>Applications</th><th>Role</th><th></th></tr>
<?php foreach ($users as $u): ?>
<tr><td><?= $u["id"] ?></td><td><strong><?= clean($u["name"]) ?></strong></td><td><?= clean($u["email"]) ?></td><td><?= date("d M Y", strtotime($u["created_at"])) ?></td><td><?= $u["apps"] ?></td>
<td><form method="post" class="inline-form"><?= csrf_field() ?><input type="hidden" name="user_id" value="<?= $u["id"] ?>">
    <select name="role" onchange="this.form.submit()" <?= $u["id"] == $_SESSION["user_id"] ? "disabled" : "" ?>><?php foreach (["seeker", "employer", "admin"] as $r): ?><option <?= $u["role"] === $r ? "selected" : "" ?>><?= $r ?></option><?php endforeach; ?></select></form></td>
<td><?php if ($u["id"] != $_SESSION["user_id"]): ?><form method="post"><?= csrf_field() ?><input type="hidden" name="user_id" value="<?= $u["id"] ?>"><button class="link-btn danger-text" name="action" value="delete" data-confirm="Delete this user and all their data?">Delete</button></form><?php endif; ?></td></tr>
<?php endforeach; ?>
</table>
</div>
<?php include "../includes/footer.php"; ?>
