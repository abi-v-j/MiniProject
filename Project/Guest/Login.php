<?php
include("../Assets/Connection/Connection.php");
session_start();
if(isset($_POST['btn_login']))
{
	$email = $_POST['txt_email'];
	$password =$_POST['txt_password'];
	
	$selUser="select * from tbl_user where user_email='".$email."' and user_password='".$password."'";
	$resultUser=$Con->query($selUser);
	
	$selAdmin="select * from tbl_admin where admin_email='".$email."' and admin_password='".$password."'";
	
	$resultAdmin=$Con->query($selAdmin);
	
	if($userData=$resultUser->fetch_assoc())
	{
		$_SESSION['uid']=$userData['user_id'];
		header("location:../User/HomePage.php");
	}
	
	else if($adminData=$resultAdmin->fetch_assoc())
	{
		$_SESSION['aid']=$adminData['admin_id'];
		header("location:../Admin/HomePage.php");
	}
	else
	{
		?>
        <script>
		alert("Invalid Login");
		window.location="Login.php";
		</script>
        <?php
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
      <td>Email</td>
      <td><label for="txt_email"></label>
      <input type="text" name="txt_email" id="txt_email" /></td>
    </tr>
    <tr>
      <td>Password</td>
      <td><label for="txt_password"></label>
      <input type="text" name="txt_password" id="txt_password" /></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_login" id="btn_login" value="Login" /></td>
    </tr>
  </table>
</form>
</body>
</html>