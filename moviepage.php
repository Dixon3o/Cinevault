<?php 

require_once("db_utils.php");
require_once("constants.php");
session_start();
$db = new Database();

if(!isset($_SESSION["user_id"])){
    header("Location: index.php");
    exit;
}

if(isset($_POST["logout"])){
    session_destroy();
    header("Location: index.php"); 
    exit;
}

if(isset($_GET["adminPage"])){
    header("Location: admin.php");
    exit;
}

if(isset($_GET["watchlist"])){
    header("Location: watchlist.php");
    exit;
}

$movie_id = "";
$movies = $db->getAllMovies();
$movie = null;

if(isset($_GET["movie_id"])){
    $movie_id = $_GET["movie_id"];
    foreach($movies as $m){
        if($m["movie_id"] == $movie_id){
            $movie = $m;
            break;
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cinevault</title>
    <link rel="stylesheet" href="css/homepage.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <form method="get" class="watchlist">
                <button type="submit" name="watchlist" class="watchlistBtn">
                    <span class="watchlistIcon">+</span>
                    <span> Watchlist </span>
                </button>
            </form>
            <form method="post">
                <button type="submit" name="logout" class="logoutBtn">Logout</button>
            </form>
            <?php
                if(isset($_SESSION["role_id"]) && $_SESSION["role_id"] === 2){
                    echo "<form method=\"get\">";
                    echo "<button type=\"submit\" name=\"adminPage\" class=\"adminBtn\">" . "Admin" . "</button>";
                    echo "</form>";
                }
            ?>
        </div>
        <?php
            if(!empty($movie)){
                echo "<div class=\"item\">";
                echo "<img src=\"uploads/" . htmlspecialchars($movie["poster"]). "\" alt=\"Movie poster\">";                
                echo "<h3>" . htmlspecialchars($movie["name"]) . "</h3>";
                echo "<p>Directed by " . htmlspecialchars($movie["director"]) . " in " . htmlspecialchars($movie["year"]) . "</p>";
                echo "<br>";
                echo "<p>" . htmlspecialchars($movie["description"]) . "</p>";
                echo "</div>"; 
            }
        ?>
    </div> 
</body>
</html>