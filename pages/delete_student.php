<?php
include '../config/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
}

$id = $_GET['id'];

$conn->query("DELETE FROM students WHERE id = $id");

header("Location: dashboard.php");
?>