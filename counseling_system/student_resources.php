<?php
session_start();
require 'db.php';
require 'partials/header.php';
require 'partials/navbar.php';

if ($_SESSION['role'] !== 'student') {
    header("Location: index.php");
}

$student_id = $pdo->query(
    query: "SELECT student_id FROM Students WHERE user_id=".$_SESSION['user_id'] 
)->fetchColumn();

$resources = $pdo->query("
SELECT r.*, u.first_name, u.last_name
FROM Resources r
JOIN Counselors c ON r.counselor_id=c.counselor_id
JOIN Users u ON c.user_id=u.user_id
")->fetchAll(PDO::FETCH_ASSOC);

if (isset($_GET['view'])) {
    $stmt = $pdo->prepare("INSERT IGNORE INTO Views (student_id, resource_id) VALUES (?, ?)");
    $stmt->execute([$student_id, $_GET['view']]);
}
?>

<div class="container mt-5">
<h3>Resources</h3>

<table class="table table-striped">
<tr>
<th>Title</th>
<th>Counselor</th>
<th>Type</th>
<th>Action</th>
</tr>

<?php foreach ($resources as $r): ?>
<tr>
<td><?= htmlspecialchars($r['title']) ?></td>
<td><?= $r['first_name'] ?> <?= $r['last_name'] ?></td>
<td><?= $r['resource_type'] ?></td>
<td>
<a href="<?= $r['file_path'] ?>?view=<?= $r['resource_id'] ?>"
   class="btn btn-sm btn-primary" target="_blank">
View
</a>
</td>
</tr>
<?php endforeach; ?>
</table>
</div>

<?php require 'partials/footer.php'; ?>
