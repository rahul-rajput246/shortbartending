<?php

	require "db.php";
	
	// banner section start..
	
	$serviceBanner = "SELECT * FROM service_banner ORDER BY id DESC LIMIT 1";
	$resultService = mysqli_query($conn,$serviceBanner);
	$dataService = mysqli_fetch_assoc($resultService);
	
	// service section start..
	
	$serviceS = "SELECT * FROM service_s ORDER BY id DESC LIMIT 1";
	$resultS = mysqli_query($conn,$serviceS);
	$dataS = mysqli_fetch_assoc($resultS);
	
	// What our client says section start..
	
	$servicereview = "SELECT * FROM service_review ORDER BY id DESC LIMIT 1";
	$resultreview = mysqli_query($conn,$servicereview);
	$datareview = mysqli_fetch_assoc($resultreview);
	
	// book your event section start..
	
	$servicebook = "SELECT * FROM service_book ORDER BY id DESC LIMIT 1";
	$resultbook = mysqli_query($conn,$servicebook);
	$databook = mysqli_fetch_assoc($resultbook);
	
	// FAQ section start..
	
	$servicefaq = "SELECT * FROM service_faq ORDER BY id DESC LIMIT 1";
	$resultfaq = mysqli_query($conn,$servicefaq);
	$datafaq = mysqli_fetch_assoc($resultfaq);
	
	// Git section start..
	
	$servicegit = "SELECT * FROM service_git ORDER BY id DESC LIMIT 1";
	$resultgit = mysqli_query($conn,$servicegit);
	$datagit = mysqli_fetch_assoc($resultgit);
	
	

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Short Bartending</title>
    <link rel="stylesheet" href="style.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <main>
        <!-- header-start -->

        <header class="first-header">
            <div class="container">
                <div class="row">
                    <div class="col-12 col-sm-4 col-md-4 col-lg-4">
                        <div class="first-nav-box">
                            <nav class="navbar navbar-expand-lg bg-transparent">
                                <div class="collapse navbar-collapse" id="navbarText">
                                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                                        <li class="nav-item">
                                            <a class="nav-link" href="home.php">HOME</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="services.php">SERVICES</a>
                                        </li>
                                        <li class="nav-item">
                                             <a class="nav-link" aria-current="page" href="gallery.php">GALLERY</a>
                                        </li>
                                    </ul>
                                </div>
                            </nav>
                        </div>
                    </div>

                    <div class="col-12 col-sm-4 col-md-4 col-lg-4">

                        <div class="logo-box">
                            <img src="assets/images/logo.webp" alt="Short Bartending Logo" class="logo-image">
                        </div>

                    </div>

                    <div class="col-12 col-sm-4 col-md-4 col-lg-4">
                        <div class="sec-nav-box">
                            <nav class="navbar navbar-expand-lg bg-transparent">
                                <div class="collapse navbar-collapse" id="navbarText">
                                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                                        <li class="nav-item">
                                            <a class="nav-link" aria-current="page" href="blog.php">BLOG</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="contact.php">CONTACTS</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="getquote.php">GET QUOTE</a>
                                        </li>
                                    </ul>
                                </div>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

        </header>

        <!-- header-end -->

        <!-----second header start--------->

        <header class="second-header">
            <div class="container">
                <div class="row">

                    <div class="col-6 col-sm-6 col-md-6 col-lg-6">

                        <div class="sec-logo-box">
                            <img src="assets/images/logo.webp" alt="Short Bartending Logo" class="logo-image">
                        </div>

                    </div>

                    <div class="col-6 col-sm-6 col-md-6 col-lg-6">
                        <div class="sec-nav-box">
                            <a class="btn" data-bs-toggle="offcanvas" href="#offcanvasExample" role="button"
                                aria-controls="offcanvasExample">
                                <i class="bi bi-list"></i>
                            </a>
                            <div class="offcanvas offcanvas-start bg-black" tabindex="-1" id="offcanvasExample"
                                aria-labelledby="offcanvasExampleLabel">
                                <div class="offcanvas-header">
                                    <img src="assets/images/logo.webp" alt="Short Bartending Logo" class="logo-image">
                                    <button type="button" class="btn-close bg-white" data-bs-dismiss="offcanvas"
                                        aria-label="Close"></button>
                                </div>
                                <div class="offcanvas-body">
                                    <div class="dropdown mt-3">
                                        <ul class="dropdown-nev">
                                            <li><a class="dropdown-nev-item" href="home.php">HOME</a></li>
                                            <li><a class="dropdown-nev-item" href="services.php">SERVICES</a></li>
                                            <li><a class="dropdown-nev-item" href="contact.php">CONTACT</a></li>
                                            <li><a class="dropdown-nev-item" href="#">COCKTAILS</a></li>
                                            <li><a class="dropdown-nev-item" href="gallery.php">GALLERY</a></li>
                                            <li><a class="dropdown-nev-item dropdown-button" href="getquote.php">GET QUOTE</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>
            </div>

        </header>

        <!-----second header end--------->

        <!-- banner start -->

        <section class="services-banner">
            <div class="container">
                <div class="row">
                    <div class="col-12 col-sm-12 col-lg-12">
                        <div class="banner-container2">
                            <a class="button-banner-heading" href="#">
							<?= $dataService['service_banner_sub_heading'];?></a>
                            <h1 class="sub-service-heading"><?= $dataService['service_banner_heading'];?> <br> <span> <?= $dataService['service_banner_color_heading'];?> </span></h1>
                            <p class="banner-para"><?= $dataService['service_banner_description'];?></p>
                            <div class="banner-button-container">
                                <a class="banner-left-button" 
								href="<?= $dataService['service_banner_Btn1_url'];?>">
								<?= $dataService['service_banner_Btn1_text'];?></a>
                                <a class="banner-right-button" 
								href="<?= $dataService['service_banner_Btn2_text'];?>">
								<?= $dataService['service_banner_Btn2_text'];?></a>
                            </div>
                        </div>

                    </div>



                </div>
            </div>
			
			<div class="hero-wave">
				<svg class="hero-wave-img" viewBox="0 0 1440 120" preserveAspectRatio="none">
					<path d="M0,60 C240,120 480,0 720,30 960,60 1200,120 1440,80 L1440,120 L0,120 Z" fill="#ffffff"></path>
				</svg>
			</div>
			
        </section>

        <!-- banner end -->

        <!-- Services Start -->

        <section class="services-section py-5">
            <div class="container">
                <div class="row">
                    <div class="col-12 col-sm-12 col-lg-8">
                        <div class="service-heading-box">
                            <h2 class="top-services-heading"><?= $dataS['service_s_sub_heading'];?></h2>
                            <h1 class="services-heading"><?= $dataS['service_s_heading'];?></h1>
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-lg-4">
                        <div class="service-para-box">
                            <p class="services-para"><?= $dataS['service_s_description'];?></p>
                        </div>
                    </div>
                </div>

                <div class="row py-3">

                    <div class="col-12 col-sm-12 col-lg-4 mb-3">
                        <div class="services-grid">

                            <div class="services-grid-item">
                                <div class="services-grid-item-content">
                                    <svg class="heart-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path
                                            d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z">
                                        </path>
                                    </svg>
                                </div>
                                <span class="services-grid-count">01</span>

                            </div>

                            <h3 class="services-grid-heading"><?= $dataS['service_s_box1_heading'];?></h3>
                            <p class="services-grid-para"><?= $dataS['service_s_box1_description'];?></p>
                            <a class="services-grid-link" href="#">Learn More <i class="bi bi-arrow-up-right"></i></a>
                        </div>
                    </div>


                    <div class="col-12 col-sm-12 col-lg-4 mb-3">
                        <div class="services-grid">

                            <div class="services-grid-item">
                                <div class="services-grid-item-content">
                                    <svg class="heart-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M5.8 11.3 2 22l10.7-3.79"></path>
                                        <path d="M4 3h.01"></path>
                                        <path d="M22 8h.01"></path>
                                        <path d="M15 2h.01"></path>
                                        <path d="M22 20h.01"></path>
                                        <path
                                            d="m22 2-2.24.75a2.9 2.9 0 0 0-1.96 3.12c.1.86-.57 1.63-1.45 1.63h-.38c-.86 0-1.6.6-1.76 1.44L14 10">
                                        </path>
                                        <path d="m22 13-.82-.33c-.86-.34-1.82.2-1.98 1.11c-.11.7-.72 1.22-1.43 1.22H17">
                                        </path>
                                        <path d="m11 2 .33.82c.34.86-.2 1.82-1.11 1.98C9.52 4.9 9 5.52 9 6.23V7"></path>
                                        <path
                                            d="M11 13c1.93 1.93 2.83 4.17 2 5-.83.83-3.07-.07-5-2-1.93-1.93-2.83-4.17-2-5 .83-.83 3.07.07 5 2Z">
                                        </path>
                                    </svg>
                                </div>
                                <span class="services-grid-count">02</span>
                            </div>
                             <h3 class="services-grid-heading"><?= $dataS['service_s_box2_heading'];?></h3>
                            <p class="services-grid-para"><?= $dataS['service_s_box2_description'];?></p>
                            <a class="services-grid-link" href="#">Learn More <i class="bi bi-arrow-up-right"></i></a>

                        </div>
                    </div>

                    <div class="col-12 col-sm-12 col-lg-4 mb-3">
                        <div class="services-grid">

                            <div class="services-grid-item">
                                <div class="services-grid-item-content">
                                    <svg class="heart-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M16 20V4a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                                        <rect x="2" y="6" width="20" height="14" rx="2"></rect>
                                    </svg>
                                </div>
                                <span class="services-grid-count">03</span>
                            </div>
                             <h3 class="services-grid-heading"><?= $dataS['service_s_box3_heading'];?></h3>
                            <p class="services-grid-para"><?= $dataS['service_s_box3_description'];?></p>
                            <a class="services-grid-link" href="#">Learn More <i class="bi bi-arrow-up-right"></i></a>
                        </div>
                    </div>

                </div>
            </div>

        </section>

        <!---- Services end------->

        <!---- What our clients says Start------->

        <section class="testimonial-section py-5">
            <div class="container">

                <div class="row">
                    
					<div class="col-12 col-sm-12 col-lg-6 col-md-6">
						<div class="contails-sub">
							<h2 class="cocktails-heading woc-sub-heading"><?= $datareview['service_review_sub_heading'];?></h2>
							<h1 class="sub-woc-heading"><?= $datareview['service_review_heading'];?></h1>
						</div>
					</div>
					<div class="col-12 col-sm-12 col-lg-6 col-md-6">
						<div class="wcs">
							<a class="wcs-text-button" href="<?= $datareview['service_review_btn_url'];?>"><?= $datareview['service_review_btn_text'];?></a>
						</div>
					</div>
					
                </div>

                <div class="row py-3">
                    <div class="col-12 col-sm-12 col-lg-4">
                        <div class="sub-col-testimonial">
                            <svg class="comma-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path
                                    d="M16 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z">
                                </path>
                                <path
                                    d="M5 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z">
                                </path>
                            </svg>
                            <div class="star-icon-box">
                                <svg class="star-icon-one" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path
                                        d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z">
                                    </path>
                                </svg>
                                <svg class="star-icon-one" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path
                                        d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z">
                                    </path>
                                </svg>
                                <svg class="star-icon-one" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path
                                        d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z">
                                    </path>
                                </svg>
                                <svg class="star-icon-one" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path
                                        d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z">
                                    </path>
                                </svg>
                                <svg class="star-icon-one" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path
                                        d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z">
                                    </path>
                                </svg>
                            </div>

                            <p class="testimonial-para"><?= $datareview['service_review_box1_description'];?></p>

                            <div class="testimonial-down-para-box">
                                <h3 class="testimonial-down-heading"><?= $datareview['service_review_box1_name'];?></h3>
                                <p class="testimonial-down-para"><?= $datareview['service_review_box1_type'];?></p>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-12 col-lg-4">
                        <div class="sub-col-testimonial">
                            <svg class="comma-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path
                                    d="M16 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z">
                                </path>
                                <path
                                    d="M5 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z">
                                </path>
                            </svg>
                            <div class="star-icon-box">
                                <svg class="star-icon-one" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path
                                        d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z">
                                    </path>
                                </svg>
                                <svg class="star-icon-one" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path
                                        d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z">
                                    </path>
                                </svg>
                                <svg class="star-icon-one" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path
                                        d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z">
                                    </path>
                                </svg>
                                <svg class="star-icon-one" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path
                                        d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z">
                                    </path>
                                </svg>
                                <svg class="star-icon-one" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path
                                        d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z">
                                    </path>
                                </svg>
                            </div>

                            <p class="testimonial-para"><?= $datareview['service_review_box2_description'];?></p>

                            <div class="testimonial-down-para-box">
                                <h3 class="testimonial-down-heading"><?= $datareview['service_review_box2_name'];?></h3>
                                <p class="testimonial-down-para"><?= $datareview['service_review_box2_type'];?></p>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-12 col-lg-4">
                        <div class="sub-col-testimonial">
                            <svg class="comma-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path
                                    d="M16 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z">
                                </path>
                                <path
                                    d="M5 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z">
                                </path>
                            </svg>
                            <div class="star-icon-box">
                                <svg class="star-icon-one" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path
                                        d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z">
                                    </path>
                                </svg>
                                <svg class="star-icon-one" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path
                                        d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z">
                                    </path>
                                </svg>
                                <svg class="star-icon-one" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path
                                        d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z">
                                    </path>
                                </svg>
                                <svg class="star-icon-one" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path
                                        d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z">
                                    </path>
                                </svg>
                                <svg class="star-icon-one" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path
                                        d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z">
                                    </path>
                                </svg>
                            </div>

                            <p class="testimonial-para"><?= $datareview['service_review_box3_description'];?></p>

                            <div class="testimonial-down-para-box">
                                <h3 class="testimonial-down-heading"><?= $datareview['service_review_box3_name'];?></h3>
                                <p class="testimonial-down-para"><?= $datareview['service_review_box3_type'];?></p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!---- Testimonial end------->

        <!---- Book Your Events Start------->

        <section class="book-events-section py-5">
            <div class="container">

                <div class="row">
                    <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                        <div class="contails-sub">
                            <h2 class="cocktails-heading"><?= $databook['service_book_sub_heading'];?></h2>
                            <h1 class="sub-cocktails-heading"><?= $databook['service_book_heading'];?></h1>
                            <P class="cocktails-heading-para"><?= $databook['service_book_description'];?></P>
                        </div>
                    </div>
                </div>

                <div class="row py-3">
                    <div class="col-12 col-sm-12 col-lg-4">
                        <div class="book-event-sub-col">
                            <div class="calendar-icon-box">
                                <svg class="calender-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                    width="26" height="26" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M8 2v4"></path>
                                    <path d="M16 2v4"></path>
                                    <rect width="18" height="18" x="3" y="4" rx="2"></rect>
                                    <path d="M3 10h18"></path>
                                </svg>
                                <span class="step-number">01</span>
                            </div>
                            <h3 class="calender-heading"><?= $databook['service_book_box1_title'];?></h3>
                            <p class="calender-para"><?= $databook['service_book_box1_description'];?></p>
                        </div>
                    </div>

                    <div class="col-12 col-sm-12 col-lg-4">
                        <div class="book-event-sub-col">
                            <div class="calendar-icon-box">
                                <svg class="calender-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                    width="26" height="26" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path
                                        d="M5.116 4.104A1 1 0 0 1 6.11 3h11.78a1 1 0 0 1 .994 1.105L17.19 20.21A2 2 0 0 1 15.2 22H8.8a2 2 0 0 1-2-1.79z">
                                    </path>
                                    <path d="M6 12a5 5 0 0 1 6 0 5 5 0 0 0 6 0"></path>
                                </svg>
                                <span class="step-number">02</span>
                            </div>
                             <h3 class="calender-heading"><?= $databook['service_book_box2_title'];?></h3>
                            <p class="calender-para"><?= $databook['service_book_box2_description'];?></p>
                        </div>
                    </div>

                    <div class="col-12 col-sm-12 col-lg-4">
                        <div class="book-event-sub-col">
                            <div class="calendar-icon-box">
                                <svg class="calender-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                    width="26" height="26" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                    <path d="M16 3.128a4 4 0 0 1 0 7.744"></path>
                                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                    <circle cx="9" cy="7" r="4"></circle>
                                </svg>
                                <span class="step-number">03</span>
                            </div>
                             <h3 class="calender-heading"><?= $databook['service_book_box3_title'];?></h3>
                            <p class="calender-para"><?= $databook['service_book_box3_description'];?></p>
                        </div>
                    </div>

                    <div class="book-event-button-box py-3">
                        <a class="banner-left-button" href="<?= $databook['service_book_btn_url'];?>">
						<?= $databook['service_book_btn_text'];?></a>
                    </div>

                </div>

            </div>
        </section>

        <!---- Book Your Events end------->

        <!---- questions section Start------->

        <section class="questions-section">
            <div class="container">

                <div class="row">

                    <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                        <div class="question-left-box">
                            <h3 class="question-left-heading"><?= $datafaq['service_faq_sub_heading'];?></h3>
                            <h2 class="question-left-sub-heading"><?= $datafaq['service_faq_heading'];?> <br> <span> <?= $datafaq['service_faq_color_heading'];?></span></h2>
                            <p class="question-left-para"><?= $datafaq['service_faq_description'];?></p>
                        </div>
                    </div>

                    <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                        <div class="question-right-box">

                            <div class="accordion accordion-flush" id="accordionFlushExample">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="flush-headingOne">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#flush-collapseOne"
                                            aria-expanded="false" aria-controls="flush-collapseOne">
                                            <?= $datafaq['service_faq_Q1'];?>
                                        </button>
                                    </h2>
                                    <div id="flush-collapseOne" class="accordion-collapse collapse"
                                        aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample">
                                        <div class="accordion-body faq-click"><?= $datafaq['service_faq_A1'];?></div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="flush-headingTwo">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo"
                                            aria-expanded="false" aria-controls="flush-collapseTwo">
                                            <?= $datafaq['service_faq_Q2'];?>
                                        </button>
                                    </h2>
                                    <div id="flush-collapseTwo" class="accordion-collapse collapse"
                                        aria-labelledby="flush-headingTwo" data-bs-parent="#accordionFlushExample">
                                        <div class="accordion-body faq-click"><?= $datafaq['service_faq_A2'];?></div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="flush-headingThree">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#flush-collapseThree"
                                            aria-expanded="false" aria-controls="flush-collapseThree">
                                            <?= $datafaq['service_faq_Q3'];?>
                                        </button>
                                    </h2>
                                    <div id="flush-collapseThree" class="accordion-collapse collapse"
                                        aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample">
                                        <div class="accordion-body faq-click"><?= $datafaq['service_faq_A3'];?></div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="flush-headingfour">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#flush-collapsefour"
                                            aria-expanded="false" aria-controls="flush-collapsefour">
                                            <?= $datafaq['service_faq_Q4'];?>
                                        </button>
                                    </h2>
                                    <div id="flush-collapsefour" class="accordion-collapse collapse"
                                        aria-labelledby="flush-headingfour" data-bs-parent="#accordionFlushExample">
                                        <div class="accordion-body faq-click"><?= $datafaq['service_faq_A4'];?></div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="flush-headingfive">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#flush-collapsefive"
                                            aria-expanded="false" aria-controls="flush-collapsefive">
                                            <?= $datafaq['service_faq_Q5'];?>
                                        </button>
                                    </h2>
                                    <div id="flush-collapsefive" class="accordion-collapse collapse"
                                        aria-labelledby="flush-headingfive" data-bs-parent="#accordionFlushExample">
                                        <div class="accordion-body faq-click"><?= $datafaq['service_faq_A5'];?></div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="flush-headingsix">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#flush-collapsesix"
                                            aria-expanded="false" aria-controls="flush-collapsesix">
                                            <?= $datafaq['service_faq_Q6'];?>
                                        </button>
                                    </h2>
                                    <div id="flush-collapsesix" class="accordion-collapse collapse"
                                        aria-labelledby="flush-headingsix" data-bs-parent="#accordionFlushExample">
                                        <div class="accordion-body faq-click"><?= $datafaq['service_faq_A6'];?></div>
                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!---- questions section end------->

        <!---- Brand Logos start------->

        <section class="brand-section-box py-5">
            <div class="container">

                <div class="row pt-5 pb-4">

                    <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                        <div class="brand-title-box">
                            <h3 class="brand-title">TRUSTED BY SYDNEY'S FINEST</h3>
                        </div>
                    </div>
                </div>

                <div class="row pb-5">
                    <div class="col-12 col-sm-4 col-md-4 col-lg-2">
                        <div class="brand-logo-box">
                            <a class="brand-logo" href="#">The Langham</a>
                        </div>
                    </div>
                    <div class="col-12 col-sm-4 col-md-4 col-lg-2">
                        <div class="brand-logo-box">
                            <a class="brand-logo" href="#">Merivale</a>
                        </div>
                    </div>
                    <div class="col-12 col-sm-4 col-md-4 col-lg-2">
                        <div class="brand-logo-box">
                            <a class="brand-logo" href="#">Crown Sydney</a>
                        </div>
                    </div>
                    <div class="col-12 col-sm-4 col-md-4 col-lg-2">
                        <div class="brand-logo-box">
                            <a class="brand-logo" href="#">Solotel</a>
                        </div>
                    </div>
                    <div class="col-12 col-sm-4 col-md-4 col-lg-2">
                        <div class="brand-logo-box">
                            <a class="brand-logo" href="#">Four Seasons</a>
                        </div>
                    </div>
                    <div class="col-12 col-sm-4 col-md-4 col-lg-2">
                        <div class="brand-logo-box">
                            <a class="brand-logo" href="#">InterContinental</a>
                        </div>
                    </div>



                </div>

            </div>
        </section>

        <!---- Brand Logos ends------->

        <!---- Get in Touch Start------->

        <section class="get-in-touch-section py-5">
            <div class="container">

                <div class="row">
                    <div class="contails-sub">
                        <h2 class="cocktails-heading"><?= $datagit['service_git_sub_heading'];?></h2>
                        <h1 class="sub-cocktails-heading"><?= $datagit['service_git_heading'];?><br> <span
                                class="highlight"><?= $datagit['service_git_color_heading'];?></span></h1>
                        <P class="cocktails-heading-para"><?= $datagit['service_git_description'];?></P>
                    </div>
                </div>

                <div class="row py-3">
                    <div class="col-12 col-sm-12 col-lg-4 mb-3">
                        <div class="get-sub-col">
                            <div class="get-sub-row">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-phone" aria-hidden="true">
                                    <path
                                        d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384">
                                    </path>
                                </svg>
                            </div>
                            <a class="get-content" href="#"><?= $datagit['service_git_phone'];?></a>
                        </div>
                    </div>

                    <div class="col-12 col-sm-12 col-lg-4 mb-3">
                        <div class="get-sub-col">
                            <div class="get-sub-row">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-phone">
                                    <rect width="20" height="16" x="2" y="4" rx="2"></rect>
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                                </svg>
                            </div>
                            <a class="get-content" href="#"><?= $datagit['service_git_email'];?></a>
                        </div>
                    </div>

                    <div class="col-12 col-sm-12 col-lg-4 mb-3">
                        <div class="get-sub-col">
                            <div class="get-sub-row">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-phone">
                                    <path
                                        d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0">
                                    </path>
                                    <circle cx="12" cy="10" r="3"></circle>
                                </svg>
                            </div>
                            <div class="get-details">
                                <a class="get-content" href="#"><?= $datagit['service_git_location'];?></a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="book-event-button-box py-3">
                    <a class="get-button" href="<?= $datagit['service_git_btn_url'];?>"><?= $datagit['service_git_btn_text'];?> <i class="bi bi-arrow-right-short"></i> </a>
                </div>

            </div>
        </section>

        <!---- Get in Touch ends------->

        <!---- footer start------->

        <footer class="footer py-3">
            <div class="container">
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-12 col-lg-4">
                        <div class="logo-box-second">
                            <img src="assets/images/logo.webp" alt="Short Bartending Logo" class="logo-image">
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-md-12 col-lg-4">
                        <div class="copyright-box">
                            <p class="copyright-text">© 2026 SHOT Bartending. All rights reserved. Sydney, Australia.
                            </p>
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-md-12 col-lg-4">
                        <div class="social-icons-box">
                            <a class="social-icon" href="#">INSTAGRAM</a>
                            <a class="social-icon" href="#">FACEBOOK</a>
                            <a class="social-icon" href="#">TIKTOK</a>
                        </div>
                    </div>
                </div>
            </div>
        </footer>

        <!---- footer end------->

    </main>
    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>