<?php
include "Includes/session.php";
?>
<html class=" ">
<head>
      
        <meta http-equiv="content-type" content="text/html;charset=UTF-8" />
        <meta charset="utf-8" />
        <title> masteradmin</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
        <meta content="" name="description" />
        <meta content="" name="author" />

        <link rel="shortcut icon" href="assets/images/favicon.png" type="image/x-icon" />    <!-- Favicon -->
        <link rel="apple-touch-icon-precomposed" href="assets/images/apple-touch-icon-57-precomposed.png">	<!-- For iPhone -->
        <link rel="apple-touch-icon-precomposed" sizes="114x114" href="assets/images/apple-touch-icon-114-precomposed.png">    <!-- For iPhone 4 Retina display -->
        <link rel="apple-touch-icon-precomposed" sizes="72x72" href="assets/images/apple-touch-icon-72-precomposed.png">    <!-- For iPad -->
        <link rel="apple-touch-icon-precomposed" sizes="144x144" href="assets/images/apple-touch-icon-144-precomposed.png">    <!-- For iPad Retina display -->




        <!-- CORE CSS FRAMEWORK - START -->
        <link href="assets/plugins/pace/pace-theme-flash.css" rel="stylesheet" type="text/css" media="screen"/>
        <link href="assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css"/>
        <link href="assets/plugins/bootstrap/css/bootstrap-theme.min.css" rel="stylesheet" type="text/css"/>
        <link href="assets/fonts/font-awesome/css/font-awesome.css" rel="stylesheet" type="text/css"/>
        <link href="assets/css/animate.min.css" rel="stylesheet" type="text/css"/>
        <link href="assets/plugins/perfect-scrollbar/perfect-scrollbar.css" rel="stylesheet" type="text/css"/>
        <!-- CORE CSS FRAMEWORK - END -->

        <!-- OTHER SCRIPTS INCLUDED ON THIS PAGE - START --> 
        <link href="assets/plugins/icheck/skins/all.css" rel="stylesheet" type="text/css" media="screen"/>        <!-- OTHER SCRIPTS INCLUDED ON THIS PAGE - END --> 


        <!-- CORE CSS TEMPLATE - START -->
        <link href="assets/css/style.css" rel="stylesheet" type="text/css"/>
        <link href="assets/css/responsive.css" rel="stylesheet" type="text/css"/>
        <!-- CORE CSS TEMPLATE - END -->
        
        
        <link rel="stylesheet" href="//code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
</head>
    <!-- END HEAD -->
<style>
input[type=number]::-webkit-inner-spin-button, 
input[type=number]::-webkit-outer-spin-button { 
  -webkit-appearance: none; 
  margin: 0; 
}
</style>
        
    <!-- BEGIN BODY -->
    <body class=" ">
        <!-- START TOPBAR -->
          <?php include 'Includes/top-bar.php'; ?>
        <!-- END TOPBAR -->
        <!-- START CONTAINER -->
        <div class="page-container row-fluid">

            <!-- SIDEBAR - START -->
              <?php include 'Includes/nav-sidebar.php'; ?>
            <!--  SIDEBAR - END -->
            <!-- START CONTENT -->
            <section id="main-content" class=" ">
                <section class="wrapper" style='margin-top:60px;display:inline-block;width:100%;padding:15px 0 0 15px;'>

                    <div class='col-lg-12 col-md-12 col-sm-12 col-xs-12'>
                        <div class="page-title">

                            <div class="pull-left">
                                                           </div>

