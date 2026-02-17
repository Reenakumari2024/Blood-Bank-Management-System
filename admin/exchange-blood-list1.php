<?php
include('connection.php');
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Donor Registration</title>
    <link rel="stylesheet" type="text/css" href="css/Style.css" >
    <style type="text/css">
      td{
        width:700px;
        height:30px;
      }
    </style>
</head>
<body>
<div id="full">
<div id="inner_full">
<div id="header">
    <p id="bbms">Blood Bank Management System</p>
</div>
 <br>
    <?php
     $un=$_SESSION['un'];
     if(!$un)
     {
        header:"Location:index.php";
     }
    ?>
    <h1> Exchange Blood Donor List</h1><br>
<div id="form">
    
   <table>
    <tr>
        <td><center><b>Name</b></center></td>
        <td><center><b> Father's Name</b></center></td>
        <td><center><b>Address</b></center></td>
        <td><center><b>City</b></center></td>
        <td><center><b>Age</b></center></td>
        <td><center><b>Blood Group</b></center></td>
        <td><center><b> Exchange Blood Group</b></center></td>
        <td><center><b>E-mail</b></center></td>
        <td><center><b>Mobile Number</b></center></td>
    </tr>
    <?php
     $q=$db->query("SELECT * FROM exchange_b");
     while($r1=$q->fetch(PDO::FETCH_OBJ))
    {
        ?>
        <tr>
        <td><center><?= $r1->name; ?></center></td>
        <td><center><?= $r1->fname; ?></center></td>
        <td><center><?= $r1->address; ?></center></td>
        <td><center><?= $r1->city; ?></center></td>
        <td><center><?= $r1->age; ?></center></td>
        <td><center><?= $r1->bgroup; ?></center></td>
        <td><center><?= $r1->ebgroup; ?></center></td>
        <td><center><?= $r1->email; ?></center></td>
        <td><center><?= $r1->mno; ?></center></td>
        </tr>
    <?php
    }
    ?>
   </table>
</div>
</div>
<div>
<button id="logout" align="center">
        <a href="logout.php">Logout</a>
    </button>
</div>
<div id="footer">
    <p id="dbsl">DONATE BLOOD,SAVE LIFE!!!</p>
</div>
</div>
</div>
</body>
</html>

