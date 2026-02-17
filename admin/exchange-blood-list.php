<?php
include('connection.php');
session_start();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <title>Exchange Blood Donor Registration</title>
    <link rel="stylesheet" type="text/css" href="css/Style.css" >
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
    <h1>Exchange Blood Donor Registration</h1>
<div id="form">
    <form action="" method="post">
<table>
  <tr>
     <td width="200px" height="50px">Enter Name</td>
     <td width="200px" height="50px"><input type="text" name="name" placeholder="Enter Name"></td>
     <td width="200px" height="50px">Enter Father's Name</td>
     <td width="200px" height="50px"><input type="text" name="fname" placeholder="Enter Father's Name"></td>
  </tr>
  <tr>
     <td width="200px" height="50px">Enter Address</td>
     <td width="200px" height="50px"><textarea name="address"></textarea></td>
     <td width="200px" height="50px">Enter City</td>
     <td width="200px" height="50px"><input type="text" name="city" placeholder="Enter city"></td>
  </tr>
  <tr>
     <td width="200px" height="50px">Enter Age</td>
     <td width="200px" height="50px"><input type="int" name="age" placeholder="Enter Age"></td>
     <td width="200px" height="50px">Enter Email</td>
     <td width="200px" height="50px"><input type="text" name="email" placeholder="Enter Email"></td>
     
  </tr>
  <tr>
     
     <td width="200px" height="50px">Enter Mobile No</td>
     <td width="200px" height="50px"><input type="int" name="mno" placeholder="Enter Mobile No"></td>
  </tr>
  <tr>
     <td width="200px" height="50px">Select Blood Group</td>
     <td width="200px" height="50px">
        <select name="bgroup">
            <option>O+</option>
            <option>O-</option>
            <option>AB+</option>
            <option>AB-</option>
            <option>B-</option>
            <option>B+</option>
            <option>A+</option>
            <option>A-</option>

        </select>
     </td>
     <td width="200px" height="50px">Exchange Blood Group</td>
       <td width="200px" height="50px">
          <select name="ebgroup">
            <option>O+</option>
            <option>O-</option>
            <option>AB+</option>
            <option>AB-</option>
            <option>B-</option>
            <option>B+</option>
            <option>A+</option>
            <option>A-</option>

          </select>
      </td>
    </tr>
  <td><input type="submit" name="sub" value="Save"></td>
</table>
    </form>
    <?php
    if(isset($_POST['sub']))
    
        //Front End Data input
    $name=$_POST['name'];
    $fname=$_POST['fname'];
    $address=$_POST['address'];
    $city=$_POST['city'];
    $age=$_POST['age'];
    $bgroup=$_POST['bgroup'];
    $email=$_POST['email'];
    $mno=$_POST['mno'];
    $ebgroup=$_POST['ebgroup'];
  /*     //Front End Data input end

       //select and insert
    $q="select * from donor_registration where bgroup ='$bgroup'";
    $st=$db->query($q);
    
    $num_row=$st->fetch();
    $id=$num_row['id'];
    $name=$num_row['name'];
    $mno=$num_row['mno'];
    $bgroup=$num_row['bgroup'];
    $q1="Insert INTO out_stock_b (name,mno,bgroup) value (?,?,?)";
    
    $st1=$db->prepare($q1);
    $st1->execute([$name,$mno,$bgroup])
     //select and insert end */

     /*delete code
     $delete_q="delete from donor_registration where id='$id'";
     $st1=$db->prepare($delete_q);
     $st1->execute();
     //delete code end 

     /*exchange info insert */
    $q=$db->prepare("INSERT INTO exchange_b (name,fname,address,city,age,email,mno,bgroup,ebgroup)
    VALUES(:name,:fname,:address,:city,:age,:email,:mno,:bgroup,:ebgroup)");
    $q->bindValue('name',$name);
    $q->bindValue('fname',$fname);
    $q->bindValue('address',$address);
    $q->bindValue('city',$city);
    $q->bindValue('age',$age);
    $q->bindValue('email',$email);
    $q->bindValue('mno',$mno);
    $q->bindValue('bgroup',$bgroup);
    $q->bindValue('ebgroup',$ebgroup);
    if($q->execute())
    {
        echo"<script>alert('Registration Sucessfull)</script>";
    }
    else{
        echo "<script>alert('Registration Failed')</script>";
    }
    //exchange info end 
    

    
    ?>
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

