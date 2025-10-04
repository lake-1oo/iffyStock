<?php

include "./local/topmenu_k.php";

include "./local/flow_d.php";

$pageReturn = 'cleaner';
$thisPage = '"$active==4"';
$mailThisPage = '""$active"==4"';

	$tbl_name="items";
	$result = $db->query("SELECT * FROM $tbl_name where active ='4'ORDER BY pname");


include "./local/thisPage.php";
?>
