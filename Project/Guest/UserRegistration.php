<?php
include("../Assets/Connection/Connection.php");

if(isset($_POST['btn_submit']))
{
	$name = $_POST['txt_name'];
	$email = $_POST['txt_email'];
	$contact = $_POST['txt_contact'];
	$address = $_POST['txt_address'];
	$place = $_POST['sel_place'];
	$password = $_POST['txt_password'];
	
	$photo = $_FILES['file_photo']['name'];
	$temp = $_FILES['file_photo']['tmp_name'];
	move_uploaded_file($temp,'../Assets/Files/User/Photo/'.$photo);
	
	
	$InsQry ="insert into tbl_user(user_name,user_email,user_contact,user_address,user_photo,user_password,place_id)values('".$name."','".$email."','".$contact."','".$address."','".$photo."','".$password."','".$place."')";
	
	if($Con->query($InsQry))
	{
		?>
        <script>
		alert("Registered SuccessFully");
		</script>
        <?php
	}
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>User Registration</title>
</head>

<body>
<form action="" method="post" enctype="multipart/form-data" name="form1" id="form1">
  <div align="center">
    <table width="200" border="1">
      <tr>
        <td>Name</td>
        <td><label for="txt_name"></label>
        <input type="text" name="txt_name" id="txt_name" /></td>
      </tr>
      <tr>
        <td>Email</td>
        <td><label for="txt_email"></label>
        <input type="email" name="txt_email" id="txt_email" /></td>
      </tr>
      <tr>
        <td>Contact</td>
        <td><label for="txt_contact"></label>
        <input type="text" name="txt_contact" id="txt_contact" /></td>
      </tr>
      <tr>
        <td>Address</td>
        <td><label for="txt_address"></label>
        <textarea name="txt_address" id="txt_address" cols="45" rows="5"></textarea></td>
      </tr>
      <tr>
        <td>District</td>
        <td><label for="sel_district"></label>
          <select name="sel_district" id="sel_district" onChange="getPlace(this.value)">
            <option>--Select District--</option>
             <?php
		  $districtSel="select * from tbl_district";
		  $disResult=$Con->query($districtSel);
		  while($disRow=$disResult->fetch_assoc())
		  {
		  ?>
          <option value="<?php echo $disRow['district_id']?>"><?php echo $disRow['district_name']?></option>
          
          <?php
		  }
		  ?>
        </select></td>
      </tr>
      <tr>
        <td>Place</td>
        <td><label for="sel_place"></label>
          <select name="sel_place" id="sel_place">
           
           
        </select></td>
      </tr>
      <tr>
        <td>Photo</td>
        <td><label for="file_photo"></label>
        <input type="file" name="file_photo" id="file_photo" /></td>
      </tr>
      <tr>
        <td>Password</td>
        <td><label for="txt_password"></label>
        <input type="password" name="txt_password" id="txt_password" /></td>
      </tr>
      <tr>
        <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" /> <input type="reset" name="btn_cancel" id="btn_cancel" value="Cancel" /></td>
      </tr>
    </table>
  </div>
</form>
</body>
</html>

<script src="../Assets/JQ/jQuery.js"></script> 


<script>
    function getPlace(did) 
    {

        $.ajax({
        url:"../Assets/AjaxPages/AjaxPlace.php?did="+did,
        success: function(html){
            $("#sel_place").html(html);
        }
        });
    }
</script>