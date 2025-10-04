<?php
include "dbconnect.php";
include "./local/topmenu_k.php";
include "./local/flow_d.php";

$pageReturn = "itemDetail";

$jobID = $_GET["id"];

$tbl_name="items";
$resultCh = $db->query("SELECT * FROM $tbl_name WHERE jobID='$jobID'");

while ($r = mysqli_fetch_array($resultCh))
{

$pname = $r["pname"];
$numpart = $r["numpart"];
$refID = $r["refID"];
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



  <table class="thisTable">

    <tr class="thisHeader">
      <td><div><?php echo "$st0"; ?></div></td>
      <td class="parts"><div><?php echo "$st1"; ?></div></td>
      <td class="parts"><div><?php echo "$st6"; ?></div></td>
      <td><div><?php echo "$st2"; ?></div></td>
      <td><div><?php echo "$st9"; ?></div></td>
    </tr>
<?php
    echo " <tr class='thisProduct'>
            <td align=center><a href='itemDetail.php?id=$jobID'>$pname</a></td>
            <td class='parts'>$numpart</td>
            <td class='parts'>$minstock</td>
             "; ?>

    <td><form action="./local/changeNum.php" method="post" name="remove" enctype="multipart/form-data">
    <input type="hidden" name="pageReturn" value="<?php echo "$pageReturn"; ?>">
    <input type="hidden" name="jobID" value="<?php echo "$jobID"; ?>">
    <input type="hidden" name="numpart" value="<?php echo "$numpart"; ?>">
    <input type="hidden" name="esent" value="<?php echo "$esent"; ?>">
    <input type="text" name="lessnum" size="3"><input type="submit" value="remove" name="submit1"></form></td>

    <td><form action="./local/changeNum.php" method="post" name="add" enctype="multipart/form-data">
    <input type="hidden" name="pageReturn" value="<?php echo "$pageReturn"; ?>">
    <input type="hidden" name="jobID" value="<?php echo "$jobID"; ?>">
    <input type="hidden" name="numpart" value="<?php echo "$numpart"; ?>">
    <input type="hidden" name="esent" value="<?php echo "$esent"; ?>">
    <input type="text" name="addnum" size="3"><input type="submit" value="add" name="submit2"></form></td>

</table>


<section class="item-container">
  <div class="item-description">
    <h3>Product Description: <p><?php echo "$description"; ?></p></h3>
  </div>

  <div class="item-box item-box1">

    <h3>Product: <?php echo "$pname"; ?></h3>
    <h3>In Stock: <?php echo "$numpart"; ?></h3>
    <h3>Min Stock: <?php echo "$minstock"; ?></h3>
    <h3>Item Id: <?php echo "$refID"; ?></h3>
  </div>

  <div class="item-box item-box2">
    <a href="updateitemA.php?id=<?php echo "$jobID"; ?>" class="btn">Change Details</a>
  </div>

  <div class="item-job">
    <h3>Our Cost: £<?php echo "$vpscost"; ?></h3>
    <h3></h3>
    <h3></h3>
    <h3>Price 1: £<?php echo "$cost1"; ?></h3>
    <h3>Profit on 1: £<?php echo "%"; ?></h3>
    <h3>Ref 1: <?php echo "$ref1"; ?></h3>
    <h3>Price 2: <?php echo "$cost2"; ?></h3>
    <h3>Profit on 2: £<?php echo "%"; ?></h3>
		<h3>Ref 2: <?php echo "$ref2"; ?></h3>
    <h3>Price 3: £<?php echo "$cost3"; ?></h3>
    <h3>Profit on 3: £<?php echo "%"; ?></h3>
    <h3>ref 3: <?php echo "$ref3"; ?></h3>
		<h3>Price 4: £<?php echo "$cost4"; ?></h3>
    <h3>Profit on 4: £<?php echo "%"; ?></h3>
		<h3>Ref 4: <?php echo "$ref4"; ?></h3>

  </div>

</section>
<div class="drop"></div>

  <?php  include "./local/footer.html";  ?>
