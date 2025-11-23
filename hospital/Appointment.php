<center><h1><?php
session_start();
if(!isset($_SESSION['name']))
{
//header("location:index.php");	
}

	


?></h1></center>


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

<?php

?>





<a href="#x" class="overlay" id="create"></a>
<div class="popup">

<h2>My Profile</h2>

<img src="images/images.jpg">
<form action="folder.php" method="POST">
<input type="text" name="folder" placeholder="Folder Name" required>
<input type="submit"class="btn btn-primary" value="Create">
</form>

<a class="close" href="#close"></a>
</div>
</div>


<?php if(isset($_GET['id'])){ ?>
<a href="#x" class="overlay" id="rename"></a>
<div class="popup"><center>
<h2>Delete a Folder</h2>
<img src="images/images.jpg">
<?php
require "includes/connection.php";
$ids=base64_decode($_GET['id']);

$stmt = $db->prepare("SELECT * FROM  folder where ID='$ids'");
$stmt->execute();
while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
$folder=$row['folder'];
$idss=$row['ID'];	
}
?><br>

<?php if(isset($folder)){ echo $folder; } ?>
<form action="folder.php" method="POST">

<input type="hidden" name="idss" value="<?php echo $idss; ?>">
<input type="submit"class="btn btn-danger" value="Delete">
</form></center>
<a class="close" href="#close"></a>
</div>
</div>
<?php } ?>


<div class="main">
  
  <div class="main-inner">

      <div class="container">
  
        <div class="row">
          
          <div class="span12">      
        
        <div class="widget ">
          
          <div class="widget-header">
        <i class="icon-user"></i>
        <h3>Hospital Profile</h3>
          <a href="dashboard.php"><span class="btn btn-primary" style="float:right; margin:5px;">Home</span> </a> <?php
require "includes/connection.php";  $userid=$_SESSION['userid'];
$stmt = $db->prepare("SELECT * FROM  patient_cases where hospital_id='$userid'");
$stmt->execute();
if($stmt->rowCount()!=0)
{
//echo "<span style='color:red;'>Please Update the Information. Some one Manipulate your Information on Server!</span> ";

}
?>    
    </div> <!-- /widget-header -->
  
  <div class="widget-content">
<?php
 $hospital_id=$_SESSION['userid']; 
 ?>
 <?php
$conn = new mysqli("localhost", "root", "", "healthrecord_sharing");



// Approve or Disapprove Logic
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = $_GET['id'];
    if ($action == "approve") {
        $conn->query("UPDATE appointment SET status = 'Approved' WHERE id = $id AND hospital_id = $hospital_id");
    } elseif ($action == "disapprove") {
        $reason=$_GET['reason'];
        $conn->query("UPDATE appointment SET status = 'Disapproved', reason = '$reason' WHERE id = $id AND hospital_id = $hospital_id");
       
    } echo "<script>window.location='Appointment.php';</script>";
    
    
}

// Fetch Appointments
$result = $conn->query("SELECT * FROM appointment WHERE hospital_id = $hospital_id ORDER BY ID DESC");
?>
  <table class="table table-bordered mt-3">
        <thead class="thead-dark">
            <tr>
                <th>Patient Name</th>
                <th>Contact</th>
                <th>Email</th>
                <th>Date</th>
                <th>Time</th>
                <th>Message</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?= htmlspecialchars($row['patient_name']) ?></td>
                    <td><?= htmlspecialchars($row['contact']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= $row['appointment_date'] ?></td>
                    <td><?= $row['appointment_time'] ?></td>
                    <td><?= htmlspecialchars($row['message']) ?></td>
                    <td><span class="badge 
                        <?= $row['status'] == 'Approved' ? 'badge-success' : ($row['status'] == 'Disapproved' ? 'badge-danger' : 'badge-warning') ?>">
                        <?= $row['status'] ?>
                    </span></td>
                    <td>
                        <?php if ($row['status'] == 'Pending') { ?>
                            <a href="?action=approve&id=<?= $row['id'] ?>" class="btn btn-success btn-sm">Approve</a><br><br>
                            <form action="" method="get">
                              <input type="hidden" name="action" value="disapprove">
                              <input type="hidden" name="id" value="<?= $row['id'] ?>">
                              <input type="text" name="reason" class="form-control"><br>

                            <input type="submit" class="btn btn-danger btn-sm" value="Disapprove">
                          </form>
                        <?php } else { ?>
                            <em>No action</em>
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>


 
               
         
</div>
</div> <!-- /widget-content -->

</div> <!-- /widget -->
        
</div> <!-- /main-inner -->
</div> <!-- /main -->

<script src="js/jquery-1.7.2.min.js"></script>
	
<script src="js/bootstrap.js"></script>
<script src="js/base.js"></script>


  </body>

</html>
<!--Now Code Goes For Popup Javascript-->
<?php if(isset($_GET['id'])){ 
	if($_GET['id']=="keys"){
		
		?>
	<script type="text/javascript">
    $(document).ready(function(){
        $("#myModal").modal('show');
    });
</script>

<?php }} ?>
<div id="myModal" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Your Key Details</h4>
            </div>
            <div class="modal-body">
               <?php
			   echo "Your Session ID is : ".$_SESSION['session_id'];echo "<br>";
		echo "Your Public Key  is : ".$_SESSION['private_key'];echo "<br>";
		echo "Your Private Key is : ".$_SESSION['public_key'];echo "<br>";
		
		echo '<a href="folder.php" class="btn btn-primary">Enter Website</a>';
		?>
            </div>
        </div>
    </div>
</div>