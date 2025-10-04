<?php

include "./local/topmenu_k.php";

include "./local/flow_d.php";

$pageReturn = 'tool';
$thisPage = '"$active==7"';
$mailThisPage = '""$active"==7"';

	$tbl_name="items";
	$result = $db->query("SELECT * FROM $tbl_name where active ='7'ORDER BY pname");


include "./local/thisPage.php";
?>
