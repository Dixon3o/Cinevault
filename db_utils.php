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


    }

?>