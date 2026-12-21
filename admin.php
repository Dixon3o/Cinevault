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

if(isset($_POST["goHome"])){
    header("Location: home.php"); 
    exit;
}

$genres = $db->getAllGenres();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="admin.css">
    <title>Cinevault</title>
</head>
<body>
    <div class="container">
        <div class="header">
            <form method="post">
                <button type="submit" name="goHome" class="homePageBtn">Homepage</button>
            </form>
            <form method="post">
                <button type="submit" name="logout">Logout</button>
            </form>
        </div>
        <div class="welcome">
            <h1>Add a new movie, <?php echo htmlspecialchars($_SESSION["username"]) ?>!</h1>
        </div>
        <form action="" method="post" enctype="multipart/form-data" class="movieForm">
            <input type="hidden" name="MAX_FILE_SIZE" value="2097152">

            <label for="name">Movie name</label>
            <input type="text" name="name" required>

            <label for="genre_id">Genre</label>
            <select name="genre_id" required>
                <option value=""></option>
                <?php
                foreach ($genres as $g) {
                    echo "<option value=\"{$g["genre_id"]}\">" . $g["name"] . "</option>";
                }
                ?>
            </select>

            <label for="director">Director</label>
            <input type="text" name="director" required>

            <label for="year">Release year</label>
            <input type="number" name="year" required>

            <label for="poster">Poster</label>
            <input type="file" name="poster" required>

            <label for="description">Description</label>
            <textarea name="description" rows="5" required></textarea>

            <button type="submit" name="addMovie" class="submitBtn">Add movie</button>
        </form>
        <?php
            if(isset($_POST["addMovie"])){
                processForm($db);
            }

            function processForm($db){

            unset($_SESSION["message"]); 
            unset($_SESSION["error"]);
            unset($_SESSION["sizeError"]); 
            unset($_SESSION["sizeError2"]); 
            unset($_SESSION["noFileError"]); 
            unset($_SESSION["otherError"]);

                if( isset($_FILES["poster"]) and $_FILES["poster"]["error"] == UPLOAD_ERR_OK ){
                    if ( $_FILES["poster"]["type"] != "image/jpeg" && $_FILES["poster"]["type"] != "image/png" && $_FILES["poster"]["type"] != "image/webp" ) {
                        $_SESSION["error"] = "There was an error! Note that you can only add jpeg, png or webp images!";
                    }elseif( !move_uploaded_file($_FILES["poster"]["tmp_name"], "uploads/" . basename( $_FILES["poster"]["name"])) ){
                        $_SESSION["error"] = "There was an error uploading the poster!";
                    } 
                    else {
                        $db->insertMovie((int)$_POST["genre_id"], $_POST["name"], $_POST["director"], $_POST["year"], basename($_FILES["poster"]["name"]), $_POST["description"]);
                        $_SESSION["message"] = "You have successfully added a movie!";
                    }
                    
                }else {
                    switch( $_FILES["poster"]["error"] ) {
                    case UPLOAD_ERR_INI_SIZE:
                        $_SESSION["sizeError"] = "The poster is larger than the server allows.";
                        break;
                    case UPLOAD_ERR_FORM_SIZE:
                        $_SESSION["sizeError2"] = "The poster is larger than the script allows.";
                        break;
                    case UPLOAD_ERR_NO_FILE:
                        $_SESSION["noFileError"] = "No file was uploaded. Make sure you choose a file to upload.";
                        break;
                    default:
                        $_SESSION["otherError"] = "Please contact your server administrator for help.";
                    }
                }
                
                //ovo sam dodao zato sto kad se nesto doda u bazu, i stranica gde je forma se refreshuje, ono doda opet istu stvar u bazu i ako je forma prazna
                header( "Location: admin.php");
                exit;
                    
            }
            if(isset($_SESSION["message"])){
                echo "<p>" . htmlspecialchars($_SESSION["message"]) . "</p>";
                unset($_SESSION["message"]);
            }elseif(isset($_SESSION["error"])){
                echo "<p>" . htmlspecialchars($_SESSION["error"]) . "</p>";
                unset($_SESSION["error"]);
            }elseif(isset($_SESSION["sizeError"])){
                echo "<p>" . htmlspecialchars($_SESSION["sizeError"]) . "</p>";
                unset($_SESSION["sizeError"]);
            }elseif(isset($_SESSION["sizeError2"])){
                echo "<p>" . htmlspecialchars($_SESSION["sizeError2"]) . "</p>";
                unset($_SESSION["sizeError2"]);
            }elseif(isset($_SESSION["noFileError"])){
                echo "<p>" . htmlspecialchars($_SESSION["noFileError"]) . "</p>";
                unset($_SESSION["noFileError"]);
            }elseif(isset($_SESSION["otherError"])){
                echo "<p>" . htmlspecialchars($_SESSION["otherError"]) . "</p>";
                unset($_SESSION["otherError"]);
            }
        ?>
    </div> 

    

</body>
</html>