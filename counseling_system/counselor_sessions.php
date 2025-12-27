<?php
session_start();
require 'db.php';
require 'partials/header.php';
require 'partials/navbar.php';

$appointment_id = $_GET['id'];
?>

<div class="container mt-5">
<h3>Add Session</h3>
<form method="POST" action="add_session.php">
<input type="hidden" name="appointment_id" value="<?= $appointment_id ?>">
<input type="date" name="date" class="form-control mb-2">
<input name="duration" class="form-control mb-2" placeholder="Duration">
<textarea name="summary" class="form-control mb-2" placeholder="Summary"></textarea>
<textarea name="recommendation" class="form-control mb-2" placeholder="Recommendation"></textarea>
<button class="btn btn-success">Save</button>
</form>
</div>

<?php require 'partials/footer.php'; ?>
