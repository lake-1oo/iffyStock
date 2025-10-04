<?php
//error_reporting(E_ERROR);

include "./local/topmenu_k.php";
include "./css/style.css";
include "./local/flow_d.php";
include "./local/changeNum.php";
?>

<!-- <link type="text/css" rel="stylesheet" href="search.css"> -->
<?php
	$tbl_name="items";
	 $result= $db->query("SELECT * FROM $tbl_name ORDER BY pname");
	//$result = mysql_query($sql);
?>

<table width="95%" align="center" border="1" cellpadding="1" cellspacing="1" bordercolor="#FFCC00">

  <tr>
    <td  valign="top" align="left">


	<table width="100%" border="0" align="center" cellpadding="1" cellspacing="1">
		<tr height="30">
                  <td colspan="6" height="30"><div align="center">
                                    <div align="center" class="style1"><u>Total Holding Cost Of Stock</u></div>
                                  </div>                                    </td>
  </tr>

  <tr align="right" bgcolor="#1360D2" height="10">
<?php

$totals1 = array();
//while($r = mysqli_fetch_array($result))
while ($r = $result->fetch(PDO::FETCH_BOTH))
		{

$numpart1 = $r["numpart"];
$vpscost = $r["vpscost"];

$total = number_format($numpart1 * $vpscost,2);

$totals1[] = "$total";

		}

$totals2 = array_sum($totals1);
$totals3 = number_format($totals2,2);

?>

						<td ><div align="center" class="style11"></div></td>
						<td ><div align="center" class="style11"></div></td>
						<td ><div align="center" class="style11"></div></td>
						<td ><div align="center" class="style11"></div></td>
						<td ><div align="center" class="style11"><?php echo "$totals3"; ?></div></td>


  </tr>
  <tr height="10">
     <td colspan="5"></td>
  </tr>
                       <tr align="center" valign="middle" bgcolor="#1360D2" height="30">
						<td ><div align="center" class="style11">Product</div></td>
						<td ><div align="center" class="style11"><?php echo "$st1"; ?></div></td>
						<td ><div align="center" class="style11"><?php echo "$st6"; ?></div></td>
						<td ><div align="center" class="style11"><?php echo "$st3"; ?></div></td>
						<td ><div align="center" class="style11"><?php echo "$st5"; ?></div></td>




  </tr>
<?php
$tbl_name="items";
$result= $db->query("SELECT * FROM $tbl_name ORDER BY pname");
	//$result = mysql_query($sql);
?>
	<?php
		$color="1";

		//while($r = mysql_fetch_array($result))
		   while ($r = $result->fetch(PDO::FETCH_OBJ))
		{

// $jobID = $r['jobID'];
// $pname = $r["pname"];
// $numpart1 = $r["numpart"];
// $minstock = $r["minstock"];
// $refID = $r["refID"];

$jobID = $r->jobID;
$pname = $r->pname;
$numpart = $r->numpart;
$minstock = $r->minstock;
$refID = $r->refID;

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

// $description = $r->description;
// $cost1 = $r->cost1;
// $ref1 = $r->ref1;
// $cost2 = $r->cost2;
// $ref2 = $r->ref2;
// $cost3 = $r->cost3;
// $ref3 = $r->ref3;
// $cost4 = $r->cost4;
// $ref4 = $r->ref4;
// $style = $r->style;
// $active = $r->active;

$total = number_format($numpart1 * $vpscost,2);

$vpscost = $r["vpscost"];

$numremove = '0';


$tprofit=($cost1 - $vpscost);
//$tper=round(($tprofit / $vpscost)* 100);
$mitprofit=number_format($cost2 - $vpscost,2);
//$mper=round(($mitprofit / $vpscost)* 100);
$msprofit=number_format($cost3 - $vpscost,2);
//$msper=round(($msprofit / $vpscost)* 100);
$hprofit=number_format($cost4 - $vpscost,2);
//$hper=round(($hprofit / $vpscost)* 100);


							if(($color==1)&&($active >'0'))
							 {

								echo "<tr bgcolor=#99cc66 onmouseover=\"this.className='hover';\" onmouseout=\"this.className='normal';\">
								<td align=center ><a href='updateitemA.php?id=$jobID'><b>$pname</b></td>
                                                                <td align=center><b>$numpart1</b></td>
								<td align=center><b>$minstock</b></td>
                                                                <td align=center><b>$vpscost</b></td>
								<td align=center><b>$total</b></td>"; ?>


<tr bgcolor=#99cc66>
    <td></td>
    <td align="center"><i><?php echo "Price A: $cost1"; ?></i></td>
    <td align="center"><i><?php echo "Price B: $cost2"; ?></i></td>
    <td align="center"><i><?php echo "Price C: $cost3"; ?></i></td>
    <td align="center"><i><?php echo "Price D: $cost4"; ?></i></td>
</tr>
<tr bgcolor=#99cc66>
    <td></td>
    <td align="center"><i><?php echo "profit: $tprofit"; ?></i></td>
    <td align="center"><i><?php echo "profit: $mitprofit"; ?></i></td>
    <td align="center"><i><?php echo "profit: $msprofit"; ?></i></td>
    <td align="center"><i><?php echo "profit: $hprofit"; ?></i></td>
</tr>
<tr bgcolor=#99cc66>
    <td></td>
    <td align="center"><i><?php echo "$tper %"; ?></i></td>
    <td align="center"><i><?php echo "$mper %"; ?></i></td>
    <td align="center"><i><?php echo "$msper %"; ?></i></td>
    <td align="center"><i><?php echo "$hper %"; ?></i></td>
</tr>

					<tr height="15">
					<td colspan="6">
							   <?php echo "</a></tr>";
								  $color="2";

							}
							elseif (($color==2)&&($active >'0'))
							{
								echo "<tr bgcolor=#addfff onmouseover=\"this.className='hover';\" onmouseout=\"this.className='normal';\">
								<td align=center ><a href='updateitemA.php?id=$jobID'><b>$pname</b></td>
                                                                <td align=center><b>$numpart1</b></td>
								<td align=center><b>$minstock</b></td>
                                                                <td align=center><b>$vpscost</b></td>
								<td align=center><b>$total</b></td>"; ?>


<tr bgcolor=#addfff>
    <td></td>
    <td align="center"><i><?php echo "Price A: $cost1"; ?></i></td>
    <td align="center"><i><?php echo "Price B: $cost2"; ?></i></td>
    <td align="center"><i><?php echo "Price C: $cost3"; ?></i></td>
    <td align="center"><i><?php echo "Price D: $cost4"; ?></i></td>
</tr>
<tr bgcolor=#addfff>
    <td></td>
    <td align="center"><i><?php echo "profit: $tprofit"; ?></i></td>
    <td align="center"><i><?php echo "profit: $mitprofit"; ?></i></td>
    <td align="center"><i><?php echo "profit: $msprofit"; ?></i></td>
    <td align="center"><i><?php echo "profit: $hprofit"; ?></i></td>
</tr>
<tr bgcolor=#addfff>
    <td></td>
    <td align="center"><i><?php echo "$tper %"; ?></i></td>
    <td align="center"><i><?php echo "$mper %"; ?></i></td>
    <td align="center"><i><?php echo "$msper %"; ?></i></td>
    <td align="center"><i><?php echo "$hper %"; ?></i></td>
</tr>

                                        <tr height="15">
					<td colspan="6">
							    <?php echo "</a></tr>";
								  $color="1";
							}
//change to colour 1

							}
							if ($color==2)
							{
								  $color="1";
							}
?>

<tr height="15">
     <td colspan="6">
	</td>
</tr>

</table>
</table>
