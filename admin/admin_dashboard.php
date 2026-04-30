<?php
include "../config/connect.php";
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== "admin") {
    die("Access denied");
}

$result = mysqli_query($conn, "SELECT * FROM movies ORDER BY id DESC");
?>

<h2>Admin Dashboard</h2>

<a href="admin/admin_dashboard.php">➕ Add Movie</a>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Actions</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['title']; ?></td>
    <td>
        <a href="edit_movie.php?id=<?php echo $row['id']; ?>">Edit</a> |
        <a href="delete_movie.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this movie?')">Delete</a>
    </td>
</tr>
<?php } ?>

</table>