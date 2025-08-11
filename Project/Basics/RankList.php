<?php
$name="";
$gender="";
$department="";
$total="";
$per="";
$grade="";
if(isset($_POST["btn_submit"]))
{
	$fname = $_POST["txt_fname"];
	$lname = $_POST["txt_lname"];
	$name = $fname." ".$lname;
	$gender = $_POST["radio"];
	$department = $_POST["sel_department"];
	$m1 = $_POST["txt_mark1"];
	$m2 = $_POST["txt_mark2"];
	$m3 = $_POST["txt_mark3"];
	$total = $m1 + $m2 + $m3;
	$per = ($total/100)*100;
	if($per >= 90)
	{
		$grade = "A";
	}
	else if(($per >= 80) and ($per < 90))
	{
		$grade = "B";
	}
	else if(($per >= 70) and ($per < 80))
	{
		$grade = "C";
	}
	else if(($per >= 60) and ($per < 70))
	{
		$grade = "D";
	}
	else if(($per >= 50) and ($per < 60))
	{
		$grade = "E";
	}
	else
	{
		$grade = "Faild";
	}
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>First Name</td>
      <td><label for="txt_fname"></label>
      <input type="text" name="txt_fname" id="txt_fname" /></td>
    </tr>
    <tr>
      <td>Last Name</td>
      <td><label for="txt_lname"></label>
      <input type="text" name="txt_lname" id="txt_lname" /></td>
    </tr>
    <tr>
      <td>Gender</td>
      <td><input type="radio" name="radio" id="rd_gender" value="rd_gender" />
      <label for="rd_gender"></label>
      Male 
      <input type="radio" name="radio" id="rd_gender2" value="rd_gender" />
      <label for="rd_gender2"></label>
      Female</td>
    </tr>
    <tr>
      <td>Department</td>
      <td><label for="sel_department"></label>
        <select name="sel_department" id="sel_department">
          <option>--Select--</option>
          <option>Mca</option>
          <option>Bca</option>
          <option>Bsc</option>
      </select></td>
    </tr>
    <tr>
      <td>Mark 1</td>
      <td><label for="txt_mark1"></label>
      <input type="text" name="txt_mark1" id="txt_mark1" /></td>
    </tr>
    <tr>
      <td>Mark 2</td>
      <td><label for="txt_mark2"></label>
      <input type="text" name="txt_mark2" id="txt_mark2" /></td>
    </tr>
    <tr>
      <td>Mark 3</td>
      <td><label for="txt_mark3"></label>
      <input type="text" name="txt_mark3" id="txt_mark3" /></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
    </tr>
  </table>
  <p>&nbsp;</p>
</form>
<table width="200" border="1">
  <tr>
    <td>Name</td>
    <td><?php echo $name; ?></td>
  </tr>
  <tr>
    <td>Gender</td>
    <td><?php echo $gender; ?></td>
  </tr>
  <tr>
    <td>Department</td>
    <td><?php echo $department; ?></td>
  </tr>
  <tr>
    <td>Total Mark</td>
    <td><?php echo $total; ?></td>
  </tr>
  <tr>
    <td>Percentage</td>
    <td><?php echo $per; ?></td>
  </tr>
  <tr>
    <td>Grade</td>
    <td><?php echo $grade; ?></td>
  </tr>
</table>
<p>&nbsp;</p>
</body>
</html>