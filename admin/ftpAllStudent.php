<?php require_once('Connections/conn.php'); ?>

<?php

$query_qAllStudents = "SELECT * FROM student ORDER BY studentID DESC";

$qAllStudents = mysqli_query($conn, $query_qAllStudents);

$row_qAllStudents = mysqli_fetch_assoc($qAllStudents);

$totalRows_qAllStudents = mysqli_num_rows($qAllStudents);



?>

<!DOCTYPE html>

<html lang="en">



<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="shortcut icon" href="img/favicon.png">



    <title>All Student Details</title>



    <!-- Bootstrap CSS -->

    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- bootstrap theme -->

    <link href="css/bootstrap-theme.css" rel="stylesheet">

    <!--external css-->

    <!-- font icon -->

    <link href="css/elegant-icons-style.css" rel="stylesheet" />

    <link href="css/font-awesome.min.css" rel="stylesheet" />

    <!-- Custom styles -->

    <link href="css/style.css" rel="stylesheet">

    <link href="css/style-responsive.css" rel="stylesheet" />



    <!-- HTML5 shim and Respond.js IE8 support of HTML5 -->

    <!--[if lt IE 9]>

      <script src="js/html5shiv.js"></script>

      <script src="js/respond.min.js"></script>

      <script src="js/lte-ie7.js"></script>

    <![endif]-->

</head>



<body>

    <!-- container section start -->

    <section id="container" class="">

        <!--header start-->



        <?php include("header.php"); ?>

        <!--header end-->



        <!--sidebar start-->

        <?php include("left-side.php"); ?>

        <!--sidebar end-->



        <!--main content start-->

        <section id="main-content">

            <section class="wrapper">

                <div class="row">

                    <div class="col-lg-12">

                        <h3 class="page-header"><i class="fa fa-users" aria-hidden="true"></i> All Students</h3>

                        <ol class="breadcrumb">

                            <li><i class="fa fa-home"></i><a href="index.php"> Home</a></li>

                            <li><i class="fa fa-users" aria-hidden="true"></i> All Students</li>

                        </ol>

                    </div>

                </div>

                <!-- page start-->

                <div class="col-lg-12">

                    <!-- <?php

                            if ($totalRows_qAllStudents != 0) {

                            ?> -->

                    <section class="panel">





                        <table class="table table-striped table-advance table-hover">

                            <tbody>

                                <tr>

                                    <th width="10%"> S.No.</th>

                                    <th width="25%"> Name</th>

                                    <th width="25%"> Father's Name</th>

                                    <th width="25%"> Picture</th>

                                    <th width="15%"><i class="icon_cogs"></i> Action</th>

                                </tr>

                                <?php

                                $i = 0;

                                do {

                                    $i = $i + 1; ?>

                                    <tr>

                                        <td><?php echo $i; ?></td>

                                        <td><?php echo $row_qAllStudents['studentName']; ?></td>

                                        <td><?php echo $row_qAllStudents['studentFather']; ?></td>

                                        <td><img src="uploads/student/<?php echo $row_qAllStudents['studentPic']; ?>" style="width: 50px; height: 50px;"></td>

                                        <td>

                                            <div class="btn-group">

                                                <a class="btn btn-primary" href="viewStudentDetails.php?id=<?php echo $row_qAllStudents['studentID']; ?>"><i class="fa fa-eye" aria-hidden="true"></i></a>

                                                <a class="btn btn-success" href="editStudentDetails.php?id=<?php echo $row_qAllStudents['studentID']; ?>"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>

                                                <a class="btn btn-danger" href="#"><i class="fa fa-trash-o" aria-hidden="true"></i></a>

                                            </div>

                                        </td>



                                    </tr>

                                <?php } while ($row_qAllStudents = mysqli_fetch_assoc($qAllStudents)); ?>



                            </tbody>

                        </table>





                    </section>

                <?php

                            } else {

                ?>

                    <h2>No Result Found</h2>

                <?php

                            }

                ?>

                </div>









                <!-- page end-->

            </section>

        </section>

        <!--main content end-->

    </section>

    <!-- container section end -->

    <!-- javascripts -->

    <script src="js/jquery.js"></script>

    <script src="js/bootstrap.min.js"></script>

    <!-- nice scroll -->

    <script src="js/jquery.scrollTo.min.js"></script>

    <script src="js/jquery.nicescroll.js" type="text/javascript"></script><!--custome script for all page-->

    <script src="js/scripts.js"></script>

</body>



</html>