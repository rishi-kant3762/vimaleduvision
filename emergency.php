<?php
include('./admin/Connections/conn.php');
?>
<?php
$query_case = "SELECT * FROM cases ORDER BY caseID ASC";
$result_case = mysqli_query($conn, $query_case);
?>

<!doctype html>
<html class="no-js" lang="">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Vimal Edu Vision</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">


    <link rel="shortcut icon" type="image/x-icon" href="https://devsnews.com/template/enacare/enacare/assets/img/favicon.ico/">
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
    <!-- slide-bar end -->

    <main>

        <!--page-title-area start-->
        <section class="page-title-area" style="background-image: url(assets/img/bg/08.jpg);">
            <div class="container">
                <div class="row">
                    <div class="col-xl-4 offset-xl-4">
                        <div class="page-title-wrapper text-center pt-125">
                            <div class="page-title-box">
                                <h2 class="page-title">Emergency Case</h2>
                                <ul class="breadcrumb-list">
                                    <li><a href="index.php">Home <i class="far fa-chevron-right"></i></a></li>
                                    <li><a href="#">Emergency Case</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--page-title-area end-->

        <section class="testimonial-area-02 testimonila-area-03 pt-130 pb-180">
            <div class="container">
                <div class="row">
                    <div class="col-xl-8 offset-xl-2">
                        <div class="section-title text-center mb-90 pl-50 pr-50 wow fadeInUp2 animated" data-wow-delay='.1s'>

                            <h2> Vimal Edu Vision Emergency Case
                            </h2>
                        </div>
                    </div>
                </div>

                <div class="testimonial-wrapper-03">
                    <div class="row testtimonial-item-active">
                        <?php while ($row = mysqli_fetch_assoc($result_case)) { ?>
                            <div class="col-xl-6 testimonial-item-02 d-md-flex align-items-center wow fadeInUp2 animated"
                                data-wow-delay='.3s'>

                                <div class="cases grey-bg2 mb-30 wow fadeInUp2 animated" data-wow-delay='.3s'>
                                    <div class="cases__box pos-rel">
                                        <div class="cases__box--img">
                                            <img src="./admin/uploads/pics/<?php echo $row['casePics']; ?>" class="card-img-top img-fluid" alt="<?php echo $row['casePics']; ?>">
                                            <!-- <img src="assets/img/cases/emergency1.jpg" alt=""> -->
                                        </div>
                                        <ul class="cases__tag white-bg">
                                            <li>
                                                <div class="cases--author d-flex align-items-center">

                                                    <a href="tel:+919310105965">
                                                        <h4 class="semi-02-title ml-15" style="text-align: center;"> <?php echo $row['casename']; ?></h4>
                                                    </a>
                                                </div>
                                            </li>
                                            <li>
                                                <a class="theme_btn theme_btn_bg d-btn" href="donation.php">Donate</a>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="cases__content">
                                        <div class="cases-progress mb-25">
                                            <p class="funding">Raised <span>8420</span></p>
                                            <div class="progress">
                                                <div class="progress-bar wow fadeInLeft animated" data-wow-delay="0.3s" role="progressbar" style="width: 75%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">
                                                    <h5>95%</h5>
                                                </div>
                                            </div>
                                        </div>
                                        <h3><a href="donation.php"> Emergency Kidney Surgery Required</a></h3>
                                        <p style="text-align: justify;"><?php echo $row['caseDetails']; ?>

                                        </p>
                                    </div>
                                    <div class="container" style="text-align: center;">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <a href=""><button class="btn btn-danger"><?php echo $row['caseDocuments    '] ?>Download Brochure</button></a>

                                            </div>
                                            <div class="col-lg-6">

                                                <a href="donation.php"> <button class="btn btn-success">Donate Now</button></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                        <!-- <div class="col-xl-6 testimonial-item-02 d-md-flex align-items-center wow fadeInUp2 animated"
                            data-wow-delay='.3s'>
                            <div class="cases grey-bg2 mb-30 wow fadeInUp2 animated" data-wow-delay='.3s'>
                                <div class="cases__box pos-rel">
                                    <div class="cases__box--img">
                                        <img src="assets/img/cases/emergency4.jpg" alt="">
                                    </div>
                                    <ul class="cases__tag white-bg">
                                        <li>
                                            <div class="cases--author d-flex align-items-center">

                                                <a href="tel:+919310105965">
                                                    <h4 class="semi-02-title ml-15" style="text-align: center;"> Call Now</h4>
                                                </a>
                                            </div>
                                        </li>
                                        <li>
                                            <a class="theme_btn theme_btn_bg d-btn" href="donation.php">Donate</a>
                                        </li>
                                    </ul>
                                </div>
                                <div class="cases__content">
                                    <div class="cases-progress mb-25">
                                        <p class="funding">Raised <span>8420</span></p>
                                        <div class="progress">
                                            <div class="progress-bar wow fadeInLeft animated" data-wow-delay="0.3s" role="progressbar" style="width: 75%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">
                                                <h5>85%</h5>
                                            </div>
                                        </div>
                                    </div>
                                    <h3><a href="donation.php"> Accident Survivor Needs ICU Care</a></h3>
                                    <p style="text-align: justify;">A daily wage worker met with a road accident and is in critical condition. ICU treatment and surgeries are unaffordable for the family. Support is urgently required.

                                    </p>
                                </div>
                                <div class="container" style="text-align: center;">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <a href=""><button class="btn btn-danger">Download Brochure</button></a>

                                        </div>
                                        <div class="col-lg-6">

                                            <a href="donation.php"> <button class="btn btn-success">Donate Now</button></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> -->
                        <!-- <div class="col-xl-6 testimonial-item-02 d-md-flex align-items-center wow fadeInUp2 animated"
                            data-wow-delay='.3s'>
                            <div class="cases grey-bg2 mb-30 wow fadeInUp2 animated" data-wow-delay='.3s'>
                                <div class="cases__box pos-rel">
                                    <div class="cases__box--img">
                                        <img src="assets/img/cases/emergency3.jpg" alt="">
                                    </div>
                                    <ul class="cases__tag white-bg">
                                        <li>
                                            <div class="cases--author d-flex align-items-center">

                                                <a href="tel:+919310105965">
                                                    <h4 class="semi-02-title ml-15" style="text-align: center;"> Call Now</h4>
                                                </a>
                                            </div>
                                        </li>
                                        <li>
                                            <a class="theme_btn theme_btn_bg d-btn" href="donation.php">Donate</a>
                                        </li>
                                    </ul>
                                </div>
                                <div class="cases__content">
                                    <div class="cases-progress mb-25">
                                        <p class="funding">Raised <span>8420</span></p>
                                        <div class="progress">
                                            <div class="progress-bar wow fadeInLeft animated" data-wow-delay="0.3s" role="progressbar" style="width: 75%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">
                                                <h5>75%</h5>
                                            </div>
                                        </div>
                                    </div>
                                    <h3><a href="donation.php"> Newborn Needs Heart Operation</a></h3>
                                    <p style="text-align: justify;">A premature baby diagnosed with a heart defect requires emergency open-heart surgery. The family cannot afford the high-cost treatment. Help save this infant’s life today.

                                    </p>
                                </div>
                                <div class="container" style="text-align: center;">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <a href=""><button class="btn btn-danger">Download Brochure</button></a>

                                        </div>
                                        <div class="col-lg-6">

                                            <a href="donation.php"> <button class="btn btn-success">Donate Now</button></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> -->
                        <!-- <div class="col-xl-6 testimonial-item-02 d-md-flex align-items-center wow fadeInUp2 animated"
                            data-wow-delay='.3s'>
                            <div class="cases grey-bg2 mb-30 wow fadeInUp2 animated" data-wow-delay='.3s'>
                                <div class="cases__box pos-rel">
                                    <div class="cases__box--img">
                                        <img src="assets/img/cases/emergency2.jpg" alt="">
                                    </div>
                                    <ul class="cases__tag white-bg">
                                        <li>
                                            <div class="cases--author d-flex align-items-center">

                                                <a href="tel:+919310105965">
                                                    <h4 class="semi-02-title ml-15" style="text-align: center;"> Call Now</h4>
                                                </a>
                                            </div>
                                        </li>
                                        <li>
                                            <a class="theme_btn theme_btn_bg d-btn" href="donation.php">Donate</a>
                                        </li>
                                    </ul>
                                </div>
                                <div class="cases__content">
                                    <div class="cases-progress mb-25">
                                        <p class="funding">Raised <span>8420</span></p>
                                        <div class="progress">
                                            <div class="progress-bar wow fadeInLeft animated" data-wow-delay="0.3s" role="progressbar" style="width: 75%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">
                                                <h5>80%</h5>
                                            </div>
                                        </div>
                                    </div>
                                    <h3><a href="donation.php"> Cancer Patient Needs Chemotherapy</a></h3>
                                    <p style="text-align: justify;">A 14-year-old girl battling blood cancer needs immediate chemotherapy. The treatment must begin this week. Your donation can give her a chance to survive and recover.

                                    </p>

                                </div>
                                <div class="container" style="text-align: center;">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <a href=""><button class="btn btn-danger">Download Brochure</button></a>

                                        </div>
                                        <div class="col-lg-6">

                                            <a href="donation.php"> <button class="btn btn-success">Donate Now</button></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> -->
                    </div>
                </div>
            </div>
        </section>
        <!--about-us-area start-->
        <section class="about-area pt-130 pb-70">
            <div class="container">

            </div>
        </section>
        <!--about-us-area end-->
        <!--counter-area start-->
        <section class="counter-area theme-bg pt-130 pb-60">
            <div class="container">
                <div class="row">
                    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6">
                        <div class="counetrs mb-30 text-center wow fadeInUp2 animated" data-wow-delay='.1s'>
                            <div class="counetrs__icon mb-20"><i class="flaticon-social-care"></i></div>
                            <h1><span class="counter">85642</span></h1>
                            <p>Volunteer</p>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6">
                        <div class="counetrs mb-30 text-center wow fadeInUp2 animated" data-wow-delay='.3s'>
                            <div class="counetrs__icon mb-20"><i class="flaticon-donation"></i></div>
                            <h1><span class="counter">74523</span></h1>
                            <p>Global Partner</p>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6">
                        <div class="counetrs mb-30 text-center wow fadeInUp2 animated" data-wow-delay='.5s'>
                            <div class="counetrs__icon mb-20"><i class="flaticon-charity"></i></div>
                            <h1><span class="counter">65634</span></h1>
                            <p>Save Children</p>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6">
                        <div class="counetrs mb-30 text-center wow fadeInUp2 animated" data-wow-delay='.7s'>
                            <div class="counetrs__icon mb-20"><i class="flaticon-community"></i></div>
                            <h1><span class="counter">98563</span></h1>
                            <p>Refuge Shelter</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--counter-area end-->
        <!--what-we-area start-->
        <section class="about-area pt-130 pb-70">
            <div class="container">
                <h3>Emergency Help When It Matters Most</h3>
                <p>Emergencies strike without warning — whether it’s a medical crisis, accident, or sudden family tragedy. For underprivileged individuals, these moments can be life-threatening without support.

                    At Vimal Edu Vision, we respond quickly in urgent situations by mobilizing funds, connecting with hospitals, and providing essential help like medicines, treatments, transportation, and blood donations.

                    Your timely support can mean the difference between life and loss. We create emergency case pages for critical situations to raise awareness and collect instant donations.</p>
                <h4>mergency Case:</h4>
                <h6> Urgent Surgery Needed – Help Save a Life</h6>
                <p>A 12-year-old child is battling a severe kidney condition. Doctors recommend immediate surgery costing ₹1.2 lakhs. The family cannot afford treatment. We need your help to save this child.</p>
                <h6>Donation Acknowledgment Certificate</h6>
                <p>✅ Hospital Letter Verified
                    ✅ All Medical Reports Attached
                    ✅ Donation Gateway Linked

                    Support Now – Your Contribution </p>

            </div>
        </section>
        <!--what-we-area end-->
        <!--team-area start-->

        <!--team-area end-->
        <!--donation-area start-->

        <!--donation-area end-->
        <!--testimonial-area start-->

        <!--testimonial-area end-->
        <!--blog-area start-->

        <!--blog-area end-->
        <!--brand-area start-->

        <!--brand-area end-->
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