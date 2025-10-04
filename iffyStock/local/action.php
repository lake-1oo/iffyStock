<?php
// require "seeID.php";
include "../dbconnect.php";

$output='';

if(isset($_POST['query'])){
  $search=$_POST['query'];
  $stmt=$db->prepare("SELECT * FROM items WHERE pname LIKE CONCAT('%',?,'%')");
  $stmt->bind_param("s", $search);
}
else {
  // $stmt=$db->prepare("SELECT * FROM jobinfo");
  $output="Please Enter Text!";
  echo $output;
}

$stmt->execute();
$result=$stmt->get_result();

if ($result->num_rows>0) {
  $output ="<thead>
              <tr class='searchHeader'>
                <th><div>Name</div></th>
              </tr>
            </thead>";

          while($row=$result->fetch_assoc()){

            $jobID = $row['jobID'];

            $output .="
            <tr class='searchItem'>
              <td><a href=itemDetail.php?id=$jobID>".$row['pname']."</a></td>
            </tr>";
          }
        $output .="</tbody>";
        echo $output;
      }
      else {
        echo "<h3>No Result Found!</h3>";
      }
 ?>
