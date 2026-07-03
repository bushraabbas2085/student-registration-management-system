<?php
include '../config/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
}

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    $stmt = $conn->prepare("UPDATE students SET name=?, email=?, course=? WHERE id=?");
    $stmt->bind_param("sssi", $name, $email, $course, $id);
    $stmt->execute();

    header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<?php
$student = $conn->query("SELECT * FROM students WHERE id = $id")->fetch_assoc();
?>
<form method="POST" class="container mt-4">
    <h2>Edit Student</h2>
    <input type="text" name="name" class="form-control mb-2" value="<?= $student['name'] ?>" required>
    <input type="email" name="email" class="form-control mb-2" value="<?= $student['email'] ?>" required>
    <input type="text" name="course" class="form-control mb-2" value="<?= $student['course'] ?>" required>
    <button class="btn btn-primary">Update Student</button>
</form>
</body>
</html>