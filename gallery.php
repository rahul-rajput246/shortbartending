<?php

	require "dynamic.php";
	
	// gallery banner start..
	
	$sql = "SELECT * FROM gallery_banner ORDER BY id DESC LIMIT 1";
	$result = mysqli_query($conn,$sql);
	$data = mysqli_fetch_assoc($result);
	
	// gallery images start..
	
	$sqlimg = "SELECT * FROM gallery_img ORDER BY id DESC LIMIT 1";
	$resultimg = mysqli_query($conn,$sqlimg);
	$dataimg = mysqli_fetch_assoc($resultimg);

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

        <section class="gallery-banner" style="background-image:url('assets/images/<?= $data['gallery_banner_img']?>');">
            
			<div class="container">
                <div class="row">
                    <div class="col-12 col-sm-12 col-lg-12">
                        <div class="banner-container3">
                            <a class="button-banner-heading" href="#"><?= $data['gallery_banner_sub_heading']?></a>
                            <h1 class="sub-gallery-heading"><?= $data['gallery_banner_heading']?><br> <span> <?= $data['gallery_banner_color_heading']?></span></h1>
                            <p class="banner-para"><?= $data['gallery_banner_description']?></p>
                            <div class="banner-button-container">
                                <a class="banner-left-button" href="<?= $data['gallery_banner_btn1_url']?>"><?= $data['gallery_banner_btn1_text']?></a>
                                <a class="banner-right-button" href="<?= $data['gallery_banner_btn2_url']?>"><?= $data['gallery_banner_btn2_text']?></a>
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

        <!-- gallery Start -->

		<section class="gallery-section py-3">
		
			<div class="container">
			
				<div class="row pb-5">
					
					<div class="gallery-three-box">
						
							<a class="toggle-box active" data-target="hidden1"><?= $dataimg['gallery_img_btn1_text'];?></a>
						
							<a class="toggle-box" data-target="hidden2"><?= $dataimg['gallery_img_btn2_text'];?></a>
						
							<a class="toggle-box" data-target="hidden3"><?= $dataimg['gallery_img_btn3_text'];?></a>
						
					</div>
					
				</div>
				
				
				<div class="container-hidden-box" id="hidden1">
					<div class="row">
					
						<div class="gallery-grid">	
							<div class="gallery-card">
							
								<img class="grid-first-img" alt="Elegant Wedding Cocktail Experience" src="assets/images/<?= $dataimg['gallery_img_img1'];?>" />
									<div class="overlay">
										<h3 class="grid-hover-text">
											<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 512 512" class="zoom-icon" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
												<path d="M304 192v32c0 6.6-5.4 12-12 12h-56v56c0 6.6-5.4 12-12 12h-32c-6.6 0-12-5.4-12-12v-56h-56c-6.6 0-12-5.4-12-12v-32c0-6.6 5.4-12 12-12h56v-56c0-6.6 5.4-12 12-12h32c6.6 0 12 5.4 12 12v56h56c6.6 0 12 5.4 12 12zm201 284.7L476.7 505c-9.4 9.4-24.6 9.4-33.9 0L343 405.3c-4.5-4.5-7-10.6-7-17V372c-35.3 27.6-79.7 44-128 44C93.1 416 0 322.9 0 208S93.1 0 208 0s208 93.1 208 208c0 48.3-16.4 92.7-44 128h16.3c6.4 0 12.5 2.5 17 7l99.7 99.7c9.3 9.4 9.3 24.6 0 34zM344 208c0-75.2-60.8-136-136-136S72 132.8 72 208s60.8 136 136 136 136-60.8 136-136z"></path>
											</svg>
											<?= $dataimg['gallery_img_img1_title'];?>
										</h3>
									</div>
							</div>
						
							<div class="gallery-card">
								<img class="grid-first-img" src="assets/images/<?= $dataimg['gallery_img_img2'];?>" />
								<div class="overlay">
										<h3 class="grid-hover-text">
											<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 512 512" class="zoom-icon" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
												<path d="M304 192v32c0 6.6-5.4 12-12 12h-56v56c0 6.6-5.4 12-12 12h-32c-6.6 0-12-5.4-12-12v-56h-56c-6.6 0-12-5.4-12-12v-32c0-6.6 5.4-12 12-12h56v-56c0-6.6 5.4-12 12-12h32c6.6 0 12 5.4 12 12v56h56c6.6 0 12 5.4 12 12zm201 284.7L476.7 505c-9.4 9.4-24.6 9.4-33.9 0L343 405.3c-4.5-4.5-7-10.6-7-17V372c-35.3 27.6-79.7 44-128 44C93.1 416 0 322.9 0 208S93.1 0 208 0s208 93.1 208 208c0 48.3-16.4 92.7-44 128h16.3c6.4 0 12.5 2.5 17 7l99.7 99.7c9.3 9.4 9.3 24.6 0 34zM344 208c0-75.2-60.8-136-136-136S72 132.8 72 208s60.8 136 136 136 136-60.8 136-136z"></path>
											</svg>
											<?= $dataimg['gallery_img_img2_title'];?>
										</h3>
									</div>
							</div>
							<div class="gallery-card">
								<img class="grid-first-img" src="assets/images/<?= $dataimg['gallery_img_img3'];?>" />
								<div class="overlay">
										<h3 class="grid-hover-text">
											<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 512 512" class="zoom-icon" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
												<path d="M304 192v32c0 6.6-5.4 12-12 12h-56v56c0 6.6-5.4 12-12 12h-32c-6.6 0-12-5.4-12-12v-56h-56c-6.6 0-12-5.4-12-12v-32c0-6.6 5.4-12 12-12h56v-56c0-6.6 5.4-12 12-12h32c6.6 0 12 5.4 12 12v56h56c6.6 0 12 5.4 12 12zm201 284.7L476.7 505c-9.4 9.4-24.6 9.4-33.9 0L343 405.3c-4.5-4.5-7-10.6-7-17V372c-35.3 27.6-79.7 44-128 44C93.1 416 0 322.9 0 208S93.1 0 208 0s208 93.1 208 208c0 48.3-16.4 92.7-44 128h16.3c6.4 0 12.5 2.5 17 7l99.7 99.7c9.3 9.4 9.3 24.6 0 34zM344 208c0-75.2-60.8-136-136-136S72 132.8 72 208s60.8 136 136 136 136-60.8 136-136z"></path>
											</svg>
											<?= $dataimg['gallery_img_img3_title'];?>
										</h3>
									</div>
							</div>
							<div class="gallery-card">
								<img class="grid-first-img" src="assets/images/<?= $dataimg['gallery_img_img4'];?>" />
								<div class="overlay">
										<h3 class="grid-hover-text">
											<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 512 512" class="zoom-icon" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
												<path d="M304 192v32c0 6.6-5.4 12-12 12h-56v56c0 6.6-5.4 12-12 12h-32c-6.6 0-12-5.4-12-12v-56h-56c-6.6 0-12-5.4-12-12v-32c0-6.6 5.4-12 12-12h56v-56c0-6.6 5.4-12 12-12h32c6.6 0 12 5.4 12 12v56h56c6.6 0 12 5.4 12 12zm201 284.7L476.7 505c-9.4 9.4-24.6 9.4-33.9 0L343 405.3c-4.5-4.5-7-10.6-7-17V372c-35.3 27.6-79.7 44-128 44C93.1 416 0 322.9 0 208S93.1 0 208 0s208 93.1 208 208c0 48.3-16.4 92.7-44 128h16.3c6.4 0 12.5 2.5 17 7l99.7 99.7c9.3 9.4 9.3 24.6 0 34zM344 208c0-75.2-60.8-136-136-136S72 132.8 72 208s60.8 136 136 136 136-60.8 136-136z"></path>
											</svg>
											<?= $dataimg['gallery_img_img4_title'];?>
										</h3>
									</div>
							</div>
							<div class="gallery-card">
								<img class="grid-first-img" src="assets/images/<?= $dataimg['gallery_img_img5'];?>" />
								<div class="overlay">
										<h3 class="grid-hover-text">
											<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 512 512" class="zoom-icon" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
												<path d="M304 192v32c0 6.6-5.4 12-12 12h-56v56c0 6.6-5.4 12-12 12h-32c-6.6 0-12-5.4-12-12v-56h-56c-6.6 0-12-5.4-12-12v-32c0-6.6 5.4-12 12-12h56v-56c0-6.6 5.4-12 12-12h32c6.6 0 12 5.4 12 12v56h56c6.6 0 12 5.4 12 12zm201 284.7L476.7 505c-9.4 9.4-24.6 9.4-33.9 0L343 405.3c-4.5-4.5-7-10.6-7-17V372c-35.3 27.6-79.7 44-128 44C93.1 416 0 322.9 0 208S93.1 0 208 0s208 93.1 208 208c0 48.3-16.4 92.7-44 128h16.3c6.4 0 12.5 2.5 17 7l99.7 99.7c9.3 9.4 9.3 24.6 0 34zM344 208c0-75.2-60.8-136-136-136S72 132.8 72 208s60.8 136 136 136 136-60.8 136-136z"></path>
											</svg>
											<?= $dataimg['gallery_img_img5_title'];?>
										</h3>
									</div>
							</div>
							<div class="gallery-card">
								<img class="grid-first-img" src="assets/images/<?= $dataimg['gallery_img_img6'];?>" />
								<div class="overlay">
										<h3 class="grid-hover-text">
											<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 512 512" class="zoom-icon" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
												<path d="M304 192v32c0 6.6-5.4 12-12 12h-56v56c0 6.6-5.4 12-12 12h-32c-6.6 0-12-5.4-12-12v-56h-56c-6.6 0-12-5.4-12-12v-32c0-6.6 5.4-12 12-12h56v-56c0-6.6 5.4-12 12-12h32c6.6 0 12 5.4 12 12v56h56c6.6 0 12 5.4 12 12zm201 284.7L476.7 505c-9.4 9.4-24.6 9.4-33.9 0L343 405.3c-4.5-4.5-7-10.6-7-17V372c-35.3 27.6-79.7 44-128 44C93.1 416 0 322.9 0 208S93.1 0 208 0s208 93.1 208 208c0 48.3-16.4 92.7-44 128h16.3c6.4 0 12.5 2.5 17 7l99.7 99.7c9.3 9.4 9.3 24.6 0 34zM344 208c0-75.2-60.8-136-136-136S72 132.8 72 208s60.8 136 136 136 136-60.8 136-136z"></path>
											</svg>
											<?= $dataimg['gallery_img_img6_title'];?>
										</h3>
									</div>
							</div>
							<div class="gallery-card">
								<img class="grid-first-img" src="assets/images/<?= $dataimg['gallery_img_img7'];?>" />
								<div class="overlay">
										<h3 class="grid-hover-text">
											<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 512 512" class="zoom-icon" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
												<path d="M304 192v32c0 6.6-5.4 12-12 12h-56v56c0 6.6-5.4 12-12 12h-32c-6.6 0-12-5.4-12-12v-56h-56c-6.6 0-12-5.4-12-12v-32c0-6.6 5.4-12 12-12h56v-56c0-6.6 5.4-12 12-12h32c6.6 0 12 5.4 12 12v56h56c6.6 0 12 5.4 12 12zm201 284.7L476.7 505c-9.4 9.4-24.6 9.4-33.9 0L343 405.3c-4.5-4.5-7-10.6-7-17V372c-35.3 27.6-79.7 44-128 44C93.1 416 0 322.9 0 208S93.1 0 208 0s208 93.1 208 208c0 48.3-16.4 92.7-44 128h16.3c6.4 0 12.5 2.5 17 7l99.7 99.7c9.3 9.4 9.3 24.6 0 34zM344 208c0-75.2-60.8-136-136-136S72 132.8 72 208s60.8 136 136 136 136-60.8 136-136z"></path>
											</svg>
											<?= $dataimg['gallery_img_img7_title'];?>
										</h3>
									</div>
							</div>
							<div class="gallery-card">
								<img class="grid-first-img" src="assets/images/<?= $dataimg['gallery_img_img8'];?>" />
								<div class="overlay">
										<h3 class="grid-hover-text">
											<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 512 512" class="zoom-icon" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
												<path d="M304 192v32c0 6.6-5.4 12-12 12h-56v56c0 6.6-5.4 12-12 12h-32c-6.6 0-12-5.4-12-12v-56h-56c-6.6 0-12-5.4-12-12v-32c0-6.6 5.4-12 12-12h56v-56c0-6.6 5.4-12 12-12h32c6.6 0 12 5.4 12 12v56h56c6.6 0 12 5.4 12 12zm201 284.7L476.7 505c-9.4 9.4-24.6 9.4-33.9 0L343 405.3c-4.5-4.5-7-10.6-7-17V372c-35.3 27.6-79.7 44-128 44C93.1 416 0 322.9 0 208S93.1 0 208 0s208 93.1 208 208c0 48.3-16.4 92.7-44 128h16.3c6.4 0 12.5 2.5 17 7l99.7 99.7c9.3 9.4 9.3 24.6 0 34zM344 208c0-75.2-60.8-136-136-136S72 132.8 72 208s60.8 136 136 136 136-60.8 136-136z"></path>
											</svg>
											<?= $dataimg['gallery_img_img8_title'];?>
										</h3>
									</div>
							</div>
							<div class="gallery-card">
								<img class="grid-first-img" src="assets/images/<?= $dataimg['gallery_img_img9'];?>" />
								<div class="overlay">
										<h3 class="grid-hover-text">
											<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 512 512" class="zoom-icon" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
												<path d="M304 192v32c0 6.6-5.4 12-12 12h-56v56c0 6.6-5.4 12-12 12h-32c-6.6 0-12-5.4-12-12v-56h-56c-6.6 0-12-5.4-12-12v-32c0-6.6 5.4-12 12-12h56v-56c0-6.6 5.4-12 12-12h32c6.6 0 12 5.4 12 12v56h56c6.6 0 12 5.4 12 12zm201 284.7L476.7 505c-9.4 9.4-24.6 9.4-33.9 0L343 405.3c-4.5-4.5-7-10.6-7-17V372c-35.3 27.6-79.7 44-128 44C93.1 416 0 322.9 0 208S93.1 0 208 0s208 93.1 208 208c0 48.3-16.4 92.7-44 128h16.3c6.4 0 12.5 2.5 17 7l99.7 99.7c9.3 9.4 9.3 24.6 0 34zM344 208c0-75.2-60.8-136-136-136S72 132.8 72 208s60.8 136 136 136 136-60.8 136-136z"></path>
											</svg>
											<?= $dataimg['gallery_img_img9_title'];?>
										</h3>
									</div>
							</div>
						</div>
					</div>
						
					
					
					<div class="row py-5">
					
						<div class="col-12 col-sm-12 col-md-12 col-lg-12">
							<div class="grid-no-box">
								<button class="grid-no-first-button">1</button>
								<button class="grid-no-sec-button">2</button>
								<button class="grid-no-sec-button">3</button>
								<button class="grid-no-sec-button">4</button>
							</div>
						</div>
						
					</div>
				
				</div>
				
				<!---------second gallery box---------------->
				
					<div class="container-hidden-box pb-5" id="hidden2">
					<div class="row">
					
						<div class="gallery-grid">	
							<div class="gallery-card">
							
								<img class="grid-first-img" alt="Elegant Wedding Cocktail Experience" src="assets/images/<?= $dataimg['gallery_img2_img9'];?>" />
									<div class="overlay">
										<h3 class="grid-hover-text">
											<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 512 512" class="zoom-icon" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
												<path d="M304 192v32c0 6.6-5.4 12-12 12h-56v56c0 6.6-5.4 12-12 12h-32c-6.6 0-12-5.4-12-12v-56h-56c-6.6 0-12-5.4-12-12v-32c0-6.6 5.4-12 12-12h56v-56c0-6.6 5.4-12 12-12h32c6.6 0 12 5.4 12 12v56h56c6.6 0 12 5.4 12 12zm201 284.7L476.7 505c-9.4 9.4-24.6 9.4-33.9 0L343 405.3c-4.5-4.5-7-10.6-7-17V372c-35.3 27.6-79.7 44-128 44C93.1 416 0 322.9 0 208S93.1 0 208 0s208 93.1 208 208c0 48.3-16.4 92.7-44 128h16.3c6.4 0 12.5 2.5 17 7l99.7 99.7c9.3 9.4 9.3 24.6 0 34zM344 208c0-75.2-60.8-136-136-136S72 132.8 72 208s60.8 136 136 136 136-60.8 136-136z"></path>
											</svg>
											<?= $dataimg['gallery_img2_img9_title'];?>
										</h3>
									</div>
							</div>
						
							<div class="gallery-card">
								<img class="grid-first-img" src="assets/images/<?= $dataimg['gallery_img2_img8'];?>" />
								<div class="overlay">
										<h3 class="grid-hover-text">
											<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 512 512" class="zoom-icon" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
												<path d="M304 192v32c0 6.6-5.4 12-12 12h-56v56c0 6.6-5.4 12-12 12h-32c-6.6 0-12-5.4-12-12v-56h-56c-6.6 0-12-5.4-12-12v-32c0-6.6 5.4-12 12-12h56v-56c0-6.6 5.4-12 12-12h32c6.6 0 12 5.4 12 12v56h56c6.6 0 12 5.4 12 12zm201 284.7L476.7 505c-9.4 9.4-24.6 9.4-33.9 0L343 405.3c-4.5-4.5-7-10.6-7-17V372c-35.3 27.6-79.7 44-128 44C93.1 416 0 322.9 0 208S93.1 0 208 0s208 93.1 208 208c0 48.3-16.4 92.7-44 128h16.3c6.4 0 12.5 2.5 17 7l99.7 99.7c9.3 9.4 9.3 24.6 0 34zM344 208c0-75.2-60.8-136-136-136S72 132.8 72 208s60.8 136 136 136 136-60.8 136-136z"></path>
											</svg>
											<?= $dataimg['gallery_img2_img8_title'];?>
										</h3>
									</div>
							</div>
							<div class="gallery-card">
								<img class="grid-first-img" src="assets/images/<?= $dataimg['gallery_img2_img7'];?>" />
								<div class="overlay">
										<h3 class="grid-hover-text">
											<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 512 512" class="zoom-icon" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
												<path d="M304 192v32c0 6.6-5.4 12-12 12h-56v56c0 6.6-5.4 12-12 12h-32c-6.6 0-12-5.4-12-12v-56h-56c-6.6 0-12-5.4-12-12v-32c0-6.6 5.4-12 12-12h56v-56c0-6.6 5.4-12 12-12h32c6.6 0 12 5.4 12 12v56h56c6.6 0 12 5.4 12 12zm201 284.7L476.7 505c-9.4 9.4-24.6 9.4-33.9 0L343 405.3c-4.5-4.5-7-10.6-7-17V372c-35.3 27.6-79.7 44-128 44C93.1 416 0 322.9 0 208S93.1 0 208 0s208 93.1 208 208c0 48.3-16.4 92.7-44 128h16.3c6.4 0 12.5 2.5 17 7l99.7 99.7c9.3 9.4 9.3 24.6 0 34zM344 208c0-75.2-60.8-136-136-136S72 132.8 72 208s60.8 136 136 136 136-60.8 136-136z"></path>
											</svg>
											<?= $dataimg['gallery_img2_img7_title'];?>
										</h3>
									</div>
							</div>
							<div class="gallery-card">
								<img class="grid-first-img" src="assets/images/<?= $dataimg['gallery_img2_img6'];?>" />
								<div class="overlay">
										<h3 class="grid-hover-text">
											<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 512 512" class="zoom-icon" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
												<path d="M304 192v32c0 6.6-5.4 12-12 12h-56v56c0 6.6-5.4 12-12 12h-32c-6.6 0-12-5.4-12-12v-56h-56c-6.6 0-12-5.4-12-12v-32c0-6.6 5.4-12 12-12h56v-56c0-6.6 5.4-12 12-12h32c6.6 0 12 5.4 12 12v56h56c6.6 0 12 5.4 12 12zm201 284.7L476.7 505c-9.4 9.4-24.6 9.4-33.9 0L343 405.3c-4.5-4.5-7-10.6-7-17V372c-35.3 27.6-79.7 44-128 44C93.1 416 0 322.9 0 208S93.1 0 208 0s208 93.1 208 208c0 48.3-16.4 92.7-44 128h16.3c6.4 0 12.5 2.5 17 7l99.7 99.7c9.3 9.4 9.3 24.6 0 34zM344 208c0-75.2-60.8-136-136-136S72 132.8 72 208s60.8 136 136 136 136-60.8 136-136z"></path>
											</svg>
											<?= $dataimg['gallery_img2_img6_title'];?>
										</h3>
									</div>
							</div>
							<div class="gallery-card">
								<img class="grid-first-img" src="assets/images/<?= $dataimg['gallery_img2_img5'];?>" />
								<div class="overlay">
										<h3 class="grid-hover-text">
											<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 512 512" class="zoom-icon" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
												<path d="M304 192v32c0 6.6-5.4 12-12 12h-56v56c0 6.6-5.4 12-12 12h-32c-6.6 0-12-5.4-12-12v-56h-56c-6.6 0-12-5.4-12-12v-32c0-6.6 5.4-12 12-12h56v-56c0-6.6 5.4-12 12-12h32c6.6 0 12 5.4 12 12v56h56c6.6 0 12 5.4 12 12zm201 284.7L476.7 505c-9.4 9.4-24.6 9.4-33.9 0L343 405.3c-4.5-4.5-7-10.6-7-17V372c-35.3 27.6-79.7 44-128 44C93.1 416 0 322.9 0 208S93.1 0 208 0s208 93.1 208 208c0 48.3-16.4 92.7-44 128h16.3c6.4 0 12.5 2.5 17 7l99.7 99.7c9.3 9.4 9.3 24.6 0 34zM344 208c0-75.2-60.8-136-136-136S72 132.8 72 208s60.8 136 136 136 136-60.8 136-136z"></path>
											</svg>
											<?= $dataimg['gallery_img2_img5_title'];?>
										</h3>
									</div>
							</div>
							<div class="gallery-card">
								<img class="grid-first-img" src="assets/images/<?= $dataimg['gallery_img2_img4'];?>" />
								<div class="overlay">
										<h3 class="grid-hover-text">
											<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 512 512" class="zoom-icon" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
												<path d="M304 192v32c0 6.6-5.4 12-12 12h-56v56c0 6.6-5.4 12-12 12h-32c-6.6 0-12-5.4-12-12v-56h-56c-6.6 0-12-5.4-12-12v-32c0-6.6 5.4-12 12-12h56v-56c0-6.6 5.4-12 12-12h32c6.6 0 12 5.4 12 12v56h56c6.6 0 12 5.4 12 12zm201 284.7L476.7 505c-9.4 9.4-24.6 9.4-33.9 0L343 405.3c-4.5-4.5-7-10.6-7-17V372c-35.3 27.6-79.7 44-128 44C93.1 416 0 322.9 0 208S93.1 0 208 0s208 93.1 208 208c0 48.3-16.4 92.7-44 128h16.3c6.4 0 12.5 2.5 17 7l99.7 99.7c9.3 9.4 9.3 24.6 0 34zM344 208c0-75.2-60.8-136-136-136S72 132.8 72 208s60.8 136 136 136 136-60.8 136-136z"></path>
											</svg>
											<?= $dataimg['gallery_img2_img4_title'];?>
										</h3>
									</div>
							</div>
							<div class="gallery-card">
								<img class="grid-first-img" src="assets/images/<?= $dataimg['gallery_img2_img3'];?>" />
								<div class="overlay">
										<h3 class="grid-hover-text">
											<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 512 512" class="zoom-icon" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
												<path d="M304 192v32c0 6.6-5.4 12-12 12h-56v56c0 6.6-5.4 12-12 12h-32c-6.6 0-12-5.4-12-12v-56h-56c-6.6 0-12-5.4-12-12v-32c0-6.6 5.4-12 12-12h56v-56c0-6.6 5.4-12 12-12h32c6.6 0 12 5.4 12 12v56h56c6.6 0 12 5.4 12 12zm201 284.7L476.7 505c-9.4 9.4-24.6 9.4-33.9 0L343 405.3c-4.5-4.5-7-10.6-7-17V372c-35.3 27.6-79.7 44-128 44C93.1 416 0 322.9 0 208S93.1 0 208 0s208 93.1 208 208c0 48.3-16.4 92.7-44 128h16.3c6.4 0 12.5 2.5 17 7l99.7 99.7c9.3 9.4 9.3 24.6 0 34zM344 208c0-75.2-60.8-136-136-136S72 132.8 72 208s60.8 136 136 136 136-60.8 136-136z"></path>
											</svg>
											<?= $dataimg['gallery_img2_img3_title'];?>
										</h3>
									</div>
							</div>
							<div class="gallery-card">
								<img class="grid-first-img" src="assets/images/<?= $dataimg['gallery_img2_img2'];?>" />
								<div class="overlay">
										<h3 class="grid-hover-text">
											<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 512 512" class="zoom-icon" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
												<path d="M304 192v32c0 6.6-5.4 12-12 12h-56v56c0 6.6-5.4 12-12 12h-32c-6.6 0-12-5.4-12-12v-56h-56c-6.6 0-12-5.4-12-12v-32c0-6.6 5.4-12 12-12h56v-56c0-6.6 5.4-12 12-12h32c6.6 0 12 5.4 12 12v56h56c6.6 0 12 5.4 12 12zm201 284.7L476.7 505c-9.4 9.4-24.6 9.4-33.9 0L343 405.3c-4.5-4.5-7-10.6-7-17V372c-35.3 27.6-79.7 44-128 44C93.1 416 0 322.9 0 208S93.1 0 208 0s208 93.1 208 208c0 48.3-16.4 92.7-44 128h16.3c6.4 0 12.5 2.5 17 7l99.7 99.7c9.3 9.4 9.3 24.6 0 34zM344 208c0-75.2-60.8-136-136-136S72 132.8 72 208s60.8 136 136 136 136-60.8 136-136z"></path>
											</svg>
											<?= $dataimg['gallery_img2_img2_title'];?>
										</h3>
									</div>
							</div>
							<div class="gallery-card">
								<img class="grid-first-img" src="assets/images/<?= $dataimg['gallery_img2_img1'];?>" />
								<div class="overlay">
										<h3 class="grid-hover-text">
											<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 512 512" class="zoom-icon" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
												<path d="M304 192v32c0 6.6-5.4 12-12 12h-56v56c0 6.6-5.4 12-12 12h-32c-6.6 0-12-5.4-12-12v-56h-56c-6.6 0-12-5.4-12-12v-32c0-6.6 5.4-12 12-12h56v-56c0-6.6 5.4-12 12-12h32c6.6 0 12 5.4 12 12v56h56c6.6 0 12 5.4 12 12zm201 284.7L476.7 505c-9.4 9.4-24.6 9.4-33.9 0L343 405.3c-4.5-4.5-7-10.6-7-17V372c-35.3 27.6-79.7 44-128 44C93.1 416 0 322.9 0 208S93.1 0 208 0s208 93.1 208 208c0 48.3-16.4 92.7-44 128h16.3c6.4 0 12.5 2.5 17 7l99.7 99.7c9.3 9.4 9.3 24.6 0 34zM344 208c0-75.2-60.8-136-136-136S72 132.8 72 208s60.8 136 136 136 136-60.8 136-136z"></path>
											</svg>
											<?= $dataimg['gallery_img2_img1_title'];?>
										</h3>
									</div>
							</div>
						</div>
					</div>
				
				</div>
				
				<!----------third gallery box------------------->
				
					<div class="container-hidden-box pb-5" id="hidden3">
					<div class="row">
					
						<div class="gallery-grid">	
							<div class="gallery-card">
							
								<img class="grid-first-img" alt="Elegant Wedding Cocktail Experience" src="assets/images/<?= $dataimg['gallery_img3_img3'];?>" />
									<div class="overlay">
										<h3 class="grid-hover-text">
											<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 512 512" class="zoom-icon" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
												<path d="M304 192v32c0 6.6-5.4 12-12 12h-56v56c0 6.6-5.4 12-12 12h-32c-6.6 0-12-5.4-12-12v-56h-56c-6.6 0-12-5.4-12-12v-32c0-6.6 5.4-12 12-12h56v-56c0-6.6 5.4-12 12-12h32c6.6 0 12 5.4 12 12v56h56c6.6 0 12 5.4 12 12zm201 284.7L476.7 505c-9.4 9.4-24.6 9.4-33.9 0L343 405.3c-4.5-4.5-7-10.6-7-17V372c-35.3 27.6-79.7 44-128 44C93.1 416 0 322.9 0 208S93.1 0 208 0s208 93.1 208 208c0 48.3-16.4 92.7-44 128h16.3c6.4 0 12.5 2.5 17 7l99.7 99.7c9.3 9.4 9.3 24.6 0 34zM344 208c0-75.2-60.8-136-136-136S72 132.8 72 208s60.8 136 136 136 136-60.8 136-136z"></path>
											</svg>
											<?= $dataimg['gallery_img3_img3_title'];?>
										</h3>
									</div>
							</div>
						
							<div class="gallery-card">
								<img class="grid-first-img" src="assets/images/<?= $dataimg['gallery_img3_img2'];?>" />
								<div class="overlay">
										<h3 class="grid-hover-text">
											<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 512 512" class="zoom-icon" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
												<path d="M304 192v32c0 6.6-5.4 12-12 12h-56v56c0 6.6-5.4 12-12 12h-32c-6.6 0-12-5.4-12-12v-56h-56c-6.6 0-12-5.4-12-12v-32c0-6.6 5.4-12 12-12h56v-56c0-6.6 5.4-12 12-12h32c6.6 0 12 5.4 12 12v56h56c6.6 0 12 5.4 12 12zm201 284.7L476.7 505c-9.4 9.4-24.6 9.4-33.9 0L343 405.3c-4.5-4.5-7-10.6-7-17V372c-35.3 27.6-79.7 44-128 44C93.1 416 0 322.9 0 208S93.1 0 208 0s208 93.1 208 208c0 48.3-16.4 92.7-44 128h16.3c6.4 0 12.5 2.5 17 7l99.7 99.7c9.3 9.4 9.3 24.6 0 34zM344 208c0-75.2-60.8-136-136-136S72 132.8 72 208s60.8 136 136 136 136-60.8 136-136z"></path>
											</svg>
											<?= $dataimg['gallery_img3_img2_title'];?>
										</h3>
									</div>
							</div>
							<div class="gallery-card">
								<img class="grid-first-img" src="assets/images/<?= $dataimg['gallery_img3_img1'];?>" />
								<div class="overlay">
										<h3 class="grid-hover-text">
											<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 512 512" class="zoom-icon" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
												<path d="M304 192v32c0 6.6-5.4 12-12 12h-56v56c0 6.6-5.4 12-12 12h-32c-6.6 0-12-5.4-12-12v-56h-56c-6.6 0-12-5.4-12-12v-32c0-6.6 5.4-12 12-12h56v-56c0-6.6 5.4-12 12-12h32c6.6 0 12 5.4 12 12v56h56c6.6 0 12 5.4 12 12zm201 284.7L476.7 505c-9.4 9.4-24.6 9.4-33.9 0L343 405.3c-4.5-4.5-7-10.6-7-17V372c-35.3 27.6-79.7 44-128 44C93.1 416 0 322.9 0 208S93.1 0 208 0s208 93.1 208 208c0 48.3-16.4 92.7-44 128h16.3c6.4 0 12.5 2.5 17 7l99.7 99.7c9.3 9.4 9.3 24.6 0 34zM344 208c0-75.2-60.8-136-136-136S72 132.8 72 208s60.8 136 136 136 136-60.8 136-136z"></path>
											</svg>
											<?= $dataimg['gallery_img3_img1_title'];?>
										</h3>
									</div>
							</div>
							<div class="gallery-card">
								<img class="grid-first-img" src="assets/images/<?= $dataimg['gallery_img3_img9'];?>" />
								<div class="overlay">
										<h3 class="grid-hover-text">
											<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 512 512" class="zoom-icon" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
												<path d="M304 192v32c0 6.6-5.4 12-12 12h-56v56c0 6.6-5.4 12-12 12h-32c-6.6 0-12-5.4-12-12v-56h-56c-6.6 0-12-5.4-12-12v-32c0-6.6 5.4-12 12-12h56v-56c0-6.6 5.4-12 12-12h32c6.6 0 12 5.4 12 12v56h56c6.6 0 12 5.4 12 12zm201 284.7L476.7 505c-9.4 9.4-24.6 9.4-33.9 0L343 405.3c-4.5-4.5-7-10.6-7-17V372c-35.3 27.6-79.7 44-128 44C93.1 416 0 322.9 0 208S93.1 0 208 0s208 93.1 208 208c0 48.3-16.4 92.7-44 128h16.3c6.4 0 12.5 2.5 17 7l99.7 99.7c9.3 9.4 9.3 24.6 0 34zM344 208c0-75.2-60.8-136-136-136S72 132.8 72 208s60.8 136 136 136 136-60.8 136-136z"></path>
											</svg>
											<?= $dataimg['gallery_img3_img9_title'];?>
										</h3>
									</div>
							</div>
							<div class="gallery-card">
								<img class="grid-first-img" src="assets/images/<?= $dataimg['gallery_img3_img8'];?>" />
								<div class="overlay">
										<h3 class="grid-hover-text">
											<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 512 512" class="zoom-icon" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
												<path d="M304 192v32c0 6.6-5.4 12-12 12h-56v56c0 6.6-5.4 12-12 12h-32c-6.6 0-12-5.4-12-12v-56h-56c-6.6 0-12-5.4-12-12v-32c0-6.6 5.4-12 12-12h56v-56c0-6.6 5.4-12 12-12h32c6.6 0 12 5.4 12 12v56h56c6.6 0 12 5.4 12 12zm201 284.7L476.7 505c-9.4 9.4-24.6 9.4-33.9 0L343 405.3c-4.5-4.5-7-10.6-7-17V372c-35.3 27.6-79.7 44-128 44C93.1 416 0 322.9 0 208S93.1 0 208 0s208 93.1 208 208c0 48.3-16.4 92.7-44 128h16.3c6.4 0 12.5 2.5 17 7l99.7 99.7c9.3 9.4 9.3 24.6 0 34zM344 208c0-75.2-60.8-136-136-136S72 132.8 72 208s60.8 136 136 136 136-60.8 136-136z"></path>
											</svg>
											<?= $dataimg['gallery_img3_img8_title'];?>
										</h3>
									</div>
							</div>
							<div class="gallery-card">
								<img class="grid-first-img" src="assets/images/<?= $dataimg['gallery_img3_img7'];?>" />
								<div class="overlay">
										<h3 class="grid-hover-text">
											<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 512 512" class="zoom-icon" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
												<path d="M304 192v32c0 6.6-5.4 12-12 12h-56v56c0 6.6-5.4 12-12 12h-32c-6.6 0-12-5.4-12-12v-56h-56c-6.6 0-12-5.4-12-12v-32c0-6.6 5.4-12 12-12h56v-56c0-6.6 5.4-12 12-12h32c6.6 0 12 5.4 12 12v56h56c6.6 0 12 5.4 12 12zm201 284.7L476.7 505c-9.4 9.4-24.6 9.4-33.9 0L343 405.3c-4.5-4.5-7-10.6-7-17V372c-35.3 27.6-79.7 44-128 44C93.1 416 0 322.9 0 208S93.1 0 208 0s208 93.1 208 208c0 48.3-16.4 92.7-44 128h16.3c6.4 0 12.5 2.5 17 7l99.7 99.7c9.3 9.4 9.3 24.6 0 34zM344 208c0-75.2-60.8-136-136-136S72 132.8 72 208s60.8 136 136 136 136-60.8 136-136z"></path>
											</svg>
											<?= $dataimg['gallery_img3_img7_title'];?>
										</h3>
									</div>
							</div>
							<div class="gallery-card">
								<img class="grid-first-img" src="assets/images/<?= $dataimg['gallery_img3_img6'];?>" />
								<div class="overlay">
										<h3 class="grid-hover-text">
											<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 512 512" class="zoom-icon" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
												<path d="M304 192v32c0 6.6-5.4 12-12 12h-56v56c0 6.6-5.4 12-12 12h-32c-6.6 0-12-5.4-12-12v-56h-56c-6.6 0-12-5.4-12-12v-32c0-6.6 5.4-12 12-12h56v-56c0-6.6 5.4-12 12-12h32c6.6 0 12 5.4 12 12v56h56c6.6 0 12 5.4 12 12zm201 284.7L476.7 505c-9.4 9.4-24.6 9.4-33.9 0L343 405.3c-4.5-4.5-7-10.6-7-17V372c-35.3 27.6-79.7 44-128 44C93.1 416 0 322.9 0 208S93.1 0 208 0s208 93.1 208 208c0 48.3-16.4 92.7-44 128h16.3c6.4 0 12.5 2.5 17 7l99.7 99.7c9.3 9.4 9.3 24.6 0 34zM344 208c0-75.2-60.8-136-136-136S72 132.8 72 208s60.8 136 136 136 136-60.8 136-136z"></path>
											</svg>
											<?= $dataimg['gallery_img3_img6_title'];?>
										</h3>
									</div>
							</div>
							<div class="gallery-card">
								<img class="grid-first-img" src="assets/images/<?= $dataimg['gallery_img3_img5'];?>" />
								<div class="overlay">
										<h3 class="grid-hover-text">
											<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 512 512" class="zoom-icon" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
												<path d="M304 192v32c0 6.6-5.4 12-12 12h-56v56c0 6.6-5.4 12-12 12h-32c-6.6 0-12-5.4-12-12v-56h-56c-6.6 0-12-5.4-12-12v-32c0-6.6 5.4-12 12-12h56v-56c0-6.6 5.4-12 12-12h32c6.6 0 12 5.4 12 12v56h56c6.6 0 12 5.4 12 12zm201 284.7L476.7 505c-9.4 9.4-24.6 9.4-33.9 0L343 405.3c-4.5-4.5-7-10.6-7-17V372c-35.3 27.6-79.7 44-128 44C93.1 416 0 322.9 0 208S93.1 0 208 0s208 93.1 208 208c0 48.3-16.4 92.7-44 128h16.3c6.4 0 12.5 2.5 17 7l99.7 99.7c9.3 9.4 9.3 24.6 0 34zM344 208c0-75.2-60.8-136-136-136S72 132.8 72 208s60.8 136 136 136 136-60.8 136-136z"></path>
											</svg>
											<?= $dataimg['gallery_img3_img5_title'];?>
										</h3>
									</div>
							</div>
							<div class="gallery-card">
								<img class="grid-first-img" src="assets/images/<?= $dataimg['gallery_img3_img4'];?>" />
								<div class="overlay">
										<h3 class="grid-hover-text">
											<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 512 512" class="zoom-icon" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
												<path d="M304 192v32c0 6.6-5.4 12-12 12h-56v56c0 6.6-5.4 12-12 12h-32c-6.6 0-12-5.4-12-12v-56h-56c-6.6 0-12-5.4-12-12v-32c0-6.6 5.4-12 12-12h56v-56c0-6.6 5.4-12 12-12h32c6.6 0 12 5.4 12 12v56h56c6.6 0 12 5.4 12 12zm201 284.7L476.7 505c-9.4 9.4-24.6 9.4-33.9 0L343 405.3c-4.5-4.5-7-10.6-7-17V372c-35.3 27.6-79.7 44-128 44C93.1 416 0 322.9 0 208S93.1 0 208 0s208 93.1 208 208c0 48.3-16.4 92.7-44 128h16.3c6.4 0 12.5 2.5 17 7l99.7 99.7c9.3 9.4 9.3 24.6 0 34zM344 208c0-75.2-60.8-136-136-136S72 132.8 72 208s60.8 136 136 136 136-60.8 136-136z"></path>
											</svg>
											<?= $dataimg['gallery_img3_img4_title'];?>
										</h3>
									</div>
							</div>
						</div>
					</div>
				
				</div>
				
				<!----------third gallery ends------------------>
				
			</div>
		</section>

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
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
	
	<script>
		
		$(document).ready(function(){
			
			$(".toggle-box").click(function(){
				
				$(".container-hidden-box").hide();
				$("#" + $(this).data("target")).show();
				
				$(".toggle-box").removeClass("active");
				$(this).addClass("active");
				
			});
			
		});
	
	</script>
</body>

</html>