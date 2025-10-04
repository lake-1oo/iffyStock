<?php

include "./local/topmenu_k.php";

include "./local/flow_d.php";

$pageReturn = 'other';
$thisPage = '"$active==8"';
$mailThisPage = '""$active"==8"';

	$tbl_name="items";
	$result = $db->query("SELECT * FROM $tbl_name where active ='8'ORDER BY pname");


include "./local/thisPage.php";
?>
