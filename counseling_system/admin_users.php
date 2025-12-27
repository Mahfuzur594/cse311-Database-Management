<?php
session_start();
require 'db.php';
require 'partials/header.php';
require 'partials/navbar.php';

if ($_SESSION['role'] !== 'admin') {
    header("Location: index.php");
}

if (isset($_GET['toggle'])) {
    $stmt = $pdo->prepare("UPDATE Users SET is_active = !is_active WHERE user_id = ?");
    $stmt->execute([$_GET['toggle']]);
}
$users = $pdo->query("SELECT * FROM Users")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-5">
<h3>All Users</h3>
<table class="table table-bordered">
<tr>
<th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Action</th>
</tr>

<?php foreach ($users as $u): ?>
<tr>
<td><?= $u['user_id'] ?></td>
<td><?= $u['first_name'] ?> <?= $u['last_name'] ?></td>
<td><?= $u['email'] ?></td>
<td><?= $u['role'] ?></td>
<td><?= $u['is_active'] ? 'Active' : 'Inactive' ?></td>
<td>
<a href="?toggle=<?= $u['user_id'] ?>" class="btn btn-warning btn-sm">Toggle</a>
</td>
</tr>
<?php endforeach; ?>

</table>
</div>

<?php require 'partials/footer.php'; ?>
