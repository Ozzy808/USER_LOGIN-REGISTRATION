<?php
$dbhost="localhost";
$dbuser="root";
$dbpass="";
$dbname="users_db";
$conn="";

  if(  !$conn =mysqli_connect($dbhost,$dbuser,$dbpass,$dbname))
    {
        die("failed to connect!");
    }
    

