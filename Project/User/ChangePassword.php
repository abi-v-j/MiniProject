<?php
include("../Assets/Connection/Connection.php");
session_start();
$selUser="select * from tbl_user  where user_id='".$_SESSION['uid']."' ";
$userResult=$Con->query($selUser);
$userData=$userResult->fetch_assoc();
$userPass = $userData['user_password'];

if(isset($_POST['']))
{
	$currentPass = $_POST['txt_oldpassword'];
	$newPass = $_POST['txt_newpassword'];
	$rePass = $_POST['txt_retypepassword'];
	
	
	if($userPass == $currentPass)
	{
		if($rePass == $newPass)
		{
			$upQry="update tbl_user set user_password='".$newPass."' where user_id='".$_SESSION['uid']."' ";
			if($Con->query($upQry))
			{
				?>
				<script>
                alert("Password Updated");
                window.location="../Guest/Login.php";
                </script>
                <?php
			}
			else
			{
				?>
				<script>
                alert("Password Mismatch");
                window.location="ChangePassword.php";
                </script>
                <?php
			}
		}
		
	}
	else
	{
		?>
        <script>
		alert("Invalid Password");
		window.location="ChangePassword.php";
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
      <td>Current Password</td>
      <td><label for="txt_oldpassword"></label>
      <input type="text" name="txt_oldpassword" id="txt_oldpassword" /></td>
    </tr>
    <tr>
      <td>New Password</td>
      <td><label for="txt_newpassword"></label>
      <input type="text" name="txt_newpassword" id="txt_newpassword" /></td>
    </tr>
    <tr>
      <td>Retype Password</td>
      <td><label for="txt_retypepassword"></label>
      <input type="text" name="txt_retypepassword" id="txt_retypepassword" /></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
    </tr>
  </table>
</form>
</body>
</html>