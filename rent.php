<?php
session_start();
include("config/connect.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$movie_id = intval($_GET['id']);

if($conn->query("INSERT INTO rentals (user_id, movie_id)
    VALUES ($user_id, $movie_id)")){
    
    header("Location: index.php?success=1");
    exit();

} else {
    echo "Error: " . $conn->error;
}
?>