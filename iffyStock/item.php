<?php

include "dbconnect.php";

include "./local/topmenu_k.php";

echo"
  <header class='search-container'>
    <div><h1>Search For Item</h1></div>

      <section>
        <div>
          <input type='text' name='search' id='search_text' placeholder='Product Name'>
        </div>
      </section>
  </header>
";?>

<table id="table-data" class="search-container">

</table><br>


<script type="text/javascript">
  $(document).ready(function(){
    $("#search_text").keyup(function(){
      var search = $(this).val();
      $.ajax({
        url:'./local/action.php',
        method:'post',
        data:{query:search},
        success:function(response){
          $("#table-data").html(response);
        }
      });
    });
  });
</script>

<?php
  // include "./local/end_table.html";
  include "./local/footer.html";

  ?>
