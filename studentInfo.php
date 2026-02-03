<?php include('./admin/Connections/conn.php');

$id = $_GET['id'];
$query_qAllStudents = "SELECT * FROM student where studentID = '$id'";
$qAllStudents = mysqli_query($conn, $query_qAllStudents);
$row_qAllStudents = mysqli_fetch_assoc($qAllStudents);
$totalRows_qAllStudents = mysqli_num_rows($qAllStudents);

$query_qAllStudentReq = "SELECT * FROM stdreq where studentID = '$id' ORDER BY stdReqID ASC";
$qAllStudentReq = mysqli_query($conn, $query_qAllStudentReq);
$row_qAllStudentReq = mysqli_fetch_assoc($qAllStudentReq);
$totalRows_qAllStudentReq = mysqli_num_rows($qAllStudentReq);

$amount = 0;
?>

<!doctype html>
<html class="no-js" lang="">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Vimal Edu Vision</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico/">
    <!-- Place favicon.ico in the root directory -->
    <!-- CSS here -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="assets/css/animate.css">
    <link rel="stylesheet" href="assets/css/magnific-popup.css">
    <link rel="stylesheet" href="assets/css/all.min.css">
    <link rel="stylesheet" href="assets/css/flaticon.css">
    <link rel="stylesheet" href="assets/css/font.css">
    <link rel="stylesheet" href="assets/css/themify-icons.css">
    <link rel="stylesheet" href="assets/css/metisMenu.css">
    <link rel="stylesheet" href="assets/css/nice-select.css">
    <link rel="stylesheet" href="assets/css/slick.css">
    <link rel="stylesheet" href="assets/css/main.css">
</head>

