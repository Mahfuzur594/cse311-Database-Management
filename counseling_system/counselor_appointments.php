<?php
session_start();
require 'db.php';
require 'partials/header.php';
require 'partials/navbar.php';

$counselor_id = $pdo->query("
SELECT counselor_id FROM Counselors WHERE user_id=".$_SESSION['user_id']
)->fetchColumn();

$stmt = $pdo->prepare("
SELECT a.*, u.first_name, u.last_name
FROM Appointments a
JOIN Students s ON a.student_id=s.student_id
JOIN Users u ON s.user_id=u.user_id
WHERE a.counselor_id=?
");
$stmt->execute([$counselor_id]);
$apps = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-5">
<h3>Appointments</h3>
<table class="table">
<tr><th>Student</th><th>Date</th><th>Action</th></tr>
<?php foreach ($apps as $a): ?>
<tr>
<td><?= $a['first_name'] ?> <?= $a['last_name'] ?></td>
<td><?= $a['appointment_date'] ?></td>
<td>
<a href="counselor_sessions.php?id=<?= $a['appointment_id'] ?>" class="btn btn-sm btn-primary">
Add Session
</a>
</td>
</tr>
<?php endforeach; ?>
</table>
</div>

<?php require 'partials/footer.php'; ?>
