<?php
include("../Assets/Connection/Connection.php");
session_start();
$selUser="select * from tbl_user u inner join tbl_place p on p.place_id=u.place_id inner join tbl_district d on d.district_id=p.district_id where user_id='".$_SESSION['uid']."' ";
$userResult=$Con->query($selUser);
$userData=$userResult->fetch_assoc();
?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<table width="200" border="1">
  <tr>
    <td colspan="2"><img src="../Assets/Files/User/Photo/<?php echo $userData['user_photo']?>"/></td>
  </tr>
  <tr>
    <td>Name</td>
    <td><?php echo $userData['user_name']?></td>
  </tr>
  <tr>
    <td>Email</td>
    <td></td>
  </tr>
  <tr>
    <td>Contact</td>
    <td></td>
  </tr>
  <tr>
    <td>Address</td>
    <td></td>
  </tr>
  <tr>
    <td>District</td>
    <td></td>
  </tr>
  <tr>
    <td>Place</td>
    <td></td>
  </tr>
  <tr>
    <td colspan="2"><a href="#">EditProfileChangePassword</a></td>
  </tr>
</table>
</body>
</html>