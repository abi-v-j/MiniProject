<?php
include("../Assets/Connection/Connection.php");

if(isset($_POST['btn_submit']))
{
	$district = $_POST['sel_district'];
	$place = $_POST['txt_place'];
	
	$insQry = "insert into tbl_place(place_name,district_id)
	values('".$place."','".$district."')";
	
	if($Con -> query($insQry))
	{
		?>
        <script>
		alert("Inserted");
		</script>
        <?php
	}
	
}
?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Place</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>District</td>
      <td><label for="sel_district"></label>
        <select name="sel_district" id="sel_district">
          <option value="">--Select District--</option>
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
      <td><label for="txt_place"></label>
      <input type="text" name="txt_place" id="txt_place" /></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
    </tr>
  </table>
  <table width="200" border="1">
    <tr>
      <td>Sl No</td>
      <td>District</td>
      <td>Place</td>
      <td>Action</td>
    </tr>
     <?php
	$i=0;
	$SelQry = "select * from tbl_place p inner join tbl_district d on d.district_id=p.district_id";
	$result = $Con->query($SelQry);
	while($row=$result->fetch_assoc())
	{
		$i++;
	
	?>
    <tr>
      <td><?php echo $i; ?></td>
      <td><?php echo $row['district_name']; ?></td>
      <td><?php echo $row['place_name']; ?></td>
      <td>&nbsp;</td>
    </tr>
    <?php
	}
	?>
  </table>
</form>
</body>
</html>