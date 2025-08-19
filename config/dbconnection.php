<?php 

   class Database{
        static public function connection(){
            $conn = new mysqli('localhost','root','','pizza_company');
            return $conn;
        }

   } 
?>