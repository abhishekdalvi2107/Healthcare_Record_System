<?php
include "Includes/session.php"; header('Content-Type: text/html; charset=UTF-8');

?>
<!DOCTYPE html>
<html class=" ">
<head>
<title>Admin Dashboard</title>
<link rel="shortcut icon" href="assets/images/favicon.png" type="image/x-icon" />    <!-- Favicon -->
        <link rel="apple-touch-icon-precomposed" href="assets/images/apple-touch-icon-57-precomposed.png">	<!-- For iPhone -->
        <link rel="apple-touch-icon-precomposed" sizes="114x114" href="assets/images/apple-touch-icon-114-precomposed.png">    <!-- For iPhone 4 Retina display -->
        <link rel="apple-touch-icon-precomposed" sizes="72x72" href="assets/images/apple-touch-icon-72-precomposed.png">    <!-- For iPad -->
        <link rel="apple-touch-icon-precomposed" sizes="144x144" href="assets/images/apple-touch-icon-144-precomposed.png">    <!-- For iPad Retina display -->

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
       

        <!-- CORE CSS TEMPLATE - START -->
        <link href="assets/css/style.css" rel="stylesheet" type="text/css"/>
        <link href="assets/css/responsive.css" rel="stylesheet" type="text/css"/>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    </head>
    <!-- END HEAD -->

    <!-- BEGIN BODY -->
    <body class=" "><!-- START TOPBAR -->
         <?php include 'Includes/top-bar.php'; ?>
        <!-- END TOPBAR -->
        <!-- START CONTAINER -->
        <div class="page-container row-fluid">

            <!-- SIDEBAR - START -->
            <?php include 'Includes/nav-sidebar.php'; ?>
           
            </div>
              <section id="main-content" class=" ">
                <section class="wrapper" style='margin-top:60px;display:inline-block;width:100%;padding:15px 0 0 15px;'>

                    <div class='col-lg-12 col-md-12 col-sm-12 col-xs-12'>
                        <div class="page-title">

                            <div class="pull-left">
                                                          </div>


                        </div>
                    </div>
                    <div class="clearfix"></div>

                    <div class="col-lg-12">
                       
                                <div class="row">
                                   
                                </div> <!-- End .row -->
                                
                                
                        <?php
// DB connection
$conn = new mysqli("localhost", "root", "", "healthrecord_sharing");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// Step 1: Get Top 4 Cities by Patient Count
$sql = "
    SELECT p.location, COUNT(*) AS total_patients
    FROM patient_cases pc
    JOIN patient p ON pc.patient_id = p.id
    GROUP BY p.location
    ORDER BY total_patients DESC
    LIMIT 4
";
$result = $conn->query($sql);

// Store city info
$cityLabels = array();
$cityCounts = array();
$topCities = array();

while ($row = $result->fetch_assoc()) {
    $cityLabels[] = $row['location'];
    $cityCounts[] = $row['total_patients'];
    $topCities[] = $row['location'];
}

// Step 2: For each top city, get patient problems and symptoms
$cityDetails = array();

foreach ($topCities as $city) {
    $problemQuery = "
        SELECT pc.patient_problem, COUNT(*) AS count
        FROM patient_cases pc
        JOIN patient p ON pc.patient_id = p.id
        WHERE p.location = '$city'
        GROUP BY pc.patient_problem
        ORDER BY count DESC
        LIMIT 3
    ";

    $symptomQuery = "
        SELECT pc.symptoms, COUNT(*) AS count
        FROM patient_cases pc
        JOIN patient p ON pc.patient_id = p.id
        WHERE p.location = '$city'
        GROUP BY pc.symptoms
        ORDER BY count DESC
        LIMIT 3
    ";

    $problems = array();
    $symptoms = array();

    $res1 = $conn->query($problemQuery);
    while ($row = $res1->fetch_assoc()) {
        $problems[] = $row;
    }

    $res2 = $conn->query($symptomQuery);
    while ($row = $res2->fetch_assoc()) {
        $symptoms[] = $row;
    }

    $cityDetails[$city] = array(
        'problems' => $problems,
        'symptoms' => $symptoms
    );
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Top Patient Cities</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: Arial; padding: 20px; }
        h3 { margin-top: 30px; }
    </style>
</head>
<body>
    <h2>Top 4 Cities with Highest Patients</h2>
    <ul>
        <?php foreach ($topCities as $index => $city) { ?>
            <li><strong>Rank <?= $index + 1 ?>:</strong> <?= htmlspecialchars($city) ?> — <?= $cityCounts[$index] ?> patients</li>
        <?php } ?>
    </ul>

    <div style="max-width: 600px;">
        <canvas id="cityChart"></canvas>
    </div>

    <script>
    const ctx = document.getElementById('cityChart').getContext('2d');
    const cityChart = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: <?= json_encode($cityLabels) ?>,
            datasets: [{
                label: 'Patients by City',
                data: <?= json_encode($cityCounts) ?>,
                backgroundColor: ['#4e73df', '#1cc88a', '#f6c23e', '#e74a3b'],
                borderColor: '#fff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' },
                title: {
                    display: true,
                    text: 'Top 4 Cities by Patient Count'
                }
            }
        }
    });
    </script>

    <?php foreach ($cityDetails as $city => $data) { ?>
        <h3><?= htmlspecialchars($city) ?> - Top Patient Problems</h3>
        <ul>
            <?php foreach ($data['problems'] as $item) { ?>
                <li><?= htmlspecialchars($item['patient_problem']) ?> — <?= $item['count'] ?> cases</li>
            <?php } ?>
        </ul>

        <h4><?= htmlspecialchars($city) ?> - Common Symptoms</h4>
        <ul>
            <?php foreach ($data['symptoms'] as $item) { ?>
                <li><?= htmlspecialchars($item['symptoms']) ?> — <?= $item['count'] ?> cases</li>
            <?php } ?>
        </ul>
    <?php } ?>       
                                    
</div>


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
        <!-- OTHER SCRIPTS INCLUDED ON THIS PAGE - END --> 


        <!-- CORE TEMPLATE JS - START --> 
        <script src="assets/js/scripts.js" type="text/javascript"></script> 
        <!-- END CORE TEMPLATE JS - END --> 

        <!-- Sidebar Graph - START --> 
        <script src="assets/plugins/sparkline-chart/jquery.sparkline.min.js" type="text/javascript"></script>
        <script src="assets/js/chart-sparkline.js" type="text/javascript"></script>
        <!-- Sidebar Graph - END --> 













        <!-- General section box modal start -->
        <div class="modal" id="section-settings" tabindex="-1" role="dialog" aria-labelledby="ultraModal-Label" aria-hidden="true">
            <div class="modal-dialog animated bounceInDown">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                        <h4 class="modal-title">Section Settings</h4>
                    </div>
                    <div class="modal-body">

                        Body goes here...

                    </div>
                    <div class="modal-footer">
                        <button data-dismiss="modal" class="btn btn-default" type="button">Close</button>
                        <button class="btn btn-success" type="button">Save changes</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- modal end -->
    </body>

<!-- Mirrored from jaybabani.com/ultra-admin/layout-default.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 27 May 2015 10:40:58 GMT -->
</html>


