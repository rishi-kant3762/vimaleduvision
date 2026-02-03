<?php
include('connections/conn.php');
$status = "";
if (isset($_POST['addRequirement'])) {

  $reqName   = $_POST['reqName'];
  
  // Insert into database
  $query = "INSERT INTO requirement (reqName) VALUES ('$reqName')";
  $data = mysqli_query($conn, $query);


  if ($data) {
    $status = "Added Succesfully!!";
  } else {
    $status = "Not Added Succesfully!!";
  }
}
$query_qAllRequirement = "SELECT * FROM requirement ORDER BY reqName ASC";
$qAllRequirement = mysqli_query($conn, $query_qAllRequirement);
$row_qAllRequirement = mysqli_fetch_assoc($qAllRequirement);
$totalRows_qAllRequirement = mysqli_num_rows($qAllRequirement);

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="img/favicon.png">

  <title>Add New Requirement</title>

  <!-- Bootstrap CSS -->
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <!-- bootstrap theme -->
  <link href="css/bootstrap-theme.css" rel="stylesheet">
  <!--external css-->
  <!-- font icon -->
  <link href="css/elegant-icons-style.css" rel="stylesheet" />
  <link href="css/font-awesome.min.css" rel="stylesheet" />
  <!-- full calendar css-->
  <link href="assets/fullcalendar/fullcalendar/bootstrap-fullcalendar.css" rel="stylesheet" />
  <link href="assets/fullcalendar/fullcalendar/fullcalendar.css" rel="stylesheet" />
  <!-- easy pie chart-->
  <link href="assets/jquery-easy-pie-chart/jquery.easy-pie-chart.css" rel="stylesheet" type="text/css" media="screen" />
  <!-- owl carousel -->
  <link rel="stylesheet" href="css/owl.carousel.css" type="text/css">
  <link href="css/jquery-jvectormap-1.2.2.css" rel="stylesheet">
  <!-- Custom styles -->
  <link rel="stylesheet" href="css/fullcalendar.css">
  <link href="css/widgets.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <link href="css/style-responsive.css" rel="stylesheet" />
  <link href="css/xcharts.min.css" rel=" stylesheet">
  <link href="css/jquery-ui-1.10.4.min.css" rel="stylesheet">
  <!-- HTML5 shim and Respond.js IE8 support of HTML5 -->
  <!--[if lt IE 9]>
      <script src="js/html5shiv.js"></script>
      <script src="js/respond.min.js"></script>
      <script src="js/lte-ie7.js"></script>
    <![endif]-->
  <!-- <script src="ckeditor/ckeditor.js"></script> -->

</head>

<body>
  <!-- container section start -->
  <section id="container" class="">


    <?php include("header.php"); ?>
    <!--header end-->

    <!--sidebar start-->
    <?php include("left-side.php"); ?>
    <!--sidebar end-->

    <!--main content start-->
    <section id="main-content">
      <section class="wrapper">
        <!--overview start-->
        <div class="row">
          <div class="col-lg-12">
            <h3 class="page-header"><i class="fa fa-plus" aria-hidden="true"></i> New Requirement</h3>
            <ol class="breadcrumb">
              <li><i class="fa fa-home"></i><a href="index.php">Home</a></li>
              <li><i class="fa fa-plus" aria-hidden="true"></i> New Requirement</li>
            </ol>
          </div>
          <div class="col-lg-8">
            <section class="panel">
              <header class="panel-heading">
                New Requirement
				
				<span style="float: right; background: #81ff00; color: #fff; padding: 3px;"><?php echo $status; ?></span>
              </header>
              <div class="panel-body">
                <div class="form">

                  <form action="" method="POST" class="form-validate form-horizontal" role="form" name="addRequirement">
                    <div class="form-group">
                      <label class="control-label col-lg-4">Requirement Name<span class="required">*</span></label>
                      <div class="col-lg-8">
                        <input type="text" class="form-control" name="reqName" required>
                      </div>
                    </div>
                    
                    <div class="col-lg-offset-4 col-lg-8">
                      <input type="submit" class="btn btn-primary" value="Add New Requirement" name="addRequirement">
                    </div>
                  </form>
                </div>
              </div>
            </section>

          </div>
		  <?php
		  if($totalRows_qAllRequirement > 0)
		  {
			  ?>
		  <div class="col-lg-4">
            <section class="panel">
              <header class="panel-heading">
                All Requirement
              </header>
              <div class="panel-body">
				<?php do { ?>
					<p><?php echo $row_qAllRequirement['reqName']; ?> 
					<a class="btn btn-success" href=""><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
					<a class="btn btn-danger" href="#"><i class="fa fa-trash-o" aria-hidden="true"></i></a></p>
					
				<?php } while ($row_qAllRequirement = mysqli_fetch_assoc($qAllRequirement)); ?>
              </div>
            </section>

          </div>
		  <?php
		  }
		  ?>
		  
        </div>

      </section>
    </section>
    <!--main content end-->
  </section>
  <!-- container section start -->

  <!-- javascripts -->
  <script src="js/jquery.js"></script>
  <script src="js/jquery-ui-1.10.4.min.js"></script>
  <script src="js/jquery-1.8.3.min.js"></script>
  <script type="text/javascript" src="js/jquery-ui-1.9.2.custom.min.js"></script>
  <!-- bootstrap -->
  <script src="js/bootstrap.min.js"></script>
  <!-- nice scroll -->
  <script src="js/jquery.scrollTo.min.js"></script>
  <script src="js/jquery.nicescroll.js" type="text/javascript"></script>
  <!-- charts scripts -->
  <script src="assets/jquery-knob/js/jquery.knob.js"></script>
  <script src="js/jquery.sparkline.js" type="text/javascript"></script>
  <script src="assets/jquery-easy-pie-chart/jquery.easy-pie-chart.js"></script>
  <script src="js/owl.carousel.js"></script>
  <!-- jQuery full calendar -->
  <<script src="js/fullcalendar.min.js">
    </script> <!-- Full Google Calendar - Calendar -->
    <script src="assets/fullcalendar/fullcalendar/fullcalendar.js"></script>
    <!--script for this page only-->
    <script src="js/calendar-custom.js"></script>
    <script src="js/jquery.rateit.min.js"></script>
    <!-- custom select -->
    <script src="js/jquery.customSelect.min.js"></script>
    <script src="assets/chart-master/Chart.js"></script>
    <!--custome script for all page-->
    <script src="js/scripts.js"></script>
    <!-- custom script for this page-->
    <script src="js/sparkline-chart.js"></script>
    <script src="js/easy-pie-chart.js"></script>
    <script src="js/jquery-jvectormap-1.2.2.min.js"></script>
    <script src="js/jquery-jvectormap-world-mill-en.js"></script>
    <script src="js/xcharts.min.js"></script>
    <script src="js/jquery.autosize.min.js"></script>
    <script src="js/jquery.placeholder.min.js"></script>
    <script src="js/gdp-data.js"></script>
    <script src="js/morris.min.js"></script>
    <script src="js/sparklines.js"></script>
    <script src="js/charts.js"></script>
    <script src="js/jquery.slimscroll.min.js"></script>

</body>

</html>