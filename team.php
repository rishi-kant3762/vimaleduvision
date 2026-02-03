<?php
include('./admin/Connections/conn.php');
?>
<?php
$query_team = "SELECT * FROM team ORDER BY teamID ASC";
$result_team = mysqli_query($conn, $query_team);
?>

<!doctype html>
<html class="no-js" lang="">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Vimal Edu Vision</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" type="image/x-icon" href="template/enacare/enacare/assets/img/favicon.ico/">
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
                                <h2 class="page-title">Our Team</h2>
                                <ul class="breadcrumb-list">
                                    <li><a href="index.php">Home <i class="far fa-chevron-right"></i></a></li>
                                    <li><a href="#">Our Team</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--page-title-area end-->


        <section class="join-volunteer-area pos-rel pt-130 pb-100">
            <div class="container">
                <div class="row">
                    <?php while ($row = mysqli_fetch_assoc($result_team)) { ?>
                        <div class="col-md-6">
                            <div class="card" style="margin-bottom: 20px;">
                                <img src="./admin/uploads/team/<?php echo $row['teamImage']; ?>" class="card-img-top img-fluid" alt="<?php echo $row['teamName']; ?>">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $row['teamName']; ?></h5>
                                <h6 class="card-subtitle mb-2 text-muted"><?php echo $row['teamTitle']; ?></h6>
                                <p class="card-text"><?php echo $row['teamDes']; ?></p>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </section>
        <!--join-team-area start-->
        <!-- <section class="join-volunteer-area pos-rel pt-130 pb-100">
            <div class="container">
                <div class="row">
                    <div class="col-xl-6 col-lg-6 col-md-6">
                        <div class="gallery pos-rel text-center wow fadeInUp2 animated" data-wow-delay='.3s'>
                            <div class="gallery__thumb pos-rel mb-30">
                                <img src="assets/img/team/14.jpg" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6">
                        <div class="gallery pos-rel text-center wow fadeInUp2 animated" data-wow-delay='.3s'>
                            <br>
                            <p style="text-align: justify;">Rajeev Bhardwaj, Director of Vimal Edu Vision, is a passionate social worker dedicated to uplifting underprivileged communities. With years of grassroots experience, he leads the organization with compassion, vision, and integrity—ensuring impactful support in education, health, and nutrition for those in need across urban and rural areas.</p>
                            <h3>Director</h3>
                        </div>
                        <h4>👉Compassionate Leadership for Social Change</h4>
                        <h4>👉Grassroots Experience, Ground-Level Impact</h4>
                        <h4>👉Champion of Education & Health Equity</h4>
                        <h4>👉Visionary Direction for Inclusive Growth</h4>
                        <h4>👉Inspiring Teamwork and Volunteerism</h4>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6">
                        <div class="gallery pos-rel text-center wow fadeInUp2 animated" data-wow-delay='.3s'>
                            <br>
                            <p style="text-align: justify;">Pramit Mishra, President of Vimal Edu Vision, is a dynamic leader committed to creating lasting social impact. With a strong background in community development and nonprofit leadership, he has dedicated his life to empowering marginalized families through education, healthcare, and food support. Under his guidance, the organization has expanded its outreach, built trusted partnerships, and transformed hundreds of lives. Pramit believes in action-driven change and leads by example—whether it’s organizing relief efforts, mobilizing volunteers, or building sustainable programs. His compassion, strategic vision, and unwavering dedication continue to inspire the team and bring hope to the communities they serve.</p>
                            <h3>President</h3>
                        </div>
                        <h4>👉Compassionate Leadership for Social Change</h4>
                        <h4>👉Grassroots Experience, Ground-Level Impact</h4>
                        <h4>👉Champion of Education & Health Equity</h4>
                        <h4>👉Visionary Direction for Inclusive Growth</h4>
                        <h4>👉Inspiring Teamwork and Volunteerism</h4>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6">
                        <div class="gallery pos-rel text-center wow fadeInUp2 animated" data-wow-delay='.3s'>
                            <div class="gallery__thumb pos-rel mb-30">
                                <img src="assets/img/team/20.jpg" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6">
                        <div class="gallery pos-rel text-center wow fadeInUp2 animated" data-wow-delay='.3s'>
                            <div class="gallery__thumb pos-rel mb-30">
                                <img src="assets/img/team/16.jpg" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6">
                        <br>
                        <div class="gallery pos-rel text-center wow fadeInUp2 animated" data-wow-delay='.3s'>
                            <br>
                            <h1>Volunteer Mohit Chauhan</h1>
                            <p>Mohit Chauhan, Health Support Volunteer at Vimal Edu Vision, plays a vital role in bringing medical assistance to underserved communities. Passionate about public health, he actively participates in organizing health camps, distributing medicines, and supporting emergency medical cases. Mohit’s dedication, empathy, and hands-on involvement make him a trusted pillar in our healthcare outreach efforts, ensuring timely help reaches those who need it most. </p>
                            <h2>Health Support Volunteer</h2>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6">
                        <br>
                        <div class="gallery pos-rel text-center wow fadeInUp2 animated" data-wow-delay='.3s'>
                            <br>
                            <h1>Volunteer Shive Raj Sharma</h1>
                            <p>Shive Raj Sharma, Education Support Incharge at Vimal Edu Vision, is deeply committed to transforming young lives through learning. With a strong background in academic outreach and child development, he oversees school enrollments, tuition programs, and educational resource distribution. His consistent efforts ensure that underprivileged children not only gain access to education but also receive the guidance and support they need to succeed. Shive Raj’s leadership, compassion, and focus on inclusive growth make him an integral force in driving the organization's mission to build brighter futures through education.</p>
                            <h2>Education Support Incharge </h2>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6">
                        <div class="gallery pos-rel text-center wow fadeInUp2 animated" data-wow-delay='.3s'>
                            <div class="gallery__thumb pos-rel mb-30">
                                <img src="assets/img/team/15.jpg" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-6 col-md-6">
                        <div class="gallery pos-rel text-center wow fadeInUp2 animated" data-wow-delay='.3s'>
                            <div class="gallery__thumb pos-rel mb-30">
                                <img src="assets/img/team/17.jpg" alt="">
                            </div>
                            <h3>Sr. Volunteer</h3>
                            <p>Riya Pundir is a dedicated senior volunteer known for her active involvement in education drives and awareness campaigns. Her leadership and compassion consistently inspire both children and fellow volunteers.</p>
                            <h2>Riya Pundir</h2>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-6 col-md-6">
                        <div class="gallery pos-rel text-center wow fadeInUp2 animated" data-wow-delay='.3s'>
                            <div class="gallery__thumb pos-rel mb-30">
                                <img src="assets/img/team/18.jpg" alt="">
                            </div>
                            <h3>Sr. Volunteer</h3>
                            <p>Tulsi Tripathi brings energy and empathy to every initiative, especially women and child welfare programs. Her ability to connect with the community makes her a valuable asset to our mission.</p>
                            <h2>Tulsi Tripathi</h2>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-6 col-md-6">
                        <div class="gallery pos-rel text-center wow fadeInUp2 animated" data-wow-delay='.3s'>
                            <div class="gallery__thumb pos-rel mb-30">
                                <img src="assets/img/team/19.jpg" alt="">
                            </div>
                            <h3>Sr. Volunteer</h3>
                            <p>Bhavna Chauhan tirelessly supports health and food distribution activities. Her strong commitment to serving underprivileged families reflects her deep belief in making a difference through consistent.</p>
                            <h2>Bhavna Chauhan</h2>
                        </div>
                    </div>
                </div>
            </div>
        </section> -->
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
                            <a class="theme_btn theme_btn_bg" href="about.php">Read more <span>
                                    <i class="fas fa-heart"></i></span></a>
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