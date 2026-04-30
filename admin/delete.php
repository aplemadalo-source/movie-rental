<?php
include "../config/connect.php";
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== "admin") {
    die("Access denied");
}

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM movies WHERE id=$id");

header("Location: admin/admin_dashboard.php");
?>
