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

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cinevault</title>
    <link rel="stylesheet" href="homepage.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <form type="submit" class="search">
                <button type="submit" class="searchBtn">
                    <img src="images/search.svg" class="searchPic" alt="Search">
                </button>
                <input type="search" class="searchInput">
            </form>
            <form method="post">
                <button type="submit" name="logout">Logout</button>
            </form>
        </div>
    </div> 



    
</body>
</html>