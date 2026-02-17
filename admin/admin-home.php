<?php
include('connection.php');
session_start();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" type="text/css" href="css/style.css" >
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
    <h1>Welcome Admin</h1><br><br>
</div>

<centre><ul >
<li><a href="donor-red.php">Donor Registration</a></li>
<li><a href="donor-list.php">Donor List</a></li>
<li><a href="stock.php">Stock Blood List</a></li>
</ul><br><br><br>
<ul>
<li><a href="out-stock-blood-list.php">Out Stock Blood List</a></li>
<li><a href="exchange-blood list.php">Exchange Blood Registration</a></li>
<li><a href="exchange-blood list1.php">Exchange Blood List</a></li>
</ul></centre>

<div>
    <br><br><br>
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

