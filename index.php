<?php
require_once("db_utils.php");
session_start();
$db = new Database();

$errors = [];
$activeForm = "login";

if(isset($_POST["register"])){

    $activeForm = "register";

    $username = "";
    $email = "";
    $password = "";

    if($_POST["username"]){
        $username = htmlspecialchars($_POST["username"]);
    }

    if($_POST["email"]){
        $email = htmlspecialchars($_POST["email"]);
    }

    if($_POST["password"]){
        $password = $_POST["password"];
    }

    if(!$username){
        $errors["username"] = "Insert username!";
    }

    if(!$email){
        $errors["email"] = "Insert email!";
    }

    if(!$password){
        $errors["password"] = "Insert password!";
    }

    if(empty($errors)){
        $success = $db->insertUser($username, $password, $email);
        if(!$success){
            $errors["register"] = "Username or email are taken!";
        }else{
            $activeForm = "login";
        }
    }
}

if(isset($_POST["login"])){

    $username = "";
    $password = "";
    $niz = array();
    $hashed_password = "";

    if($_POST["username"]){
        $username = htmlspecialchars($_POST["username"]);
    }
    if($_POST["password"]){
        $password = $_POST["password"];
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    }

    if(!$username){
        $errors["username"] = "Insert username!";
    }

    if(!$password){
        $errors["password"] = "Insert password!";
    }

    if(empty($errors)){
        $niz = $db->getUserByUsername($username);

        if($niz && password_verify($password, $niz["password"])){
            $_SESSION["user_id"] = $niz["user_id"];
            $_SESSION["username"] = $niz["username"];
            $_SESSION["role_id"] = $niz["role_id"];
            if($niz["role_id"] == 2){
                header("Location: admin.php");
                exit;
            }else{
                header("Location: home.php");
                exit;
            }
            
            exit;
        }else{
            $errors["notlogged"] = "Not valid username or password!";
        }
    }
}

function outputError($errorCode) {
	global $errors;
	if (isset($errors[$errorCode])) {
		echo '<div class="error">' . htmlspecialchars($errors[$errorCode]) . '</div>';
	}
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cinevault</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <div class="container">
        <div class="form-box <?php echo $activeForm === "login" ? "active" : "" ?>" id="login-form">
            <form method="post">
                <h2>Login</h2>
                <?php outputError("username")?>
                <?php outputError("password")?>
                <?php outputError("notlogged")?>
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="login">Login</button>
                <p>Don't have an account? <a href="#" onclick="showForm('register-form')">Register</a></p>
            </form>
        </div>

        <div class="form-box <?php echo $activeForm === "register" ? "active" : "" ?>" id="register-form">
            <form method="post">
                <h2>Register</h2>
                <?php outputError("username")?>
                <?php outputError("email")?>
                <?php outputError("password")?>
                <?php outputError("register")?>
                <input type="text" name="username" placeholder="Username" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required> 
                <button type="submit" name="register">Register</button>
                <p>Already have an account? <a href="#" onclick="showForm('login-form')">Login</a></p>
            </form>
        </div>

    </div>

    <script src="js/script.js"></script>
</body>
</html>