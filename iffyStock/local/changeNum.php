<?php
include "dbconnect.php";

if(isset($_POST["submit1"]))
{

	$return = $_POST["pageReturn"];
	$jobID = $_POST["jobID"];
	$numpart2 = $_POST["numpart"];
	$esent = $_POST["esent"];

	$lpart2 = $_POST['lessnum'];
	$newpart= ($numpart2 - $lpart2);

	$sql_update = "UPDATE items SET numpart='$newpart', esent='$esent' WHERE jobID='$jobID'";

	if(mysqli_query($db, $sql_update)){

		header("Location: ../$return.php?id=$jobID");

		exit();
	} else {
		echo 'query error: '. mysqli_error($db);
	}
}
elseif(isset($_POST["submit2"]))
{

	$return = $_POST["pageReturn"];
	$jobID = $_POST["jobID"];
	$numpart2 = $_POST["numpart"];
	$esent = $_POST["esent"];

	$lpart2 = $_POST['addnum'];
	$newpart= ($numpart2 + $lpart2);

	$sql_update = "UPDATE items SET numpart='$newpart', esent='$esent' WHERE jobID='$jobID'";

	if(mysqli_query($db, $sql_update)){

		header("Location: ../$return.php?id=$jobID");
		exit();
	} else {
		echo 'query error: '. mysqli_error($db);
	}
}
?>
