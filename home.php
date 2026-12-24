<?php 

require_once("db_utils.php");
require_once("constants.php");
session_start();
$db = new Database();

if(!isset($_SESSION["user_id"])){
    header("Location: index.php");
    exit;
} 

if(isset($_SESSION["username"])){
    $username = $_SESSION["username"];
    if(!isset($_COOKIE["username"]) || $_COOKIE["username"] !== $username){
        setcookie("username", $username, time() + 60 * 60 * 24 * 365, "/", "", false, true);        
    }
}

if(isset($_POST["logout"])){
    setcookie("username", "", time() - 3600, "/", "", false, true);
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

$movies = $db->getAllMovies();

if(isset($_POST["addToWatchlist"])){
    $user_id = $_SESSION["user_id"];
    $movie_id = $_POST["movie_id"];
    $db->insertIntoWatchlist($user_id, $movie_id);
    header("Location: home.php");
    exit;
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
                    <span>Watchlist</span>
                </button>
            </form>
            <form method="get" class="search">
                <button type="submit" class="searchBtn">
                    <img src="images/search.svg" class="searchPic" alt="Search">
                </button>
                <input type="search" class="searchInput" name="movieSearch">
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
        <div class="welcome">
            <h1>Welcome to the Cinevault, <?php echo htmlspecialchars($username) ?>!</h1>
        </div>
        <?php
        $search = "";
        if(isset($_GET["movieSearch"])){
            $search = strtolower($_GET["movieSearch"]);
        }
        foreach($movies as $movie){
            if($search == "" || strstr(strtolower($movie["name"]), $search)){
                echo "<div class=\"movieDiv\">";
                echo "<a href=\"moviepage.php?movie_id=" . htmlspecialchars($movie["movie_id"]) . "\">";
                echo "<div class=\"vault\">";
                echo "<img src=\"uploads/" . htmlspecialchars($movie["poster"]). "\" alt=\"Movie poster\">";                
                echo "<form method=\"post\" class=\"plusSvgDiv\">";
                echo "<input type=\"hidden\" name=\"movie_id\" value=\"" . $movie["movie_id"] . "\">";
                echo "<button type=\"submit\" name=\"addToWatchlist\">";
                echo "<img src=\"images/plus.svg\" class=\"plusSvg\" alt=\"Add to watchlist\">";
                echo "</button>";
                echo "</form>";
                echo "</div>";
                echo "</a>";
                echo "</div>";
            }
        }

        ?>
    </div> 
</body>
</html>