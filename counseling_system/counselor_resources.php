<?php
session_start();
require 'db.php';
require 'partials/header.php';
require 'partials/navbar.php';

if ($_SESSION['role'] !== 'counselor') {
    header("Location: index.php");
}

$counselor_id = $pdo->query(
    "SELECT counselor_id FROM Counselors WHERE user_id = ".$_SESSION['user_id']
)->fetchColumn();

$stmt = $pdo->prepare("SELECT * FROM Resources WHERE counselor_id = ?");
$stmt->execute([$counselor_id]);
$resources = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-5">
<h3>My Resources</h3>

<a href="add_resource.php" class="btn btn-success mb-3">Add New Resource</a>

<table class="table table-bordered">
<tr>
<th>Title</th><th>Type</th><th>File</th>
</tr>

<?php foreach ($resources as $r): ?>
<tr>
<td><?= htmlspecialchars($r['title']) ?></td>
<td><?= $r['resource_type'] ?></td>
<td>
<a href="<?= $r['file_path'] ?>" target="_blank" class="btn btn-sm btn-primary">
View
</a>
</td>
</tr>
<?php endforeach; ?>

</table>
</div>

<?php require 'partials/footer.php'; ?>
