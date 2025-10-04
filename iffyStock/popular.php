<?php

include "./local/topmenu_k.php";

include "./local/flow_d.php";

$pageReturn = 'popular';
$thisPage = '"$popular==1"';
$mailThisPage = '""$popular"==1"';

$tbl_name="items";
$result = $db->query("SELECT * FROM $tbl_name where popular ='1'ORDER BY pname");


include "./local/thisPage.php";
?>
