<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="../assets/style1.css">
</head>
<body>
<?php 
include '../config/db.php';
$students = $conn->query("SELECT * FROM students");
?>
<div class="container mt-4">
    <h2>Students</h2>
    <a href="add_student.php" >Add Student</a>
    <a href="../logout.php" id="logout">Logout</a>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $students->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['name'] ?></td>
                    <td><?= $row['email'] ?></td>
                    <td><?= $row['course'] ?></td>
                    <td>
                        <a href="edit_student.php?id=<?= $row['id'] ?>" >Edit</a>
                        <a href="delete_student.php?id=<?= $row['id'] ?>" >Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>