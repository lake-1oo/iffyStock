<?php
include "dbconnect.php";

$minstock = $name = $ref = $vpscost = $cost1 = $description = $cost2 = $cost3 = $cost4 = $numpart = '';

$errors = array('minstock' => '', 'name' => '', 'ref' => '', 'vpscost' => '', 'cost1' => '', 'description' => '', 'cost2' => '', 'cost3' => '', 'cost4' => '', 'numpart' => '');

if(isset($_POST["submit"]))
{

$jobID = $_GET["id"];

// check Product Name
if(empty($_POST['name'])){
	$errors['name'] = 'A product name is required <br />';
} else{
	$pname = $_POST['name'];
	if(!preg_match('/^[a-zA-Z\s]+$/', $pname)){
	$errors['name'] = 'Product Name must be letters and spaces only';
	}
}
// check description
if(empty($_POST['description'])){
	$errors['description'] = 'A description is required <br />';
} else{
	$description = $_POST['description'];
	if(!preg_match('/^[a-zA-Z\s\.\,\?\!]+$/', $description)){
	$errors['description'] = 'description must be letters,spaces, comma, period or ? ! only';
	}
}
// check numpart
if(empty($_POST['numpart'])){
	$errors['numpart'] = 'A stock num is required <br />';
} else{
	$numpart = $_POST['numpart'];
	if(!preg_match('/[0-9]+/', $numpart)){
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
// check ref
if(empty($_POST['ref'])){
	$errors['ref'] = 'A reference is required <br />';
} else{
	$refID = $_POST['ref'];
	if(!preg_match('/([a-zA-Z]{2})([0-9]{3})/', $refID)){
	$errors['ref'] = 'reference must be 2 letters and 3 numbers only';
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
	$pname = mysqli_real_escape_string($db, $_POST["name"]);
	$refID = mysqli_real_escape_string($db, $_POST["ref"]);
	$description = mysqli_real_escape_string($db, $_POST["description"]);
	$minstock = mysqli_real_escape_string($db, $_POST["minstock"]);
	$numpart = mysqli_real_escape_string($db, $_POST["numpart"]);
	$vpscost = mysqli_real_escape_string($db, $_POST["vpscost"]);
	$cost1 = mysqli_real_escape_string($db, $_POST["cost1"]);
	// $ref1 = $_POST["ref1"];
	$cost2 = mysqli_real_escape_string($db, $_POST["cost2"]);
	// $ref2 = $_POST["ref2"];
	$cost3 = mysqli_real_escape_string($db, $_POST["cost3"]);
	// $ref3 = $_POST["ref3"];
	$cost4 = mysqli_real_escape_string($db, $_POST["cost4"]);
	// $ref4 = $_POST["ref4"];

	//$esent1 = $_POST["esent"];

	$sql_update = "UPDATE items SET pname='$pname', refID='$refID', vpscost='$vpscost', minstock='$minstock', cost1='$cost1', numpart='$numpart', description='$description', cost2='$cost2', cost3='$cost3', cost4='$cost4' WHERE jobID='$jobID'";


	if(mysqli_query($db, $sql_update)){

		header("Location: itemDetail.php?id=$jobID");
	} else {
		echo 'query error: '. mysqli_error($db);
	}
		}

}

include "./local/topmenu_k.php";
include "./local/flow_d.php";

?>
<br>
<?php
$jobID = $_GET["id"];

$tbl_name="items";
$resultCh = $db->query("SELECT * FROM $tbl_name WHERE jobID='$jobID'");

while ($r = mysqli_fetch_array($resultCh))
{

	$pname = $r["pname"];
	$numpart = $r["numpart"];
	$prefID = $r["refID"];
	$vpscost = $r["vpscost"];
	$minstock = $r["minstock"];
	$esent = $r["esent"];
	$esent2 = $r["esent2"];
	$description = $r["description"];
	$cost1 = $r["cost1"];
	$ref1 = $r["ref1"];
	$cost2 = $r["cost2"];
	$ref2 = $r["ref2"];
	$cost3 = $r["cost3"];
	$ref3 = $r["ref3"];
	$cost4 = $r["cost4"];
	$ref4 = $r["ref4"];
	$style = $r["style"];
	$active = $r["active"];

}
?>
<form action="<?php $_SERVER['PHP_SELF']; ?>" method="post" name="update" enctype="multipart/form-data">

<section class="item-container">

  <div class="item-description">
		<label>Product Description</label>
		<p><textarea name="description" class="textDescription" ><?php echo htmlspecialchars($description) ?></textarea></p>
		<div class="error"><?php echo $errors['description']; ?></div>
  </div>

  <div class="item-box item-box1">

		<label>Product</label>
		<input type="text" name="name" value="<?php echo htmlspecialchars($pname) ?>">
		<div class="error"><?php echo $errors['name']; ?></div>

		<label>In Stock</label>
		<input type="text" name="numpart" value="<?php echo htmlspecialchars($numpart) ?>">
		<div class="error"><?php echo $errors['numpart']; ?></div>

		<label>Min stock</label>
		<input type="text" name="minstock" value="<?php echo htmlspecialchars($minstock) ?>">
		<div class="error"><?php echo $errors['minstock']; ?></div>

		<label>Item ID</label>
		<input type="text" name="ref" value="<?php echo htmlspecialchars($prefID) ?>">
		<div class="error"><?php echo $errors['ref']; ?></div>

  </div>

  <div class="item-box item-box2">
    <input class="btn" type="submit" name="submit" value="Update Item">
  </div>

  <div class="item-job">

		<label>Our Cost</label>
		<input type="text" name="vpscost" maxlength="10" size="10" value="<?php echo htmlspecialchars($vpscost) ?>">
		<div class="error"><?php echo $errors['vpscost']; ?></div>

		<label>Price 1</label>
		<input type="text" name="cost1" maxlength="10" size="10" value="<?php echo htmlspecialchars($cost1) ?>">
		<div class="error"><?php echo $errors['cost1']; ?></div>

		<label>Price 2</label>
		<input type="text" name="cost2" maxlength="10" size="10" value="<?php echo htmlspecialchars($cost2) ?>">
		<div class="error"><?php echo $errors['cost2']; ?></div>

		<label>Price 3</label>
		<input type="text" name="cost3" maxlength="10" size="10" value="<?php echo htmlspecialchars($cost3) ?>">
		<div class="error"><?php echo $errors['cost3']; ?></div>

		<label>Price 4</label>
		<input type="text" name="cost4" maxlength="10" size="10" value="<?php echo htmlspecialchars($cost4) ?>">
		<div class="error"><?php echo $errors['cost4']; ?></div>

  </div>

	</form>
</section>
<div class="drop"></div>

<?php include "./local/footer.html"; ?>
