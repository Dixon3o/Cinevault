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


    }

?>