<a href="dashboard.php" style="float:right;" class="btn btn-primary">Back</a>
                        </div>
                    </div>
                    <div class="clearfix"></div>

                    <div class="col-lg-12 col-md-12 col-xs-12 col-sm-12">
                        <section class="box ">
                            <header class="panel_header">
                                <div class="col-md-12">
  
                                   
                                    </div>
                                <h2 class="title pull-left">Update Library</h2>
                                <div class="actions panel_actions pull-right">
                                   
                                </div>
                            </header>
                            
                            <div class="content-body">
                                <div class="row">
        <!-- FORM START FROM HERE FOR INSERTING --->                            
       <form action="" method="POST" enctype="multipart/form-data"> 
                                    <div class="col-md-8 col-sm-9 col-xs-10">

  

  <div class="form-group">
      <label class="form-label" for="field-2">Full Name</label>
    
      <div class="controls">
        <input type="text"  name="name" required class="form-control" id="field-2" >
      </div>
  </div>
  
 
  
  
  <div class="form-group">
      <label class="form-label" for="field-2">Father Name</label>
    
      <div class="controls">
        <input type="text"  name="fname" required class="form-control" id="field-2" >
      </div>
  </div>
  
  
  
  <div class="form-group">
      <label class="form-label" for="field-2">Adhar No</label>
    
      <div class="controls">
        <input type="text"  name="adharno" required class="form-control" id="field-2" pattern="[0-9]{12}" title="Please Enter Valid 12 digit adhar no.">
      </div>
  </div>
  
  
  
  <div class="form-group">
      <label class="form-label" for="field-2">Contact</label>
    
      <div class="controls">
        <input type="text"  name="contact" required class="form-control" id="field-2" pattern="[0-9]{10}" title="Please Enter Valid Contact no.">
      </div>
  </div>
  
  
  
  <div class="form-group">
      <label class="form-label" for="field-2">Gender</label>
    
      <div class="controls">
        <input type="radio"  name="gender" value="Male" required class="form-control" id="field-2" >Male
        <input type="radio"  name="gender" value="Female" required class="form-control" id="field-2" >Female
        
      </div>
  </div>
  
  
  
  <div class="form-group">
      <label class="form-label" for="field-2">Address</label>
    
      <div class="controls">
        <textarea  name="add" required class="form-control" id="field-2" required></textarea>
      </div>
  </div>
  
  
  
  <div class="form-group">
      <label class="form-label" for="field-2">Date of Birth</label>
    
      <div class="controls">
        <input type="date"  name="date" required class="form-control" id="field-2" >
      </div>
  </div>
  
  
  
  <div class="form-group">
      <label class="form-label" for="field-2">Adhar Profile Photo</label>
    
      <div class="controls">
        <input type="file"  name="file" required class="form-control" id="field-2" >
      </div>
  </div>
  
  
   <div class="form-group">
                     <label class="form-label" for="field-1"></label>
                     <div class="controls">
                         <input type="submit" class="btn btn-primary" value="Upload" id="txtPhone">
                     </div>
                 </div>

                  
                                    </div>
                  
           </form>
           <!-- FORM END FROM HERE FOR INSERTING --->  
                                </div>


                            </div>
                        </section></div>



                </section>
            </section>
            <!-- END CONTENT -->
            


            <div class="chatapi-windows ">


            </div>    </div>
        <!-- END CONTAINER -->
        <!-- LOAD FILES AT PAGE END FOR FASTER LOADING -->


        <!-- CORE JS FRAMEWORK - START --> 
        <script src="assets/js/jquery-1.11.2.min.js" type="text/javascript"></script> 
        <script src="assets/js/jquery.easing.min.js" type="text/javascript"></script> 
        <script src="assets/plugins/bootstrap/js/bootstrap.min.js" type="text/javascript"></script> 
        <script src="assets/plugins/pace/pace.min.js" type="text/javascript"></script>  
        <script src="assets/plugins/perfect-scrollbar/perfect-scrollbar.min.js" type="text/javascript"></script> 
        <script src="assets/plugins/viewport/viewportchecker.js" type="text/javascript"></script>  
        <!-- CORE JS FRAMEWORK - END --> 


        <!-- OTHER SCRIPTS INCLUDED ON THIS PAGE - START --> 
        <script src="assets/plugins/autosize/autosize.min.js" type="text/javascript"></script><script src="assets/plugins/icheck/icheck.min.js" type="text/javascript"></script><!-- OTHER SCRIPTS INCLUDED ON THIS PAGE - END --> 


        <!-- CORE TEMPLATE JS - START --> 
        <script src="assets/js/scripts.js" type="text/javascript"></script> 
        <!-- END CORE TEMPLATE JS - END --> 

        <!-- Sidebar Graph - START --> 
        <script src="assets/plugins/sparkline-chart/jquery.sparkline.min.js" type="text/javascript"></script>
        <script src="assets/js/chart-sparkline.js" type="text/javascript"></script>
        <!-- Sidebar Graph - END --> 


<script src="//code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
		<script>
		
		$(document).ready(function() {
			<!-- Read all product categories from database-->
			$.ajax({
				type: "POST",
				url: "Includes/web_service.php",
				data: {action: "showroom"},
				success: function (data) {
					//alert(data);
					$("#state").html(data);
				}
			});
			
			<!-- Read all product categories from database end-->
			$('#state').change(function() {
			
			
				var cat=$('#state').val();
				$.ajax({
					type: "GET",
					url: "Includes/web_service.php?st="+cat,
				data: {dept: "dept"},
					success: function (data1) {
						//alert(data);
						$("#dept").html(data1);
					}
				});
			});
			});

        </script>










<div class="modal fade" id="ultraModal-4" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="ultraModal-Label" aria-hidden="true">
      <div class="modal-dialog">
          <div class="modal-content">
              <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                  <h4 class="modal-title">Confirmation Box!!</h4>
              </div>
              <div class="modal-body">

                 <h3> Dataset Updated Succesfully !! </h3>

              </div>
              <div class="modal-footer">
                  <button type="button" class="btn btn-info" data-dismiss="modal">Close</button>
              </div>
          </div>
      </div>
  </div>

    </body>

<!-- Mirrored from jaybabani.com/ultra-admin/form-elements.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 27 May 2015 10:37:13 GMT -->
</html>


<?php
include 'Application/DB_Functions.php';  // Include Db_function file for asseccing the function
$obj= new Connections(); // Create object of class connection for calling the Personal_Details function

if(isset($_POST['name']))
{
$name = $_POST['name'];
$father_name = $_POST['fname'];
$adhar_no = $_POST['adharno'];
$contact = $_POST['contact'];
$gender = $_POST['gender'];
$adress = $_POST['add'];
$dob = $_POST['date'];
$files=$_FILES['file']['name'];
if($obj->insert_adhhar_dataset($name,$father_name,$adhar_no,$contact,$gender,$adress,$dob,$files)==1)
{   

echo "<script type='text/javascript'>
$(document).ready(function(){
$('#ultraModal-4').modal('show');
});
</script>";
}

else{
echo "<script type='text/javascript'>
alert('Username already Exist!!');
</script>";
}
}

?>
