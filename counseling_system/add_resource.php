<?php
session_start();
require 'db.php';
require 'partials/header.php';
require 'partials/navbar.php';

if ($_SESSION['role'] !== 'counselor') {
    header("Location: index.php");
}

$counselor_id = $pdo->query(
    "SELECT counselor_id FROM Counselors WHERE user_id=".$_SESSION['user_id']
)->fetchColumn();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = $_POST['title'];
    $desc  = $_POST['description'];
    $type  = $_POST['type'];

    $fileName = time() . "_" . $_FILES['file']['name'];
    $target = "uploads/resources/" . $fileName;

    move_uploaded_file($_FILES['file']['tmp_name'], $target);

    $sql = "INSERT INTO Resources
    (title, description, file_path, resource_type, counselor_id)
    VALUES (?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$title, $desc, $target, $type, $counselor_id]);

    echo "<script>alert('Resource uploaded'); window.location='counselor_resources.php';</script>";
}
?>

<div class="container mt-5">
<h3>Add Resource</h3>

<form method="POST" enctype="multipart/form-data">
<input name="title" class="form-control mb-2" placeholder="Title" required>
<textarea name="description" class="form-control mb-2" placeholder="Description"></textarea>

<select name="type" class="form-control mb-2">
<option value="PDF">PDF</option>
<option value="DOC">DOC</option>
<option value="LINK">LINK</option>
</select>

<input type="file" name="file" class="form-control mb-3" required>

<button class="btn btn-success">Upload</button>
</form>
</div>

<?php require 'partials/footer.php'; ?>
