<?php

//off line
$host = "localhost";
$user = "root";
$pass = "8Tot653";
$dbname = "garmrc_2";

//On Line
// $host = "localhost";
// $user = "kbcwwdqjgp68_ym6abBGgyPp4taqQH";
// $pass = "Pyy2*^>%6adfSsyEw~~4N";
// $dbname = "kbcwwdqjgp68_rndbAH6auDeEL4b8j";


$db = mysqli_connect($host, $user, $pass, $dbname);

  if(!$db){
    echo 'Connection error: '. mysqli_connect_error();
  }

$thisFile = str_replace('\\', '/', __FILE__);
$docRoot = $_SERVER['DOCUMENT_ROOT'];
$webRoot  = str_replace(array($docRoot, 'dbconnect.php'), '', $thisFile);
$srvRoot  = str_replace('dbconnect.php', '', $thisFile);


?>
