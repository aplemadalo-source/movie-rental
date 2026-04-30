<?php
session_start();
include("config/connect.php");

// ✅ Admin check
$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === "admin";

// ✅ Check ID
if (!isset($_GET['id'])) {
    echo "No movie selected!";
    exit();
}

$id = intval($_GET['id']);

// ✅ Get current movie
$result = $conn->query("SELECT * FROM movies WHERE id=$id");
if ($result->num_rows == 0) {
    echo "Movie not found!";
    exit();
}
$movie = $result->fetch_assoc();

// ✅ Get NEXT movie
$next = $conn->query("SELECT id FROM movies WHERE id > $id ORDER BY id ASC LIMIT 1");
$next_id = ($next->num_rows > 0) ? $next->fetch_assoc()['id'] : $id;

// ✅ Get PREVIOUS movie
$prev = $conn->query("SELECT id FROM movies WHERE id < $id ORDER BY id DESC LIMIT 1");
$prev_id = ($prev->num_rows > 0) ? $prev->fetch_assoc()['id'] : $id;

// ✅ Get all movies
$allMovies = [];
$res = $conn->query("SELECT id, title FROM movies");
while ($row = $res->fetch_assoc()) {
    $allMovies[] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo htmlspecialchars($movie['title']); ?></title>

    <style>
        body {
            font-family: Arial;
            text-align: center;
        }

        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
        }

        .btn {
            padding: 10px 15px;
            background: #3498db;
            color: white;
            border: none;
            cursor: pointer;
            text-decoration: none;
            border-radius: 5px;
        }

        .btn:hover {
            background: #2980b9;
        }

        .delete {
            background: #e74c3c;
        }

        .delete:hover {
            background: #c0392b;
        }

        .nav-btn {
            font-size: 20px;
            padding: 10px;
        }

        .admin-buttons {
            margin-top: 20px;
        }
    </style>
</head>

<body>

<!-- 🔍 SEARCH -->
<input type="text" id="search" placeholder="Search movies...">
<br><br>

<div class="container">

    <!-- ⬅️ PREVIOUS -->
    <a href="movie.php?id=<?php echo $prev_id; ?>" class="btn nav-btn">⬅️</a>

    <!-- 🎬 MOVIE CARD -->
    <div>
        <img src="assets/images/<?php echo htmlspecialchars($movie['image']); ?>" width="200"><br>
        <h2><?php echo htmlspecialchars($movie['title']); ?></h2>
        <p><?php echo htmlspecialchars($movie['description']); ?></p>

        <a href="rent.php?id=<?php echo $movie['id']; ?>" class="btn">
            Reserve Now
        </a>
    </div>

    <!-- ➡️ NEXT -->
    <a href="movie.php?id=<?php echo $next_id; ?>" class="btn nav-btn">➡️</a>

</div>

<?php if ($isAdmin): ?>
<div class="admin-buttons">

    <a href="add_movie.php" class="btn">Add Movie</a>

    <a href="edit_movie.php?id=<?php echo $movie['id']; ?>" class="btn">
        Edit
    </a>

    <a href="delete_movie.php?id=<?php echo $movie['id']; ?>" 
       class="btn delete"
       onclick="return confirm('Are you sure you want to delete this movie?');">
       Delete
    </a>

</div>
<?php endif; ?>

<script>
const movies = <?php echo json_encode($allMovies); ?>;

document.getElementById("search").addEventListener("input", function(){
    let value = this.value.toLowerCase();

    let found = movies.find(movie =>
        movie.title.toLowerCase().includes(value)
    );

    if(found){
        window.location.href = "movie.php?id=" + found.id;
    }
});
</script>

</body>
</html>