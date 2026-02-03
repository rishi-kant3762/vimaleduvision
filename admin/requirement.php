<?php
include('connections/conn.php');

$studentID = $_GET['id'];
$query_qStudentInformation = "SELECT * FROM student Where studentID = '$studentID'";
$qStudentInformation = mysqli_query($conn, $query_qStudentInformation);
$row_qStudentInformation = mysqli_fetch_assoc($qStudentInformation);
$totalRows_qStudentInformation = mysqli_num_rows($qStudentInformation);
if ($totalRows_qStudentInformation == 0) {
  // header
}

$studentName = $row_qStudentInformation['studentName'];

$query_qAllRequirements = "SELECT * FROM requirement ORDER BY reqName ASC";
$qAllRequirements = mysqli_query($conn, $query_qAllRequirements);
$row_qAllRequirements = mysqli_fetch_assoc($qAllRequirements);
$totalRows_qAllRequirements = mysqli_num_rows($qAllRequirements);



if (isset($_POST['studentReq'])) {

  $studentID     = $_POST['studentID'];
  $reqID         = $_POST['reqID'];
  $qty          = $_POST['qty'];
  $price        = $_POST['price'];

  $totalCountArray = sizeof($reqID);


  for ($i = 0; $i < $totalCountArray; $i++) {
    $requiredID = $reqID[$i];
    $quantity = $qty[$i];
    $productPrice = $price[$i];

    // Insert into database
    $query = "INSERT INTO stdreq (studentID,  reqID, qty, price) VALUES ('$studentID',  '$requiredID', '$quantity', '$productPrice')";
    $data = mysqli_query($conn, $query);
  }

  $page = "studentRequirement.php";
  header("Location: " . $page);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="img/favicon.png">

  <title>Requirements for <?php echo $studentName; ?></title>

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
            <h3 class="page-header"><i class="fa fa-user" aria-hidden="true"></i> Student Requirements for <?php echo $studentName; ?></h3>
            <ol class="breadcrumb">
              <li><i class="fa fa-home"></i><a href="index.php">Home</a></li>
              <li><i class="fa fa-user" aria-hidden="true"></i> Student Requirements for <?php echo $studentName; ?></li>
            </ol>
          </div>
          <div class="col-lg-8">
            <section class="panel">
              <header class="panel-heading">
                Student Requirements for <?php echo $studentName; ?>
              </header>
              <div class="panel-body">
                <div class="form">

                  <form action="requirement.php" method="post" class="form-validate form-horizontal" role="form" name="studentReq" enctype="multipart/form-data">
                    <div class="form-group">

                      <label class="control-label col-lg-4">Student Name</label>
                      <label class="control-label col-lg-4"><?php echo $studentName; ?></label>
                      <input type="hidden" value="<?php echo $row_qStudentInformation['studentID']; ?>" name="studentID">
                    </div>
                    <?php do { ?>
                      <div class="form-group">
                        <input type="hidden" value="<?php echo $row_qAllRequirements['reqID']; ?>" name="reqID[]">
                        <label class="control-label col-lg-2"><?php echo $row_qAllRequirements['reqName']; ?><span></span></label>
                        <div class="col-lg-4"><input type="text" class="form-control" name="qty[]" placeholder="Quantitiy" required></div>
                        <div class="col-lg-4"><input type="text" class="form-control" name="price[]" placeholder="Price" required></div>
                      </div>
                    <?php } while ($row_qAllRequirements = mysqli_fetch_assoc($qAllRequirements)); ?><div class="col-lg-offset-2 col-lg-10">
                      <input type="submit" class="btn btn-primary" value="Submit" name="studentReq">

                    </div>
                  </form>
                </div>
              </div>
            </section>

          </div>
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