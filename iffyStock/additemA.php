<?php
include "dbconnect.php";

$minstock = $pname = $refID = $vpscost = $cost1 = $description = $cost2 = $cost3 = $cost4 = $numpart = $active = $popular = $ref1 = $ref2 = $ref3 = $ref4 = $weston = $avon = '';

$errors = array('minstock' => '', 'pname' => '', 'refID' => '', 'vpscost' => '', 'cost1' => '', 'description' => '', 'cost2' => '', 'cost3' => '', 'cost4' => '', 'numpart' => '', 'active' => '', 'popular' => '', 'ref1' => '', 'ref2' => '', 'ref3' => '', 'ref4' => '', 'weston' => '', 'avon' => '');

if(isset($_POST["submit"]))
{

	// check Product Name
	if(empty($_POST['pname'])){
		$errors['pname'] = 'A product pname is required <br />';
	} else{
		$pname = $_POST['pname'];
		if(!preg_match('/^[a-zA-Z\s]+$/', $pname)){
		$errors['pname'] = 'Product Name must be letters and spaces only';
		}
	}
	// check description
	if(empty($_POST['description'])){
		$errors['description'] = 'A description is required <br />';
	} else{
		$pdescription = $_POST['description'];
		if(!preg_match('/^[a-zA-Z\s\.\,\?\!]+$/', $pdescription)){
		$errors['description'] = 'description must be letters,spaces, comma, period or ? ! only';
		}
	}
	// check numpart
	if(empty($_POST['numpart'])){
		$errors['numpart'] = 'A stock num is required <br />';
	} else{
		$pnumpart = $_POST['numpart'];
		if(!preg_match('/[0-9]+/', $pnumpart)){
		$errors['numpart'] = 'number of products must be numbers only';
		}
	}
	// check min stock
	if(empty($_POST['minstock'])){
		$errors['minstock'] = 'A min stock is required <br />';
	} else{
		$minstock = $_POST['minstock'];
		if(!preg_match('/[0-9]+/', $minstock)){
		$errors['minstock'] = 'min stock must be numbers only';
		}
	}
	// check refID
	if(empty($_POST['refID'])){
		$errors['refID'] = 'A reference is required <br />';
	} else{
		$refID = $_POST['refID'];
		if(!preg_match('/([a-zA-Z]{2})([0-9]{3})/', $refID)){
		$errors['refID'] = 'reference must be 2 letters and 3 numbers only';
		}
	}
	// check ref1
	if(empty($_POST['ref1'])){
		$errors['ref1'] = 'A reference 1 is required <br />';
	} else{
		$ref1 = $_POST['ref1'];
		if(!preg_match('/([a-zA-Z]{2})([0-9]{3})/', $ref1)){
		$errors['ref1'] = 'reference 1 must be 2 letters and 3 numbers only';
		}
	}// check ref2
	if(empty($_POST['ref2'])){
		$errors['ref2'] = 'A reference 2 is required <br />';
	} else{
		$ref2 = $_POST['ref2'];
		if(!preg_match('/([a-zA-Z]{2})([0-9]{3})/', $ref2)){
		$errors['ref2'] = 'reference 2 must be 2 letters and 3 numbers only';
		}
	}// check ref3
	if(empty($_POST['ref3'])){
		$errors['ref3'] = 'A reference 3 is required <br />';
	} else{
		$ref3 = $_POST['ref3'];
		if(!preg_match('/([a-zA-Z]{2})([0-9]{3})/', $ref3)){
		$errors['ref3'] = 'reference 3 must be 2 letters and 3 numbers only';
		}
	}// check ref4
	if(empty($_POST['ref4'])){
		$errors['ref4'] = 'A reference 4 is required <br />';
	} else{
		$ref4 = $_POST['ref4'];
		if(!preg_match('/([a-zA-Z]{2})([0-9]{3})/', $ref4)){
		$errors['ref4'] = 'reference 4 must be 2 letters and 3 numbers only';
		}
	}
	// check our cost
	if(empty($_POST['vpscost'])){
		$errors['vpscost'] = 'Our cost is required <br />';
	} else{
		$vpscost = $_POST['vpscost'];
		if(!preg_match('/([0-9]+)(\.[0-9]{2})/', $vpscost)){
		$errors['vpscost'] = 'cost must be decimal to 2 places only';
		}
	}
	// check cost1
	if(empty($_POST['cost1'])){
		$errors['cost1'] = 'A cost1 is required <br />';
	} else{
		$cost1 = $_POST['cost1'];
		if(!preg_match('/([0-9]+)(\.[0-9]{2})/', $cost1)){
		$errors['cost1'] = 'cost must be decimal to 2 places only';
		}
	}
	// check cost2
	if(empty($_POST['cost2'])){
		$errors['cost2'] = 'A cost2 is required <br />';
	} else{
		$cost2 = $_POST['cost2'];
		if(!preg_match('/([0-9]+)(\.[0-9]{2})/', $cost2)){
		$errors['cost2'] = 'cost must be decimal to 2 places only';
		}
	}
	// check cost3
	if(empty($_POST['cost3'])){
		$errors['cost3'] = 'A cost3 is required <br />';
	} else{
		$cost3 = $_POST['cost3'];
		if(!preg_match('/([0-9]+)(\.[0-9]{2})/', $cost3)){
		$errors['cost3'] = 'cost must be decimal to 2 places only';
		}
	}
	// check cost 4
	if(empty($_POST['cost4'])){
		$errors['cost4'] = 'A cost4 is required <br />';
	} else{
		$cost4 = $_POST['cost4'];
		if(!preg_match('/([0-9]+)(\.[0-9]{2})/', $cost4)){
		$errors['cost4'] = 'cost must be decimal to 2 places only';
		}
	}
	//check for errors if none redirct
			if(array_filter($errors)){
						// echo 'errors in form';
					} else {
						// escape sql chars

	// $jobID = $_POST["jobID"];
		$pname = mysqli_real_escape_string($db, $_POST["pname"]);
		$refID = mysqli_real_escape_string($db, $_POST["refID"]);
  	$vpscost = mysqli_real_escape_string($db, $_POST["vpscost"]);
  	$description = mysqli_real_escape_string($db, $_POST["description"]);
  	$minstock = mysqli_real_escape_string($db, $_POST["minstock"]);
  	$numpart = mysqli_real_escape_string($db, $_POST["numpart"]);
		$cost1 = mysqli_real_escape_string($db, $_POST["cost1"]);
  	$ref1 = mysqli_real_escape_string($db, $_POST["ref1"]);
		$cost2 = mysqli_real_escape_string($db, $_POST["cost2"]);
  	$ref2 = mysqli_real_escape_string($db, $_POST["ref2"]);
  	$cost3 = mysqli_real_escape_string($db, $_POST["cost3"]);
  	$ref3 = mysqli_real_escape_string($db, $_POST["ref3"]);
  	$cost4 = mysqli_real_escape_string($db, $_POST["cost4"]);
  	$ref4 = mysqli_real_escape_string($db, $_POST["ref4"]);

  $west = $_POST["ch0"];
	$av = $_POST["ch1"];

  if ($west=="1") {
			$weston='3';
		}
		else {
			$weston='0';
		}

	if ($av=="1") {
			$avon='3';
		}
		else {
			$avon='0';
		}

	$popular = $_POST["ch2"];

  if ($popular=="1") {
			$popular='1';
		}
    else {
			$popular='0';
		}

	$auto = $_POST["ch3"];
	$clean = $_POST["ch4"];
	$chem = $_POST["ch5"];
  $wear = $_POST["ch6"];
  $tool = $_POST["ch7"];
  $other = $_POST["ch8"];

	if ($auto=="1")	{
			$active='3';
		}
    elseif ($clean=="1") {
			$active='4';
		}
    elseif ($chem=="1")	{
			$active='5';
		}
    elseif ($wear=="1")	{
			$active='6';
		}
    elseif ($tool=="1")	{
			$active='7';
		}
    elseif ($other=="1") {
			$active='8';
		}
    else {
			$active='1';
		}


	$sql_insert = "INSERT INTO items(pname, refID, active, popular, vpscost, description, minstock, numpart, cost1, ref1, cost2, ref2, cost3, ref3, cost4, ref4, weston, avon) VALUES ('$pname', '$refID', '$active', '$popular', '$vpscost', '$description', '$minstock', '$numpart', '$cost1', '$ref1', '$cost2', '$ref2', '$cost3', '$ref3', '$cost4', '$ref4', '$weston', '$avon')";

	if(mysqli_query($db, $sql_insert)){

		header('Location: index.php');
	} else {
		echo 'query error: '. mysqli_error($db);
	}

	}
}

