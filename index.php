<?php include("config/connect.php"); ?>
<center>
<input type="text" id="search" placeholder="Search...">
</center>

<div id="movieList">
<?php
$result = $conn->query("SELECT * FROM movies");


while($row = $result->fetch_assoc()){
?>
<center>
    <div class="movie" data-title="<?php echo strtolower($row['title']); ?>">
        <img src="assets/images/<?php echo $row['image']; ?>" width="150">
        <h3><?php echo $row['title']; ?></h3>
        <a href="movie.php?id=<?php echo $row['id']; ?>">View</a>
    </div>
</center>
<?php } ?>
</div>

<script>
// 🔍 SEARCH FILTER (FIRST LETTER OR MORE)
document.getElementById("search").addEventListener("input", function(){
    let value = this.value.toLowerCase();
    let movies = document.querySelectorAll(".movie");

    movies.forEach(movie => {
        let title = movie.getAttribute("data-title");

        if(title.startsWith(value)){
            movie.style.display = "block";
        } else {
            movie.style.display = "none";
        }
    });
});
</script>