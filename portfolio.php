<?php

    error_reporting(0);
    include "admin/conn.php";

  
    
    //fetch services
    $gallery = mysqli_query($con,"SELECT * FROM images ORDER BY id DESC");
    
     //fetch settings
    $settings = mysqli_query($con,"SELECT * FROM settings");
    $setting  = mysqli_fetch_array($settings);



?>





<!DOCTYPE html>
<html lang="en">

<!-- Mirrored from st.ourhtmldemo.com/new/Transida2/portfolio.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 21 Jan 2021 08:06:58 GMT -->
<head>


<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-N3CYKN2PN8"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-N3CYKN2PN8');
</script>


<meta charset="utf-8">
<title>Transide  Transport & Logistics HTML Template</title>
<!-- Stylesheets -->
<link href="assets/css/bootstrap.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<!-- Responsive File -->
<link href="assets/css/responsive.css" rel="stylesheet">
<!-- Color File -->
<link href="assets/css/color.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&amp;family=Yantramanav:wght@300;400;500;700;900&amp;display=swap" rel="stylesheet">

<link rel="shortcut icon" href="assets/images/favicon-2.ico" type="image/x-icon">
<link rel="icon" href="assets/images/favicon-2.ico" type="image/x-icon">

<!-- Responsive -->
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
<!--[if lt IE 9]><script src="https://cdnjs.cloudflare.com/ajax/libs/html5shiv/3.7.3/html5shiv.js"></script><![endif]-->
<!--[if lt IE 9]><script src="js/respond.js"></script><![endif]-->

<style>

.cat_img{
   height: 400px;
 
}



</style>


</head>

<body>

