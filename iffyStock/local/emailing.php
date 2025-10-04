<?php

if ($esent2=="0")
		{$towho='action@gmx.co.uk';}
	elseif ($esent2=="1")
			{$towho='action@gmx.co.uk';}
		elseif ($esent2=="2")
			{$towho='action@gmx.co.uk';}
			else
				{$towho='action@gmx.co.uk';}

$to = "$towho";

// The Subject
$subject = "1oo8oo1 Stock Level";
// The message
$message = "The stock level for '$pname' is '$numpart' which is equal to or below the minimun stock level of '$minstock' please re-order.
Please do not reply to this message as I am a php server and not a human!";
// In case any of our lines are larger than 70 characters, use wordwrap()
$message = wordwrap($message, 70);

$headers = "From: inkk@gmx.com";
//echo "$esent";
// Send email if stock equal to or less than min
if ((("$numpart") <= ("$minstock"))&&($mailThisPage)&&("$esent"==0)) {
mail( $to, $subject, $message, $headers);
//update esent = 1
$esent1 = 1;
$sql_updat = "UPDATE items SET esent='$esent1' WHERE jobID='$jobID'";
	$r1= mysqli_query($db, $sql_updat);
}
//have sent email keep esent as 1 dont resend
elseif ((("$numpart") <= ("$minstock"))&&($mailThisPage)&&("$esent"==1)) {
//update esent = 1
$esent1 = 1;
}
//reset esent to 0 as stock is above min
elseif ((("$numpart") > ("$minstock"))&&($mailThisPage)&&("$esent"==1)) {
//update esent = 0
$esent1 = 0;
}
//reset esent to 0 as stock is above min
elseif ((("$numpart") > ("$minstock"))&&($mailThisPage)&&("$esent"==0)) {
//update esent = 0
$esent1 = 0;
}
else
{
//update esent = 0
$esent1 = 0;
}
$esent="$esent1";
?>