include "./local/topmenu_k.php";
include "./local/flow_d.php";
?>



<main class="addItem-container">

	<section class="AitemHeader">
		<div>
			<h2>ADD PRODUCT DETAILS</h2>
		</div>
	</section>

	<section class="AitemA">

  <form action="<?php $_SERVER['PHP_SELF']; ?>" method="post" name="addjob" enctype="multipart/form-data">

		<label>Product Name </label>
    <p><input type="text" name="pname" placeholder="Letters only"></p>
		<label>Product Type </label>
		<p>
			Automotive <input type='checkbox' name='ch3' value='1'>
			Janitorial <input type='checkbox' name='ch4' value='1'>
			Chemical <input type='checkbox' name='ch5' value='1'>
			Workwear <input type='checkbox' name='ch6' value='1'>
			Tools <input type='checkbox' name='ch7' value='1'>
			Other <input type='checkbox' name='ch8' value='1'>
		</p>

 		<label>Is This Product Popular </label>
		<p>Popular <input type='checkbox' name='ch2' value='1'></p>

		<label>Product Description </label>
		<p><textarea name="description" class="addDescription" placeholder="letters, spaces, comma, period only"></textarea></p>

	</section>

	<section class="AitemB">

  	<label>Our Cost Item </label>
    <p><input type="text" name="vpscost" placeholder="decimal to 2 places"></p>

		<label>Our Reference </label>
    <p><input type="text" name="refID" placeholder="2 letters then 3 numbers"></p>

  	<label>Min Stock # </label>
    <p><input type="text" name="minstock" placeholder="Numbers only"></p>

    <label>Number In Stock</label>
    <p><input type="text" name="numpart" placeholder="Numbers only"></p>

		<label>Which Branch </label>
		<p>
			Branch 1 <input type='checkbox' name='ch0' value='1'>
			Branch 2 <input type='checkbox' name='ch1' value='1'>
		</p>

	</section>

	<section class="AitemC">

		<label>Sell Price- 1 </label>
    <input type="text" name="cost1" placeholder="decimal to 2 places"><br>
			<br>
		<label>Reference 1 </label>
    <input type="text" name="ref1" placeholder="2 letters then 3 numbers"><br>
			<br>
		<label>Sell Price- 2 </label>
    <input type="text" name="cost2" placeholder="decimal to 2 places"><br>
			<br>
		<label>Reference 2 </label>
    <input type="text" name="ref2" placeholder="2 letters then 3 numbers"><br>
			<br>
		<label>Sell Price- 3 </label>
    <input type="text" name="cost3" placeholder="decimal to 2 places"><br>
			<br>
		<label>Reference 3 </label>
    <input type="text" name="ref3" placeholder="2 letters then 3 numbers"><br>
			<br>
		<label>Sell Price- 4 </label>
    <input type="text" name="cost4" placeholder="decimal to 2 places"><br>
			<br>
		<label>Reference 4 </label>
    <input type="text" name="ref4" placeholder="2 letters then 3 numbers"><br>
			<br>

    <td><input type="submit" name="submit" value="Add product"></td>

	</form>

	</section>

</main>

<div class="drop"></div>

<?php include "./local/footer.html"; ?>
