<html>
<head>
<title>Staff Only Login</title>
<style type="text/css">
  .bold_right {font-weight: bold; text-align: right;}
  .gray_banner { font-weight: bold; color: white;
                 background-color: gray;
                 text-align: center; font-size: 3em;}
  .bold_large {font-size: 1.1em; font-weight: bold;}
</style>
</head>
<body style="margin: 0">
<table border="0" cellpadding="5" cellspacing="0">
   <tr><td colspan="3" class="gray_banner">
        Staff Only</td></tr>
   <tr><td width="33%" valign="top" class="bold_large">
         Are you allowed here?
         <!-- form for Member login -->
         <form action="index.php" method="POST">
         <p><table border="0">
<?php                                                  #30
            if (isset($message))
            {
               echo "<tr><td style='color: red'
                 colspan='2' >$message <br /></td></tr>";
            }
?>
           <tr><td class="bold_right">Username</td>
               <td><input type="text" name="fusername"
                      size="20" maxsize="20"></td></tr>
           <tr><td class="bold_right">Password</td>
               <td><input type="password" name="fpassword"
                      size="20" maxsize="20"></td></tr>
                <input type="hidden" name="do"
                                     value="login">
           <tr><td style="text-align: center" colspan="2">
                <br /><input type="submit" name="log"
                             value="Enter"></td></tr>
         </table>
         </form>
       </td>


   <tr><td colspan="3"
           style="background-color: gray">&nbsp;</td></tr>
</table>

</body></html>
