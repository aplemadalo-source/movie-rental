<?php
include "../config/connect.php";
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== "admin") {
    die("Access denied");
}

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM movies WHERE id=$id");
$movie = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $poster = $_POST['poster'];

    mysqli_query($conn, "UPDATE movies SET 
        title='$title',
        description='$desc',
        poster='$poster'
        WHERE id=$id
    ");

    header("Location: admin/admin_dashboard.php");
}
?>

<h2>Edit Movie</h2>

<form method="POST">
    Title: <input type="text" name="title" value="<?php echo $movie['title']; ?>"><br><br>
    Description: <textarea name="description"><?php echo $movie['description']; ?></textarea><br><br>
    Poster URL: <input type="text" name="poster" value="<?php echo $movie['poster']; ?>"><br><br>
    <button type="submit" name="update">Update</button>
</form>