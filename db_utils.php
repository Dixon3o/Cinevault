<?php

    require_once("constants.php");

    class Database{

        private $conn;

        public function __construct($configFile = "config.ini"){

            if($config = parse_ini_file($configFile)){
                $host = $config["host"];
                $database = $config["database"];
                $user = $config["user"];
                $password = $config["password"];
                //u konstrukturu se inicijalizuje konekcija sa parametrima iz config.ini
                $this->conn = new PDO("mysql:host=$host;dbname=$database", $user, $password);
            }else{
                exit("Missing configuration file."); 
            }
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);   
            

        }
        
        public function getAllMovies(){
            $res = array();
            $sql = "SELECT * FROM " . TBL_MOVIE;
            try{
                $query_res = $this->conn->query($sql);
                foreach($query_res as $qu){
                    $res[] = $qu;
                }
            }catch(PDOException $ex){
                echo $ex->getMessage();
            }
            return $res;
        }

        public function getAllGenres(){
            $res = array();
            $sql = "SELECT * FROM " . TBL_GENRE;
            try{
                $query_res = $this->conn->query($sql);
                foreach($query_res as $qu){
                    $res[] = $qu;
                }
            }catch(PDOException $ex){
                echo $ex->getMessage();
            }
            return $res;
        }

        public function insertMovie($genre_id, $name, $director, $year, $poster, $desc){

            try{
                $sql_insert = "INSERT INTO " . TBL_MOVIE . " (" . COL_MOVIE_GENRE_ID . ","
                                                                . COL_MOVIE_NAME . ","
                                                                . COL_MOVIE_DIRECTOR . ","
                                                                . COL_MOVIE_YEAR . ","
                                                                . COL_MOVIE_POSTER . ","
                                                                . COL_MOVIE_DESCRIPTION . ")"
                            ." VALUES (:genre_id, :name, :director, :year, :poster, :description)";
            $st = $this->conn->prepare($sql_insert);
                $st->bindValue(":genre_id", $genre_id, PDO::PARAM_INT);
                $st->bindValue(":name", $name, PDO::PARAM_STR);
                $st->bindValue(":director", $director, PDO::PARAM_STR);
                $st->bindValue(":year", $year, PDO::PARAM_INT);
                $st->bindValue(":poster", $poster, PDO::PARAM_STR);
                $st->bindValue(":description", $desc, PDO::PARAM_STR);
                $st->execute();
                return true;
            }catch(PDOException $ex){
                return false;
            }
        }

        public function insertUser($username, $password, $email){
            try{

                $sql_existing_user = "SELECT * FROM " . TBL_USERS . " WHERE " . COL_USERS_USERNAME . "=:username";
                //ovde se pravi prepared statement
                $st = $this->conn->prepare($sql_existing_user);
                //bindValue uzima trenutno vrednost promenljive
                $st->bindValue(":username", $username, PDO::PARAM_STR);
                $st->execute();

                if($st->fetch()){
                    return false;
                }

                $sql_existing_user = "SELECT * FROM " . TBL_USERS . " WHERE " . COL_USERS_EMAIL . "=:email";
                $st = $this->conn->prepare($sql_existing_user);
                $st->bindValue(":email", $email, PDO::PARAM_STR);
                $st->execute();

                if($st->fetch()){
                    return false;
                }
                
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                $sql_insert = "INSERT INTO " . TBL_USERS . " (" . COL_USERS_ROLE_ID . ","
                                                                . COL_USERS_USERNAME . ","
                                                                . COL_USERS_EMAIL . ","
                                                                . COL_USERS_PASSWORD . ")"
                            ." VALUES (:role_id, :username, :email, :password)";
                $st = $this->conn->prepare($sql_insert);
                $st->bindValue(":role_id", 1, PDO::PARAM_INT);
                $st->bindValue(":username", $username, PDO::PARAM_STR);
                $st->bindValue(":email", $email, PDO::PARAM_STR);
                $st->bindValue(":password", $hashed_password, PDO::PARAM_STR);

                $st->execute();
                return true;
            }catch(PDOException $ex){
                return false;
            }
        }
        
        //poslecu u sesiju iz ove metode ubacivati korisnikove podatke
        public function getUserByUsername($username){

            try{

                $sql_existing_user = "SELECT * FROM " . TBL_USERS . " WHERE " . COL_USERS_USERNAME . "=:username";
                $st = $this->conn->prepare($sql_existing_user);

                $st->bindValue(":username", $username, PDO::PARAM_STR);
                $st->execute();

                //vraca asocijativni niz ovo usera
                return $st->fetch(PDO::FETCH_ASSOC);

            }catch(PDOException $ex){

                echo $ex->getMessage();
                return false;

            }
        }

        public function insertIntoWatchlist($user_id, $movie_id){

            try{

                $sql_addToWatchlist = ("INSERT INTO " . TBL_WATCHLIST . " (" . COL_WATCHLIST_USER_ID . ", " . COL_WATCHLIST_MOVIE_ID . ") VALUES (:user_id, :movie_id)");
                $st = $this->conn->prepare($sql_addToWatchlist);

                $st->bindValue(":user_id", $user_id, PDO::PARAM_STR);
                $st->bindValue(":movie_id", $movie_id, PDO::PARAM_STR);
                $st->execute();
                return true;
            }catch(PDOException $ex){
                echo $ex->getMessage();
                return false;
            }

        }

        public function getWatchlist($user_id){

            $res = array();

            try{
                
                $sql_getWatchlist = "SELECT m.* FROM " . TBL_WATCHLIST . " AS w INNER JOIN " . TBL_MOVIE . " AS m ON w." . COL_WATCHLIST_MOVIE_ID . " = m." . COL_MOVIE_ID . " WHERE w." . COL_WATCHLIST_USER_ID . "=:user_id";
                $st = $this->conn->prepare($sql_getWatchlist);
                $st->bindValue(":user_id", $user_id);
                $st->execute();

                foreach($st as $qu){
                    $res[] = $qu;
                }

            }catch(PDOException $ex){
                echo $ex->getMessage();
            } 

            return $res;
        
        }

        public function removeFromWatchlist($user_id, $movie_id){
            try{

                $sql_addToWatchlist = ("DELETE FROM " . TBL_WATCHLIST . " WHERE " . COL_WATCHLIST_USER_ID . "=:user_id and " .COL_WATCHLIST_MOVIE_ID . "=:movie_id");
                $st = $this->conn->prepare($sql_addToWatchlist);

                $st->bindValue(":user_id", $user_id, PDO::PARAM_STR);
                $st->bindValue(":movie_id", $movie_id, PDO::PARAM_STR);
                $st->execute();
                return true;
            }catch(PDOException $ex){
                echo $ex->getMessage();
                return false;
            }
        }


    }

?>