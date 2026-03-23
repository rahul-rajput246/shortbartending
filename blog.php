<?php
	require "db.php";
	
	$sqlbanner = "SELECT * FROM blogpage WHERE blogPage_status = 0 AND blogPage_category = 1 
	ORDER BY blog_id DESC LIMIT 4";
	$result = mysqli_query($conn,$sqlbanner);
	
	//$sqlblog = "SELECT * FROM blogpage WHERE blogPage_status = 0 AND blogPage_category = 0 
	//ORDER BY blog_id DESC";
	//$resultblog = mysqli_query($conn,$sqlblog);
	
	$limit = 9;
	
	$page = isset($_GET['page']) ? $_GET['page'] : 1;
	$page_start = ($page - 1) * $limit;
	$sqlblog = "SELECT * FROM blogpage WHERE blogPage_status = 0 AND blogPage_category = 0 ORDER BY blog_id DESC LIMIT $page_start,$limit";
	$resultblog = mysqli_query($conn,$sqlblog);
	
	$total_query = "SELECT COUNT(blog_id) AS total FROM blogpage WHERE blogPage_status = 0 
	AND blogPage_category = 0";
	$total_result = mysqli_query($conn,$total_query);
	$page_row = mysqli_fetch_assoc($total_result);
	$total_rows = $page_row['total'];
	
	$total_pages = ceil($total_rows / $limit);
	
	// Active inActive 
	
	
	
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
	
	<!--------slick sliders link--------------------->
	<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css"/>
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

        <section class="contact-banner" style="background-image:url('assets/images/contact-img.png')">
		
            <div class="container">
                <div class="row">
                    <div class="col-12 col-sm-12 col-lg-12">
                        <div class="banner-container4">
                            <a class="button-banner-heading" href="#">OUR BLOG</a>
								<div class="banner-heading-box">
									<h1 class="sub-contact-heading">Behind The<span><br>
									Bar Blog</span></h1>
								</div>
                        </div>

                    </div>
					
                </div>
            </div>
			
			<div class="hero-wave2">
				<svg class="hero-wave-img" viewBox="0 0 1440 120" preserveAspectRatio="none">
					<path d="M0,60 C240,120 480,0 720,30 960,60 1200,120 1440,80 L1440,120 L0,120 Z" fill="#ffffff"></path>
				</svg>
			</div>
			
        </section>

        <!-- banner end -->
		
		<section class="aside-section">

			<div class="container-fluid">

				<div class="row">


			<!-----------Right Side Start----------------------->

			<div class="col-lg-12 col-md-12">

				<div class="right-blog-box">

					<h3 class="side-title">Popular Blogs</h3>
					
					<div class="blog-grid">
					
						<?php 
						
							while($datablog = mysqli_fetch_assoc($resultblog)){
						
						?>
					
						<div class="blog-card">
							<a class="pic-link" href="blogContent.php?blog_id=<?= $datablog['blog_id'];?>">
								<img src="assets/images/<?= $datablog['blogPage_img'];?>">
								<h5><?= $datablog['blogPage_title'];?></h5>
								<p><?= $datablog['blogPage_sub_title'];?></p>
								<a href="blogContent.php?blog_id=<?= $datablog['blog_id'];?>" class="blog-a">Learn more</a>
							</a>
						</div>
						
						<?php 
						
							}
						
						?>

					</div>	

				</div>
				
				<!-----------Pagination Start-------------------->
				
					<div class="row">
						<div class="col-md-12 col-lg-12">
							
							<div class="pagination-row">
								<div class="pagination-box">
									<?php
										if($page > 1){
									?>
										<a class="pegination-btn" href="blog.php?page=<?= $page-1 ?>">Previous</a>
									<?php
										}
									?>
									
									<?php 
										for($i=1; $i <= $total_pages;$i++){
									?>
										<a class="pegination-no" href="blog.php?page=<?= $i ?>"><?= $i?></a>
									<?php
										}
									?>
									
									<?php 
										if($page < $total_pages){
									?>
									<a class="pegination-btn" href="blog.php?page=<?= $page+1 ?>">Next</a>
									<?php 
										}
									?>
								</div>
							</div>
							
						</div>
					</div>

			</div>

			<!-----------Right Side Ends----------------------->

				</div>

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
	<!--------slick sliders link--------------------->
	
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	
				
    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>