<body>
    <!-- header-area start -->
    <?php include('header.php'); ?>
    <div class="body-overlay"></div>
    <!-- slide-bar end -->
    <main>
        <!--page-title-area start-->
        <section class="page-title-area" style="background-image: url(assets/img/bg/08.jpg);">
            <div class="container">
                <div class="row">
                    <div class="col-xl-8 offset-xl-2">
                        <div class="page-title-wrapper text-center pt-125">
                            <div class="page-title-box">
                                <h2 class="page-title">Donate for Students – Empower Their Future</h2>
                                <!-- <ul class="breadcrumb-list">
                                    <li><a href="index.php">Home <i class="far fa-chevron-right"></i></a></li>
                                    <li><a href="#">New Student</a></li>
                                </ul> -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--page-title-area end-->
        <!--join-team-area start-->
        <section class="pos-rel pt-130 pb-100">
            <div class="container">
                <div class="col-lg-12">
                    <section class="panel">
                        <div class="panel-body">
                            <div class="" id="student">
                                <div>
                                    <h3>Student Information</h3>
                                    <div class="row">
                                        <div class="col-8">
                                            <div class="row">
                                                <div class="col-6"> Name</div>
                                                <div class="col-6"><?php echo $row_qAllStudents['studentName']; ?></div>
                                                <div class="col-6"> Father Name</div>
                                                <div class="col-6"><?php echo $row_qAllStudents['studentFather']; ?></div>
                                                <div class="col-6"> Pdf</div>
                                                <div class="col-6"><a href="./admin/uploads/Pdf/<?php echo $row_qAllStudents['studentPdf']; ?>" alt="" width="20%">Download Pdf</a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-4"> <img src="./admin/uploads/student/<?php echo $row_qAllStudents['studentPic']; ?>" alt="" width="30%" style="border-radius:5px; text-align:left;">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php
                            if ($amount == 0) {
                            ?>
                                <form action="paymentConfirmation.php" method="post" name="studentInfo">
                                    <input type="hidden" name="id" value="<?php echo $row_qAllStudents['studentID']; ?>">
                                    <div class="">
                                        <h3>Product</h3>
                                        <div class="row">
                                            <div class="col-3">
                                                <h3>Name</h3>
                                            </div>
                                            <div class="col-3">
                                                <h3>Qty</h3>
                                            </div>
                                            <div class="col-3">
                                                <h3>Price/ Quantity</h3>
                                            </div>
                                            <div class="col-3">
                                                <h3>Donation Quantity</h3>
                                            </div>
                                        </div>
                                        <!----------------------------------------------------------->
                                        <?php
                                        do {
                                            $reqID = $row_qAllStudentReq['reqID'];
                                            $query_qReqName = "SELECT * FROM requirement where reqID = '$reqID'";
                                            $qReqName = mysqli_query($conn, $query_qReqName);
                                            $row_qReqName = mysqli_fetch_assoc($qReqName);
                                            $totalRows_qReqName = mysqli_num_rows($qReqName);
                                            $productQty = $row_qAllStudentReq['qty'];
                                        ?>
                                            <div>
                                                <div class="row">
                                                    <div class="col-3">
                                                        <?php echo $row_qReqName['reqName']; ?>
                                                        <input type="hidden" name="reqID[]" value="<?php echo $row_qReqName['reqID']; ?>">
                                                    </div>
                                                    <div class="col-3">
                                                        <p><?php echo $productQty; ?></p>
                                                        <input type="hidden" name="price[]" value="<?php echo $row_qAllStudentReq['price']; ?>">
                                                    </div>
                                                    <div class="col-3">
                                                        <p>Rs. <?php echo $row_qAllStudentReq['price']; ?>/ Product</p>
                                                    </div>
                                                    <div class="col-3">
                                                        <select name="donateQty[]" class="form-control">
                                                            <option value="0">0</option>
                                                            <?php
                                                            for ($i = 1; $i <= $productQty; $i++) {
                                                            ?>
                                                                <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                                                            <?php
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php } while ($row_qAllStudentReq = mysqli_fetch_assoc($qAllStudentReq)); ?>

                                        <div class="row" style="text-align: right;">
                                            <div class="col-6"></div>
                                            <div class="col-6"><input class="btn btn-info" type="submit" value="Submit" name="submit"></div>
                                        </div>
                                    </div>
                                </form>
                            <?php
                            } else {
                            ?>
                                <div class="">
                                    <div class="row">
                                        <div class="col-3">
                                            <h3>Product Name</h3>
                                        </div>
                                        <div class="col-3">
                                            <h3>Qty</h3>
                                        </div>
                                        <div class="col-3">
                                            <h3>Price/ Quantity</h3>
                                        </div>
                                        <div class="col-3">
                                            <h3>Donation Quantity</h3>
                                        </div>
                                    </div>
                                    <!----------------------------------------------------------->
                                    <?php
                                    do {
                                        $reqID = $row_qAllStudentReq['reqID'];
                                        $query_qReqName = "SELECT * FROM requirement where reqID = '$reqID'";
                                        $qReqName = mysqli_query($conn, $query_qReqName);
                                        $row_qReqName = mysqli_fetch_assoc($qReqName);
                                        $totalRows_qReqName = mysqli_num_rows($qReqName);
                                        $productQty = $row_qAllStudentReq['qty'];
                                    ?>
                                        <div class="row">
                                            <div class="col-3"><?php echo $row_qReqName['reqName']; ?>
                                                <input type="hidden" name="reqID[]" value="<?php echo $row_qReqName['reqID'];; ?>">
                                            </div>
                                            <div class="col-3"><?php echo $productQty; ?>
                                                <input type="hidden" name="price[]" value="<?php echo $row_qAllStudentReq['price']; ?>">
                                            </div>
                                            <div class="col-3">Rs. <?php echo $row_qAllStudentReq['price']; ?>/ Product</div>
                                            <div class="col-3">
                                                <select name="donateQty[]" class="form-control">
                                                    <option value="0">0</option>
                                                    <?php
                                                    for ($i = 1; $i <= $productQty; $i++) {
                                                    ?>
                                                        <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                                                    <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                    <?php } while ($row_qAllStudentReq = mysqli_fetch_assoc($qAllStudentReq)); ?>
                                    <div class="row">
                                        <div class="col-6"></div>
                                        <a href="https://payu.in/pay/8900CE3819E58A4FDA009B24F5A7FAA6">
                                            <div class="col-6"><input class="btn btn-info" type="submit" value="Pay Now" name="submit"></div>
                                        </a>
                                    </div>
                                </div>
                            <?php
                            }
                            ?>
                        </div>
                    </section>
                </div>
            </div>
        </section>

        <!--join-team-area end-->
        <!--donation-form-area start-->

        <!--donation-form-area end-->
        <section class="volunteer-contact-area pt-130 pb-100">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-6">
                        <div class="map-area-02 mb-30">
                            <iframe src="https://www.google.com/maps/embed?pb=!1m16!1m12!1m3!1d14009.949768908058!2d77.41539300144053!3d28.615149597658984!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!2m1!1sOC%20-%201037%2C%2010th%20-%20Floor%2C%20Gaur%20City%20Center%2C%20Char%20Murti%2C%20Noida%20Extension%2C%20Gautam%20Budh%20Naga!5e0!3m2!1sen!2sin!4v1749108002396!5m2!1sen!2sin" width="100%" height="150" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                    <div class="col-xl-5">
                        <div class="get-touch-area pl-50 pr-50">
                            <div class="section-title text-left mb-30 wow fadeInUp2 animated" data-wow-delay='.1s'>
                                <h6><span><i class="fas fa-heart"></i></span> Get In Touch</h6>
                                <h2>Don’t Hesited To
                                    Contact Us</h2>
                                <p>Reach out to us for donations, volunteering, or support. Together, we can change lives and build a brighter future for those in need.</p>
                            </div>
                            <div class="contacts d-flex align-items-center mb-30">
                                <div class="contacts__icon mr-25">
                                    <i class="flaticon-phone-call"></i>
                                </div>
                                <div class="contacts__text">
                                    <h4 class="semi-02-title">Phone Number</h4>
                                    <h5>+919310105965</h5>
                                </div>
                            </div>
                            <div class="contacts d-flex align-items-center mb-30">
                                <div class="contacts__icon mr-25">
                                    <i class="flaticon-chat"></i>
                                </div>
                                <div class="contacts__text">
                                    <h4 class="semi-02-title">Email Address</h4>
                                    <h5><a href="mailto:info@vimaleduvision.org.in" class="__cf_email__" data-cfemail="8ffcfaffffe0fdfbcfe8e2eee6e3a1ece0e2">info@vimaleduvision.org.in</a></h5>
                                </div>
                            </div>
                            <div class="contacts d-flex align-items-center mb-30">
                                <div class="contacts__icon mr-25">
                                    <i class="flaticon-location"></i>
                                </div>
                                <div class="contacts__text">
                                    <h4 class="semi-02-title">Our Location</h4>
                                    <h5>OC - 1037, 10th - Floor, Gaur City Center, Char Murti, Noida Extension, Gautam Budh Nagar</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--cta-area start-->
        <section class="cta-area theme-bg2 pt-50 pb-50">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-8 col-lg-8 col-md-8">
                        <div class="cta-wrapper pl-100">
                            <h2>Join With Our <a href="our-volunteer.php">Volunteer</a> Team</h2>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-4">
                        <div class="cta-btn">
                            <a class="theme_btn theme_btn_bg" href="about.php">Read more <span><i
                                        class="fas fa-heart"></i></span></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--cta-area end-->
    </main>
    <!--footer-area start-->
    <?php include('footer.php'); ?>
    <!--footer-area end-->
    <!-- JS here -->
    <script data-cfasync="false" src="../../../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
    <script src="assets/js/vendor/modernizr-3.5.0.min.js"></script>
    <script src="assets/js/vendor/jquery-1.12.4.min.js"></script>
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/owl.carousel.min.js"></script>
    <script src="assets/js/isotope.pkgd.min.js"></script>
    <script src="assets/js/slick.min.js"></script>
    <script src="assets/js/jquery.meanmenu.min.js"></script>
    <script src="assets/js/metisMenu.min.js"></script>
    <script src="assets/js/jquery.nice-select.js"></script>
    <script src="assets/js/ajax-form.js"></script>
    <script src="assets/js/wow.min.js"></script>
    <script src="assets/js/jquery.counterup.min.js"></script>
    <script src="assets/js/waypoints.min.js"></script>
    <script src="assets/js/jquery.scrollUp.min.js"></script>
    <script src="assets/js/imagesloaded.pkgd.min.js"></script>
    <script src="assets/js/jquery.magnific-popup.min.js"></script>
    <script src="assets/js/jquery.easypiechart.js"></script>
    <script src="assets/js/tilt.jquery.js"></script>
    <script src="assets/js/parallax.min.js"></script>
    <script src="assets/js/plugins.js"></script>
    <script src="assets/js/main.js"></script>
</body>

</html>