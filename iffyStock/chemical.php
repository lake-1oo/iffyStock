<?php

include "./local/topmenu_k.php";

include "./local/flow_d.php";

$pageReturn = 'chemical';
$thisPage = '"$active==5"';
$mailThisPage = '""$active"==5"';

	$tbl_name="items";
	$result = $db->query("SELECT * FROM $tbl_name where active ='5'ORDER BY pname");


include "./local/thisPage.php";
?>
