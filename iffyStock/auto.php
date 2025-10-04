<?php

include "./local/topmenu_k.php";

include "./local/flow_d.php";

$pageReturn = 'auto';
$thisPage = '"$active==3"';
$mailThisPage = '""$active"==3"';

	$tbl_name="items";
	$result = $db->query("SELECT * FROM $tbl_name where active ='3'ORDER BY pname");


include "./local/thisPage.php";
?>
