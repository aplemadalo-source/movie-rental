<?php
include "../config/connect.php";
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== "admin") {
    die("Access denied");
}

if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $desc = $_POST['description'];

    // simple poster name (you can upgrade upload later)
    $poster = $_POST['poster'];

    mysqli_query($conn, "INSERT INTO movies (title, description, poster)
    VALUES ('$title', '$desc', '$poster')");

    header("Location: admin/admin_dashboard.php");
}
?>

<h2>Add Movie</h2>

<form method="POST">
    Title: <input type="text" name="title"><br><br>
    Description: <textarea name="description"></textarea><br><br>
    Poster URL: <input type="text" name="poster"><br><br>
    <button type="submit" name="submit">Add</button>
</form>