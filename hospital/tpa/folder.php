<?php
session_start();
if(!isset($_SESSION['name']))
{
//header("location:index.php");	
}



?>
<!DOCTYPE html>
<html lang="en">
  
<head>
    <meta charset="utf-8">
    <title>Simple Consultant</title>
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="apple-mobile-web-app-capable" content="yes">    
    
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/bootstrap-responsive.min.css" rel="stylesheet">
    
    <link href="http://fonts.googleapis.com/css?family=Open+Sans:400italic,600italic,400,600" rel="stylesheet">
    <link href="css/font-awesome.css" rel="stylesheet">
    
    <link href="css/style.css" rel="stylesheet">
<link rel="stylesheet" href="css/popup.css" media="all">
<link rel="stylesheet" href="css/mycss.css" media="all">
   <style>
   .custom-file-input::-webkit-file-upload-button {
  visibility: hidden;
}
.custom-file-input::before {
  content: 'Select some files';
  display: inline-block;
  background: -webkit-linear-gradient(top, #f9f9f9, #e3e3e3);
  border: 1px solid #999;
  border-radius: 3px;
  padding: 5px 8px;
  outline: none;
  white-space: nowrap;
  -webkit-user-select: none;
  cursor: pointer;
  text-shadow: 1px 1px #fff;
  font-weight: 700;
  font-size: 10pt;
}
.custom-file-input:hover::before {
  border-color: black;
}
.custom-file-input:active::before {
  background: -webkit-linear-gradient(top, #e3e3e3, #f9f9f9);
}
   </style>
<!--Now Code Goes For Popup Javascript-->

<script type="text/javascript">
//Image Hover
jQuery(document).ready(function(){
jQuery(function() {
	jQuery('ul.da-thumbs > li').hoverdir();
});
});
</script>
<link href="css/magnific-popup.css" rel="stylesheet" type="text/css">
<script>
$(document).ready(function() {
	$('.popup-with-zoom-anim').magnificPopup({
type: 'inline',
fixedContentPos: false,
fixedBgPos: true,
overflowY: 'auto',
closeBtnInside: true,
preloader: false,
midClick: true,
removalDelay: 300,
mainClass: 'my-mfp-zoom-in'
});
});
</script>
<!--nav-->
<script>
$(function() {
var pull = $('#pull');
	menu = $('nav ul');
	menuHeight	= menu.height();

$(pull).on('click', function(e) {
	e.preventDefault();
	menu.slideToggle();
});

$(window).resize(function(){
var w = $(window).width();
if(w > 320 && menu.is(':hidden')) {
menu.removeAttr('style');
}
    });
});
</script>

  </head>

<body>

<?php require "includes/header.php"; ?>
<?php require "includes/menu.php"; ?>
 
<!--Code for Insert-->   
<?php
require "includes/DB_Functions.php";
?>







<div class="main">
	
	<div class="main-inner">

	    <div class="container">
	
	      <div class="row">
	      	
	      	<div class="span12">      
	      
	      <div class="widget ">
	      	
	      	<div class="widget-header">
	      <i class="icon-user"></i>
	      <h3>TPA Authorised Files</h3>
      
	  </div> <!-- /widget-header -->
	
	<div class="widget-content">
    <table class="table table-bordered table-striped">
    <tr><!--<td>Sender </td>-->
    <td>Receiver</td>
    <td>File</td> <td>Data & Time</td>
    <td>Status</td><td>Action</td></tr>
<?php
require "includes/connection.php"; 
$stmt = $db->prepare("SELECT * FROM receivers_server");
$stmt->execute();
while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
	$sender_id=$row['file_sharing_id'];$fileid=$row['id'];
	$receiver_id=$row['receiver_id'];
	$file_id=$row['file_id'];
	$status=$row['status'];$dt=$row['dtt'];
?>
<tr>
<!--<td><?php $stmt1 = $db->prepare("SELECT * FROM register_user where ID='$sender_id'");
$stmt1->execute();
while($row1 = $stmt1->fetch(PDO::FETCH_ASSOC)) {
	echo $row1['Staff_Name']; 
}

?></td>-->
<td><?php $stmt1 = $db->prepare("SELECT * FROM register_user where ID='$receiver_id'");
$stmt1->execute();
while($row1 = $stmt1->fetch(PDO::FETCH_ASSOC)) {
	echo $row1['Staff_Name']; echo $row1['Staff_Surname'];
}

?></td>
<td><?php

$id=$file_id;

$stmt1 = $db->prepare("SELECT * FROM folder_content where ID='$id'");
$stmt1->execute();
if($stmt1->rowCount()==0)
{
echo "There is No Content in this Folder. Upload Now!!"; }
while($row1 = $stmt1->fetch(PDO::FETCH_ASSOC)) { $Folder_ID=$row1['Folder_ID'];
?>


<?php
$stmt2 = $db->prepare("SELECT * FROM folder where ID='$Folder_ID'");
$stmt2->execute();
while($row2 = $stmt2->fetch(PDO::FETCH_ASSOC)) {
$folder_name=$row2['folder'];
}
?>
<div style="float:left">
<a  href="../dms/<?php echo $folder_name; ?>/<?php echo $row1['content'] ?>" style="color:black" download> <img src="images/images.png"><br>

<?php
$file_name=$row1['content'];
$result_explode = explode('-', $file_name);
echo "<center>".substr($result_explode[1],0,30)."</center>";
echo "</a>";
echo "<center></center>";
echo "</div>";

}

?>
</td><td><?php echo $dt; ?></td>
<td><?php if($status==0){echo "Unauthorised By TPA";}else{ echo "Authorised By TPA";  }  ?></td>


<td>
<?php if($status==0){
	?>
    <a class="btn btn-primary" href="folder.php?autid=<?php echo $fileid; ?>">Authorised</a>
    <?php
	}else{ ?>
    <button class="btn btn-primary" disabled>
    Already Authorised</button>
    
    <?php }  ?>

</td>
</tr>



<?php } ?>
 
               
         
</div>
</div> <!-- /widget-content -->

</div> <!-- /widget -->
	      
    </div> <!-- /span8 -->
</div> <!-- /row -->
</div> <!-- /container -->
</div> <!-- /main-inner -->
</div> <!-- /main -->

<script src="js/jquery-1.7.2.min.js"></script>
	
<script src="js/bootstrap.js"></script>
<script src="js/base.js"></script>


  </body>

</html>
<?php 
if(isset($_GET['autid'])){
	
	$db = new PDO('mysql:host=localhost;dbname=secure_cloud1;charset=utf8', 'root', '');
	$authid=$_GET['autid'];
$sql = $db->prepare("UPDATE receivers_server SET status='1' where id='$authid'");

$sql->execute();
if($sql->rowCount()==1)
{

echo "<script>alert('Status Updated');window.location.href='folder.php';</script>";
}
else
{
return 0;
}





	
	}



?>