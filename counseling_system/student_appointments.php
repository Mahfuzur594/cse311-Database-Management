<?php
session_start();
require 'db.php';
require 'partials/header.php';
require 'partials/navbar.php';

$counselors = $pdo->query("
SELECT counselor_id, first_name, last_name
FROM Counselors c JOIN Users u ON c.user_id=u.user_id
")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-5">
<h3>Book Appointment</h3>

<form method="POST" action="add_appointment.php">
<select name="counselor_id" class="form-control mb-2">
<?php foreach ($counselors as $c): ?>
<option value="<?= $c['counselor_id'] ?>">
<?= $c['first_name'] ?> <?= $c['last_name'] ?>
</option>
<?php endforeach; ?>
</select>

<input type="date" name="date" class="form-control mb-2" required>
<input type="time" name="start" class="form-control mb-2" required>
<input type="time" name="end" class="form-control mb-2" required>

<textarea name="reason" class="form-control mb-2" placeholder="Reason"></textarea>

<button class="btn btn-success">Confirm</button>
</form>
</div>

<?php require 'partials/footer.php'; ?>
