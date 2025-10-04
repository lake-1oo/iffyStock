

<table class="thisTable">

  <tr class="thisHeader">
    <td><div><?php echo "$st0"; ?></div></td>
    <td class="parts"><div><?php echo "$st1"; ?></div></td>
    <td class="parts"><div><?php echo "$st6"; ?></div></td>
    <td><div><?php echo "$st2"; ?></div></td>
    <td><div><?php echo "$st9"; ?></div></td>
  </tr>

<?php

$color="1";

while ($r = mysqli_fetch_array($result))
  {

$jobID = $r['jobID'];
$pname = $r["pname"];
$numpart = $r["numpart"];
$minstock = $r["minstock"];
$esent = $r["esent"];
$esent2 = $r["esent2"];
$refID = $r["refID"];
$branch = $r["branch"];
$weston = $r["weston"];
$avon = $r["avon"];

if ($weston=="3")
		{	$weston='Weston';
			}	else {$weston='Docks';}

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
$popular = $r["popular"];


include "./local/emailing.php";



if(($color==1)&&($thisPage))
{
echo "<tr class='thisProduct'>
  <td><a href='itemDetail.php?id=$jobID'>$pname</a></td>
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

<tr>
  <td></td>
  <td class="parts  priceSize"><i><?php echo "Price A: $cost1"; ?></i></td>
  <td class="parts  priceSize"><i><?php echo "Price B: $cost2"; ?></i></td>
  <td class="parts  priceSize"><i><?php echo "Price C: $cost3"; ?></i></td>
  <td class="parts  priceSize"><i><?php echo "Price D: $cost4"; ?></i></td>
</tr>

<tr>
  <td></td>
  <td class="parts remove"><i><?php echo "$ref1"; ?></i></td>
  <td class="parts remove"><i><?php echo "$ref2"; ?></i></td>
  <td class="parts remove"><i><?php echo "$ref3"; ?></i></td>
  <td class="parts remove"><i><?php echo "$ref4"; ?></i></td>
</tr>

<?php

  $color="2";

    }
    elseif (($color==2)&&($thisPage))
    {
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


<tr>
  <td></td>
  <td class="parts priceSize"><i><?php echo "Price A: $cost1"; ?></i></td>
  <td class="parts priceSize"><i><?php echo "Price B: $cost2"; ?></i></td>
  <td class="parts priceSize"><i><?php echo "Price C: $cost3"; ?></i></td>
  <td class="parts priceSize"><i><?php echo "Price D: $cost4"; ?></i></td>
</tr>
<tr>
  <td></td>
  <td class="parts remove"><i><?php echo "$ref1"; ?></i></td>
  <td class="parts remove"><i><?php echo "$ref2"; ?></i></td>
  <td class="parts remove"><i><?php echo "$ref3"; ?></i></td>
  <td class="parts remove"><i><?php echo "$ref4"; ?></i></td>
</tr>

<?php
$color="1";
      }
    }

    if ($color==2)
      {
          $color="1";
    }
?>

</table>

<?php include 'footer.html'; ?>
