<meta charset="utf-8" />

<?php

//$db_port = '3307';
$host= 'localhost';
$username='root';
$password= '';
$DB_name= 'patchfeldplan';

$conn= mysqli_connect($host, $username, $password, $DB_name);

     
if(!$conn){
echo "Connection error: ". mysqli_connect_error();

}


?>