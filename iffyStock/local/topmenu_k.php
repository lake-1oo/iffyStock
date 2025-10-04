<?php

if(!isset($_SESSION))
    {
        session_start();
    }

if (!isset($_SESSION['userid'])) {
header("Location: https://1oo8oo1.com/index.php");
exit();
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <link rel="stylesheet" href="./css/style.css">
  <title>1oo8oo1 Stock</title>
  <!-- jQuery library -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>

</head>

<?php include "dbconnect.php";?>

<body>

  <!-- Large Navigation -->
  <nav id='hide-on-small'>
    <div class="main-nav">
      <ul>
        <div id="logo"><img src="./img/logo2.png" alt="1oo8oo1 Stock"></div>
        <li><a href="item.php">Search</a></li>
        <li><a href="value.php">Stock Value</a></li>
        <li><a href="additemA.php?">Add Item</a></li>
      </ul>
    </div>
    <div class="main-nav2">
      <ul>
        <li><a href="popular.php">Popular</a></li>
        <li><a href="auto.php">Automotive</a></li>
        <li><a href="cleaner.php">Janitorial</a></li>
        <li><a href="chemical.php">Chemical</a></li>
        <li><a href="wear.php">Workwear</a></li>
        <li><a href="tool.php">Tools</a></li>
        <li><a href="other.php">Other</a></li>
      </ul>
    </div>
  </nav>



  <!-- Small Navigation -->
    <nav  id="hide-on-large" class='cf'>
      <ul class='cf'>
        <li><a href="item.php">Search</a></li>
        <li><a href="value.php">Stock Value</a></li>
        <li><a href="additemA.php?">Add Item</a></li>
        <li><a href=""></a></li>
        <li><a href="popular.php">Popular</a></li>
        <li><a href="auto.php">Automotive</a></li>
        <li><a href="cleaner.php">Janitorial</a></li>
        <li><a href="chemical.php">Chemical</a></li>
        <li><a href="wear.php">Workwear</a></li>
        <li><a href="tool.php">Tools</a></li>
        <li><a href="other.php">Other</a></li>
      </ul>
      <a href='#' id='openup'>1oo8oo1</a>
    </nav>