<div class="page-wrapper">
    <!-- Preloader -->
    <div class="loader-wrap">
        <div class="preloader"><div class="preloader-close">Preloader Close</div></div>
        <div class="layer layer-one"><span class="overlay"></span></div>
        <div class="layer layer-two"><span class="overlay"></span></div>        
        <div class="layer layer-three"><span class="overlay"></span></div>        
    </div>

    <!-- Main Header -->
    <?php include "header.php" ?>

  <!-- End Sticky Menu -->

        <!-- Mobile Menu  -->
        <div class="mobile-menu">
            <div class="menu-backdrop"></div>
            <div class="close-btn"><span class="icon flaticon-remove"></span></div>
            
            <nav class="menu-box">
                <div class="nav-logo"><a href="index.php"><img src="assets/images/klogo.png" alt="" width="100" height="100" title=""></a></div>
                <div class="menu-outer"><!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header--></div>
				<!--Social Links-->
				<div class="social-links">
					<ul class="clearfix">
						<li><a href="404.php"><span class="fab fa-twitter"></span></a></li>
						<li><a href="https://www.facebook.com/isinternationalindia?mibextid=ZbWKwL"><span class="fab fa-facebook-square"></span></a></li>
						<!--<li><a href="#"><span class="fab fa-pinterest-p"></span></a></li>-->
                        <li><a href="https://www.linkedin.com/in/is-international-792003223"><span class="fab fa-linkedin" ></span></a></li>
                        <!--<i class="fa fa-linkedin" aria-hidden="true"></i>-->
						<li><a href="https://instagram.com/isinternationalindia?igshid=YmMyMTA2M2"><span class="fab fa-instagram"></span></a></li>
						<!--<li><a href="#"><span class="fab fa-youtube"></span></a></li>-->
					</ul>
                </div>
            </nav>
        </div><!-- End Mobile Menu -->

        <div class="nav-overlay">
            <div class="cursor"></div>
            <div class="cursor-follower"></div>
        </div>
    </header>
    <!-- End Main Header -->

    <!-- Hidden Sidebar -->

    

    <!-- Page Title -->
    <section class="page-title" style="background-image: url(assets/images/background/bg-20.jpg);">
        <div class="background-text">
            <div data-parallax='{"x": 100}'>
                <div class="text-1">IS INTERNA</div>
                <div class="text-2">IS INTERNA</div>
            </div>                
        </div>
        <div class="auto-container">
            <div class="content-box">
                <div class="content-wrapper">
                    <div class="title">
                        <h1>Let Us Move You With Honesty And Greatness</h1>
                    </div>
                    <ul class="bread-crumb clearfix">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="#">Pages</a></li>
                        <li><a href="#">Portfolio</a></li>
                       <!-- <li>2 Columns</li> -->
                    </ul>
                </div>                    
            </div>
        </div>
    </section>

    <!-- Projects Section four -->
    <section class="projects-section-four">
        <div class="auto-container">
            <!--Filter-->
            <div class="filters">
                <ul class="filter-tabs filter-btns">
                    <li class="filter active" data-role="button" data-filter=".all">View All </li>
                    <li class="filter" data-role="button" data-filter=".cat-1">Production</li>
                    <li class="filter" data-role="button" data-filter=".cat-2">Products </li>
                    <li class="filter" data-role="button" data-filter=".cat-3">Transport</li>
                    <li class="filter" data-role="button" data-filter=".cat-4">Partenership</li>
                    <li class="filter" data-role="button" data-filter=".cat-5">Tourism</li>
                    <li class="filter" data-role="button" data-filter=".cat-6">Web Development</li>
                </ul>
            </div>


                
            <!--Sortable Galery-->
            <div class="sortable-masonry">
                
                <div class="items-container row">


                    <!-- Project Block -->
                     <?php
                        while($row=mysqli_fetch_array($gallery)){
                    ?>
                    <div class="col-md-5 project-block-three masonry-item all cat-<?php echo $row['categori'];?>">
                        <div class="inner-box">
                            <div class="image">
                                <img src="admin/uploads/<?php echo $row['file_name']; ?>" alt=""  class="cat_img" >
                            </div> 
                            <div class="overlay">
                                <div class="lower-content">
                                    <!--div class="category">FREIGHT FORWARDING</div-->
                                    <h4><?php echo $row['filetitle']; ?></h4>
                                    <div class="link-btn">
                                        <a href="admin/uploads/<?php echo $row['file_name']; ?>" class="lightbox-image" data-fancybox="gallery"><span class="flaticon-full-size"></span></a>
                                       <!-- <a href="portfolio-details.html"><span class="flaticon-right-arrow-6"></span></a> -->
                                    </div>
                                </div>
                            </div>                           
                        </div>
                    </div>
                <?php } ?>
                   


                </div>
            </div>
            <div class="load-more text-center mt-30 mb-30">
                <a href="portfolio.php" class="theme-btn btn-style-one"><span><i class="flaticon-up-arrow"></i>Load More</span></a>
            </div>
        </div>
    </section>

    

    <!--Main Footer-->
    <?php include "footer.php" ?>
    <!--End Main Footer-->

   
<!--End pagewrapper-->

<!--Scroll to top-->
<div class="scroll-to-top scroll-to-target" data-target="html"><span class="flaticon-right-arrow-6"></span></div>

<script src="assets/js/jquery.js"></script>
<script src="assets/js/popper.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/bootstrap-select.min.js"></script>
<script src="assets/js/jquery.fancybox.js"></script>
<script src="assets/js/isotope.js"></script>
<script src="assets/js/owl.js"></script>
<script src="assets/js/appear.js"></script>
<script src="assets/js/wow.js"></script>
<script src="assets/js/lazyload.js"></script>
<script src="assets/js/scrollbar.js"></script>
<script src="assets/js/TweenMax.min.js"></script>
<script src="assets/js/swiper.min.js"></script>
<script src="assets/js/jquery.polyglot.language.switcher.js"></script>
<script src="assets/js/jquery.ajaxchimp.min.js"></script>
<script src="assets/js/parallax-scroll.js"></script>

<script src="assets/js/script.js"></script>


</body>

<!-- Mirrored from st.ourhtmldemo.com/new/Transida2/portfolio.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 21 Jan 2021 08:07:10 GMT -->
</html>













