 <?php
 include("../Connection/Connection.php");
 ?>
 
 <option>--Select Place--</option>
             <?php
		  $districtSel="select * from tbl_place where district_id='".$_GET['did']."' ";
		  $disResult=$Con->query($districtSel);
		  while($disRow=$disResult->fetch_assoc())
		  {
		  ?>
          <option value="<?php echo $disRow['place_id']?>"><?php echo $disRow['place_name']?></option>
          
          <?php
		  }
		  ?>