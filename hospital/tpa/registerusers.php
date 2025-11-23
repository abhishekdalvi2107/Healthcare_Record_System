<?php
session_start();
if(isset($_SESSION['name']))
{
header("location:home.php");	
}
?>
<!DOCTYPE html>
<html lang="en">
  
<head>
    <meta charset="utf-8">
    <title>Secure cloud storage system using 
</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="apple-mobile-web-app-capable" content="yes"> 
<link href="css/bootstrap.min.css" rel="stylesheet" type="text/css" />
<link href="css/bootstrap-responsive.min.css" rel="stylesheet" type="text/css" />
<link href="css/font-awesome.css" rel="stylesheet">
    <link href="http://fonts.googleapis.com/css?family=Open+Sans:400italic,600italic,400,600" rel="stylesheet">
<link href="css/style.css" rel="stylesheet" type="text/css">
<link href="css/pages/signin.css" rel="stylesheet" type="text/css">
</head>
<body>
	
	<div class="navbar navbar-fixed-top">
	
	<div class="navbar-inner">
		
		<div class="container">
			
			<a class="btn btn-navbar" data-toggle="collapse" data-target=".nav-collapse">
				<span class="icon-bar"></span>
				<span class="icon-bar"></span>
				<span class="icon-bar"></span>
			</a>
			
			<a class="brand" href="index.html">
				Secure cloud storage system
	
			</a>		
			<a class="brand" href="index.php" style="float:right;">
				Login
	
			</a>
			<div class="nav-collapse">
				<ul class="nav pull-right">
					
					<li class="">						
						<a href="signup.html" class="">
							
						</a>
						
					</li>
					
					<li class="">						
						<a href="index.html" class="">
							
							
						</a>
						
					</li>
				</ul>
				
			</div><!--/.nav-collapse -->	
	
		</div> <!-- /container -->
		
	</div> <!-- /navbar-inner -->
	
</div> <!-- /navbar -->

<?php
require "includes/DB_Functions.php"; 
if(isset($_POST['username']) && isset($_POST['password'])){
$name=strip_tags($_POST['username']);
$password=strip_tags($_POST['password']); 
if($name=="admin" && $password=="admin2019")
	{
	$_SESSION['name']=$name;
	echo "<script>window.location='folder.php';</script>";
	}
	}
if(isset($_POST['username']) && isset($_POST['password']))
{
$name=strip_tags($_POST['username']);
$password=strip_tags($_POST['password']); 
$stmt = $db->prepare("SELECT * FROM register_staff WHERE Staff_Email='$name' AND Staff_Password='$password'");
$stmt->execute();
if($stmt->rowCount()==1)
{
$_SESSION['name']=$name;
echo "<script>window.location='web_authentic.php';</script>";
}
else
{
echo "<script>alert('Sorry You Have Enter Incorrect Email & Password');</script>"; 
}
}                    
?>

<div class="account-container">
	
	<div class="content clearfix">
		
		

<form method="POST" action="registerusers.php">
<fieldset>
<div class="control-group">
<label class="control-label" for="firstname"> Name</label>
<div class="controls">
<input type="text" class="span3" required id="firstname" value="" name="Staff_Name">
</div> <!-- /controls -->
</div> <!-- /control-group -->
<div class="control-group">
<label class="control-label" for="radiobtns"> Surname</label>
<div class="controls">
<input type="text" class="span3" required id="firstname" value="" name="Staff_Surname">
</div> <br>
<div class="control-group">
<label class="control-label" for="radiobtns">Staff Date of Birth</label>
<div class="controls">
<input type="date" class="span3" required id="DOJ" value="" name="DOJ">
</div> <br>
<div class="control-group">
<label class="control-label" for="lastname"> Email</label>
<div class="controls">
	<input type="text" class="span3" required name="Staff_Email" id="lastname" value="">
</div> <!-- /controls -->
	</div> <!-- /control-group -->
<div class="control-group">
<label class="control-label" for="email"> Password</label>
<div class="controls">
	<input type="text" class="span3" required name="Staff_Password" >
    <input type="hidden"  name="type" value="Salary">
</div> <!-- /controls -->
	</div> <!-- /control-group -->
    
  
    <div class="controls">
<input type="submit" value="Submit">
<input type="reset" value="Cancle">
</form>
		
	</div> <!-- /content -->
	
</div> <!-- /account-container -->



<div class="login-extra">
	
</div> <!-- /login-extra -->


<script src="js/jquery-1.7.2.min.js"></script>
<script src="js/bootstrap.js"></script>

<script src="js/signin.js"></script>

</body>

</html>



<?php
require "includes/connection.php";

?>
<?php
if(isset($_POST['Staff_Name'])){
$Staff_Name=$_POST['Staff_Name'];
$Staff_Surname=$_POST['Staff_Surname'];
$Staffjoining=$_POST['DOJ'];
$Staff_Email=$_POST['Staff_Email'];
$Staff_Password=$_POST['Staff_Password'];

if(Register($Staff_Name,$Staff_Surname,$Staffjoining,$Staff_Email,$Staff_Password)==1)
{
$stmt = $db->prepare("SELECT * FROM register_staff order by ID DESC LIMIT 1");
$stmt->execute();
while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
$id=$row['ID'];
}
echo "<script>alert('User Registered Succesfully!!')</script>";
}
else
{
echo "<script>alert('User is Already Register!!');</script>";
}

}

?>
