<?php
	
	require "dynamic.php";
	require "phpMailer.php";
	
	 // contact banner start....
	
	$sqlbanner = "SELECT * FROM contact_banner ORDER BY id DESC LIMIT 1";
	$result = mysqli_query($conn,$sqlbanner);
	$data = mysqli_fetch_assoc($result);
	
	// Get in Touch start....
	
	$sqlGit = "SELECT * FROM contact_git ORDER BY id DESC LIMIT 1";
	$resultGit = mysqli_query($conn,$sqlGit);
	$dataGit = mysqli_fetch_assoc($resultGit);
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

        <section class="contact-banner" style="background-image:url('assets/images/<?= $data['contact_banner_img'];?>');">
            <div class="container">
                <div class="row">
                    <div class="col-12 col-sm-12 col-lg-12">
                        <div class="banner-container4">
                            <a class="button-banner-heading" href="#"><?= $data['contact_banner_sub_heading'];?></a>
                            <h1 class="sub-contact-heading"><?= $data['contact_banner_heading'];?> <br> <span> <?= $data['contact_banner_color_heading'];?> </span></h1>
                            <p class="banner-para"><?= $data['contact_banner_description'];?></p>
                            <div class="banner-button-container">
                                <a class="banner-left-button" href="<?= $data['contact_banner_btn1_url'];?>"><?= $data['contact_banner_btn1_text'];?></a>
                                <a class="banner-right-button" href="<?= $data['contact_banner_btn2_url'];?>"><?= $data['contact_banner_btn2_text'];?></a>
                            </div>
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

			<section class="get_in_touch_section">
				<div class="container-fluid">
				<div class="row">
				
		<!--------------left side get in touch start------------------------>	
					
					<div class="col-md-5 col-lg-5">
						<div class="contact_left_box">
							<h2 class="cocktails-heading1"><?= $dataGit['contact_git_sub_heading'];?></h2>
							<h1 class="sub-cocktails-heading1"><?= $dataGit['contact_git_heading'];?><br> 
							<span class="highlight"><?= $dataGit['contact_git_color_heading'];?></span></h1>
							<P class="cocktails-heading-para2"><?= $dataGit['contact_git_description'];?></P>
							
							<div class="three_main_box">	
								<div class="get-sub-col-1">
									<div class="get-sub-row">
										<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
											fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
											stroke-linejoin="round" class="lucide lucide-phone" aria-hidden="true">
											<path
												d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384">
											</path>
										</svg>
									</div>
									<a class="get-content" href="#"><?= $dataGit['contact_git_phone'];?></a>
								</div>
								
								<div class="get-sub-col-1">
									<div class="get-sub-row">
										<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
											fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
											stroke-linejoin="round" class="lucide lucide-phone">
											<rect width="20" height="16" x="2" y="4" rx="2"></rect>
											<path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
										</svg>
									</div>
									<a class="get-content" href="#"><?= $dataGit['contact_git_email'];?></a>
								</div>
								
								<div class="get-sub-col-1">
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
										<a class="get-content" href="#"><?= $dataGit['contact_git_location'];?></a>
									</div>
								</div>
							</div>
							
							
						</div>
					</div>
					
		<!--------------left side get in touch ends------------------------->
		
		<!--------------right side Form get in touch start------------------------>				
					
					<div class="col-md-7 col-lg-7">
						
							<div class="contact_form_right_box">
								
								<h3>Contact Us Now!!</h3>
								
								<span class="succ_msg">
									<?php echo $successfulMsg; ?>
								</span>
							
								<form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" enctype="multipart/form-data">
									<div class="form-group">
										<label for="name">Name</label>
										<input class="contact_form" type="text" name="contact_name" placeholder="Enter your name" required>
									</div>

									<div class="form-group">
										<label for="email">Email</label>
										<input class="contact_form" type="email" name="contact_email" placeholder="Enter your email" required>
									</div>

									<div class="form-group">
										<label for="phone">Phone No.</label>
										<input class="contact_form" type="tel" name="contact_phone" placeholder="Enter your phone number" required>
									</div>

									<div class="form-group">
										<label for="subject">Subject</label>
										<input class="contact_form" type="text" name="contact_subject" placeholder="Enter subject" required>
									</div>

									<div class="form-group">
										<label for="message">Message</label>
										<textarea class="contact_form" name="contact_message" rows="5" placeholder="Write your message..." required></textarea>
									</div>
									
									<span class="mail_error"><?php echo $error; ?></span>

									<div class="form-group">
										<button type="submit" name="contact_form_btn">Send Message</button>
									</div>
								</form>
							</div>
						
					</div>
					
						
		<!--------------right side Form get in touch Ends------------------------>	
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