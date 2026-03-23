<?php

	require "dynamic.php";
	
	$sqlbanner = "SELECT * FROM blogPage WHERE blogPage_status = 0 AND blogPage_category = 1 
	ORDER BY blog_id DESC";
	$result = mysqli_query($conn,$sqlbanner);
	
	if(isset($_GET['blog_id'])){
		$blog_id = $_GET['blog_id'];
	} else {
		die("Blog ID not found");
	}
	
	$sqlcon = "SELECT * FROM blogPage WHERE blog_id = '$blog_id' ";
	$resultcon = mysqli_query($conn,$sqlcon);
	$datacon = mysqli_fetch_assoc($resultcon); 
	
	// comment query
	
	$commentSql = "SELECT * FROM blog_comment WHERE blog_id = '$blog_id' AND reply_id = 0 ORDER BY id DESC";
	$commentResult = mysqli_query($conn,$commentSql);
	
	
	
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
			
			<div class="hero-wave3">
				<svg class="hero-wave-img" viewBox="0 0 1440 120" preserveAspectRatio="none">
					<path d="M0,60 C240,120 480,0 720,30 960,60 1200,120 1440,80 L1440,120 L0,120 Z" fill="#ffffff"></path>
				</svg>
			</div>
			
        </section>

        <!-- banner end -->
		
			<section class="aside-section">

				<div class="container-fluid">

					<div class="row">

					<!-- Sidebar -->

						<div class="col-lg-4 col-md-5">
						
							<div class="main-side-box">
								<h3 class="side-title">Top Blogs</h3>

								<div class="side-bar">
								
									<?php
									
										while($row = mysqli_fetch_assoc($result)){
									
									?>

									<div class="blog-small-box">
										<a class="pic-link" href="blogContent.php?blog_id=<?= $row['blog_id'];?>">
											<div class="blog-card-img-box">		
												<img src="assets/images/<?= $row['blogPage_img'];?>">
												<div class="blog-car-title-box">	
													<h4><?= $row['blogPage_title'];?></h4>
													<p><?= $row['blogPage_sub_title'];?></p>
												</div>
											</div>
											<a href="blogContent.php?blog_id=<?= $row['blog_id'];?>" class="blog-a">Learn more</a>
										</a>
									</div>
									
									<?php
									
										}
									
									?>

								</div>

							</div>
						</div>


							<!-- Blog Content -->

						<div class="col-lg-8 col-md-7">

							<div class="single-blog">

								<img src="assets/images/<?= $datacon['blogPage_img'];?>" class="single-blog-img">

								<h1 class="single-blog-title"><?= $datacon['blogPage_title'];?></h1>

								<p class="single-blog-text"><?= $datacon['blogpage_content'];?></p>
								
								
								<!---------------All Comments Starts----------------->
								
									<div class="comments-section">
										<div class="comment_heading_box">
											<h2>Comments..</h2>
											<a class="comment_now" href="#comment_now"> Comment Now </a>
										</div>
										<?php 
											while($commentData = mysqli_fetch_assoc($commentResult)){
												
											$comment_id = $commentData['id'];
											
										?>
										   <div class="single-comment">
												<div class="comment-content">
													<h5><?= $commentData['blog_comment_name'];?></h5>
													<span class="comment-date"><?= $commentData['blog_comment_date'];?></span>

													<p>
														<?= $commentData['blog_comment_text'];?>
													</p>

													<button class="reply-btn" onclick="setReply(<?= $commentData['id'];?>)">Reply</button>
												</div>
												
												<h3 class="reply_heading">Replies..</h3>
												
												<?php
													$replySql = "SELECT * FROM blog_comment WHERE reply_id = '$comment_id'";
													$replyResult = mysqli_query($conn,$replySql);

													while($replySql = mysqli_fetch_assoc($replyResult)){
												?>
												
												<div class="reply-comment">
													<h6><?= $replySql['blog_comment_name'];?></h6>
													<span class="comment-date"><?= $commentData['blog_comment_date'];?></span>
													<p><?= $replySql['blog_comment_text'];?></p>
												</div>

											<?php 
											
												} 
												
											?>
												
											</div>
										<?php 
											}
										?>
										
									</div>
								
								
								<!---------------All Comments Ends----------------->
								
								<!------------comment form start------------------->
						
									
										<div class="comment_form" id="comment_now">
										
											<form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" enctype="multipart/form-data">
											<h3>Leave Your Comment!!</h3>
										
											<div class="create-blog-content-container">
												
												<div class="first-input-box">
													<label class="comment-title" for="blog">Name</label>
													<input type="text" name="comment_name" id="title" class="form-control" 
													placeholder="Enter Name">
												</div>
												<div class="second-input-box">
													<label class="comment-title" for="status">Email</label>
													<input type="email" name="comment_email" id="title" class="form-control" 
													 placeholder="Enter Email">
												</div>
												<div class="second-input-box">
													<label class="comment-title" for="status">Write a Comment</label>
													<textarea name="comment_text" id="title" class="form-control" placeholder="Comment"></textarea>
												</div>
												
											</div>
											
											<input type="hidden" name="blog_id" value="<?php echo $blog_id; ?>">
											<input type="hidden" name="reply_id" id="reply_id" value="0">
											
											<button class="comment_btn" name="comment_btn" type="submit">Submit</button>
											</form>
										</div>
									
							
								<!------------comment form Ends------------------->
						

							</div>

						</div>
						
					
					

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
	
	<script>
	
		function setReply(id){
			document.getElementById("reply_id").value = id;
			document.getElementById("comment_now").scrollIntoView({
				behavior:"smooth"
			});
		}
	
	</script>
</body>

</html>