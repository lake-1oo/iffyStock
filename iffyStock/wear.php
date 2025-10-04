<?php

include "./local/topmenu_k.php";

include "./local/flow_d.php";

$pageReturn = 'wear';
$thisPage = '"$active==6"';
$mailThisPage = '""$active"==6"';

	$tbl_name="items";
	$result = $db->query("SELECT * FROM $tbl_name where active ='6'ORDER BY pname");


include "./local/thisPage.php";
?>
