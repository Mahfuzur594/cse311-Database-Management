<?php
session_start();
require 'db.php';
require 'partials/header.php';
require 'partials/navbar.php';

$stmt = $pdo->query("
SELECT c.counselor_id, u.first_name, u.last_name, c.office
FROM Counselors c
JOIN Users u ON c.user_id = u.user_id
");
$counselors = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-5">
<h3>Counselors</h3>
<table class="table table-striped">
<tr><th>Name</th><th>Office</th></tr>
<?php foreach ($counselors as $c): ?>
<tr>
<td><?= $c['first_name'] ?> <?= $c['last_name'] ?></td>
<td><?= $c['office'] ?></td>
</tr>
<?php endforeach; ?>
</table>
</div>

<?php require 'partials/footer.php'; ?>
