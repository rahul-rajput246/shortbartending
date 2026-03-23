<?php

	require "dynamic.php";
	
	$sql = "SELECT * FROM getquote_banner ORDER BY id DESC LIMIT 1";
	$result = mysqli_query($conn,$sql);
	$data = mysqli_fetch_assoc($result);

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

        <section class="contact-banner" style="background-image:url('assets/images/<?= $data['getquote_banner_img'];?>');">
            <div class="container">
                <div class="row">
                    <div class="col-12 col-sm-12 col-lg-12">
                        <div class="banner-container5">
                            <a class="button-banner-heading" href="#"><?= $data['getquote_banner_sub_heading'];?></a>
                            <h1 class="sub-getquote-heading"> <?= $data['getquote_banner_heading'];?>  <br> <span> <?= $data['getquote_banner_color_heading'];?></span></h1>
                        </div>

                    </div>



                </div>
            </div>
			
			<div class="hero-wave3">
				<svg class="hero-wave-img" viewBox="0 0 1440 120" preserveAspectRatio="none">
					<path d="M0,60 C240,120 480,0 720,30 960,60 1200,120 1440,80 L1440,120 L0,120 Z" fill="#ffffff"></path>
				</svg>
			</div>
			
        </section>

        <!-- banner end -->

        <!---- Get in Touch Start------->

        <section class="getquote-in-touch-section">
            <div class="container">

                <div class="row">
                    <div class="col-12 col-sm-12 col-lg-12 col-md-12">
						<p class="progress-text"> Step 1 of 5</p>
						<h2 class="step-title">Event Details</h2>
                    </div>
                </div>

                <div class="row py-3">
				
                    <div class="col-12 col-sm-12 col-md-12 col-lg-12 mb-4">
                        <label class="form-label">Number of Guests</label>
						<input class="range-input" type="range" min="1" max="200" value="100">
						<div class="range-text-box">	
							<span class="range-texts">1-60</span>
							<span class="range-texts-value">100</span>
							<span class="range-texts">161-200</span>
						</div>
                    </div>

                    <div class="col-12 col-sm-12 col-md-12 col-lg-12 mb-4">
                        <label class="form-label">Duration (service hours)</label>
						<input class="range-input" type="range" min="3" max="12" value="3">
						<div class="range-text-box">	
							<span class="range-texts">3 hours</span>
							<span class="range-texts-value">3 hours</span>
							<span class="range-texts">12 hours</span>
						</div>
						<p class="form-help-text">Minimum 3 hours service + 1 hour setup</p>
                    </div>

                    <div class="col-12 col-sm-12 col-md-12 col-lg-12 mb-4">
                        <div class="info-box">
							<p class="info-title">Step 1: Essentials (auto)</p>
							<p class="info-text">Team: 2 bartenders + bartending tools — $760</p>
						</div>
                    </div>
					
                </div>

                <div class="book-event-button-box pb-5">
                    <a class="getquote-button" href="#">Next</a>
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