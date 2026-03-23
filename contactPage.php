<?php
	require "dynamic.php";
	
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
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin form</title>
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
	<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=home" />
	<link rel="stylesheet" href="dashboard.css" />
</head>
<body>
	
	<main>
	
		<!--------header Start--------->
		
			<?php include "header.php";?>
		
		<!--------header end--------->
		
		<div class="container">
			
			<?php include "aside.php";?>
			
			<!-------main right box start----------------->
			
				<div class="main-box">
					<div class="sub-main-box">
						
						<div class="main-heading-row">
							<h3 class="dashboard-home-icon">
								<svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="M160-120v-480l320-240 320 240v480H560v-280H400v280H160Z"/></svg>
								 Edit Page
							</h3>
						</div>
						
							
						<!-----------Home page setting start------------------------>	
						
					
						
						<div class="admin-home-container">
							<div class="page-setting-title-box">
								<h3>Page Setting</h3>
							</div>
							<div class="page-title-box">
								<label class="page-title-label" for="page-title">Page Title</label>
								<input class="page-title-input" type="text" name="home-page-title" id="page-title" value="Contact" placeholder="Page Title" />
							</div>
							<div class="page-title-box">
								<label class="page-title-label" for="page-slug">Page Slug</label>
								<input class="page-title-input" type="text" name="home-page-slug" id="page-title" value="contact" placeholder="Page Slug" />
							</div>
						</div>
						
						
						<!-----------Home page setting start------------------------>	
						
						<!-----------Hero Banner Start------------------------>	
						
						<form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" 
						enctype="multipart/form-data">	
						
							<div class="admin-home-container">
								<div class="page-setting-title-box">
									<h3>Hero Banner</h3>
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="sub-heading">Sub Heading</label>
									<input class="page-title-input" name="contact-sub-title" type="text" id="page-sub-title" value="<?= $data['contact_banner_sub_heading'];?>" placeholder="Sub Heading" />
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="heading">Heading</label>
									<input class="page-title-input" name="contact-title" type="text" id="page-heading" value="<?= $data['contact_banner_heading'];?>" placeholder="Heading" />
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="color-heading">Color Heading</label>
									<input class="page-title-input" name="contact-color-title" type="text" id="color-title" value="<?= $data['contact_banner_color_heading'];?>" placeholder="Color Heading" />
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="description">Description</label>
									<input class="page-title-input" name="contact-description" type="text" id="page-description" value="<?= $data['contact_banner_description'];?>" placeholder="Banner Description" />
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="description">Banner Image</label>
									<input class="page-title-input" name="contact-banner-img" type="file" id="banner-img" />
									
									<div class="choose-file-img-box"></div>
								</div>
								<div class="page-button-row">
									<div class="button-box">
										<label class="page-title-label" for="description">Button 1 Text</label>
										<input class="page-title-input" name="contact-button1" type="text" id="button1" value="<?= $data['contact_banner_btn1_text'];?>" placeholder="Button Text" />
									</div>
									<div class="button-box">
										<label class="page-title-label" for="description">Button 1 Url</label>
										<input class="page-title-input" name="contact-button1-url" type="text" id="button1" value="<?= $data['contact_banner_btn1_url'];?>" placeholder="Button Url" />
									</div>
								</div>
								<div class="page-button-row">
									<div class="button-box">
										<label class="page-title-label" for="description">Button 2 Text</label>
										<input class="page-title-input" name="contact-button2" type="text" id="button2" value="<?= $data['contact_banner_btn2_text'];?>" placeholder="Button Text" />
									</div>
									<div class="button-box">
										<label class="page-title-label" for="description">Button 2 Url</label>
										<input class="page-title-input" name="contact-button2-url" type="text" id="button2" value="<?= $data['contact_banner_btn2_url'];?>" placeholder="Button Url" />
									</div>
								</div>
								
								<div class="create-blog-btn-row">
									<button class="save-blog-btn" name="save-contact-banner-btn">Save Changes</button>
								</div>
								
							</div>
						</form>
						<!-----------Hero Banner ends------------------------>	
						
						<!----------Get In Touch Section starts---------------->
						
						<form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>"
						enctype="multipart/form-data">	
							<div class="admin-home-container">
								<div class="page-setting-title-box">
									<h3>Get In Touch Section</h3>
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="sub-heading">Sub Heading</label>
									<input class="page-title-input" name="contact-get-in-touch-sub-title" type="text" id="get-in-touch-sub-title" value="<?= $dataGit['contact_git_sub_heading'];?>" placeholder="GET IN TOUCH" />
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="heading">Heading</label>
									<input class="page-title-input" name="contact-get-in-touch-title" type="text" id="get-in-touch-title" value="<?= $dataGit['contact_git_heading'];?>" placeholder="Let’s Create Something" />
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="color-heading">Color Heading</label>
									<input class="page-title-input" name="contact-get-in-touch-color-title" type="text" id="get-in-touch-color-title" value="<?= $dataGit['contact_git_color_heading'];?>" placeholder="Extraordinary" />
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="description">Description</label>
									<input class="page-title-input" name="contact-get-in-touch-description" type="text" id="get-in-touch-description" value="<?= $dataGit['contact_git_description'];?>" placeholder="Ready to elevate your next event? Contact us for a personalised quote..." />
								</div>
								
								<div class="cocktail-line"></div>
								
								<div class="cocktail-list-box">
									<div class="page-setting-title-box">
										<h3>Contact Information Boxes</h3>
										
										<div class="cocktail-sub-box">
											<h6>Phone</h6>
											<div class="page-title-box">
												<label class="page-title-label" for="phone-number">Phone Number</label>
												<input class="page-title-input" name="contact-contact-phone" type="number" id="contact-phone" value="<?= $dataGit['contact_git_phone'];?>" placeholder="+61 400 000 000" />
											</div>
											
										</div>
										
										<div class="cocktail-sub-box">
											<h6>Email</h6>
											<div class="page-title-box">
												<label class="page-title-label" for="email address">Email Address</label>
												<input class="page-title-input" name="contact-contact-email" type="email" id="contact-email" value="<?= $dataGit['contact_git_email'];?>" placeholder="hello@shotbartending.com.au" />
											</div>
											
										</div>
										
										<div class="cocktail-sub-box">
											<h6>Location</h6>
											<div class="page-title-box">
												<label class="page-title-label" for="email address">Location Text</label>
												<input class="page-title-input" name="contact-contact-location" type="text" id="contact-location" value="<?= $dataGit['contact_git_location'];?>" placeholder="Sydney, Australia" />
											</div>
											
										</div>
										
										<div class="cocktail-line"></div>
										
										<div class="page-button-row">
											<div class="button-box">
												<label class="page-title-label" for="button-text">Button Text</label>
												<input class="page-title-input" name="contact-contact-button" type="text" id="button1" value="<?= $dataGit['contact_git_btn_text'];?>" placeholder="Button Text" />
											</div>
											<div class="button-box">
												<label class="page-title-label" for="button-url">Button 1 Url</label>
												<input class="page-title-input" name="contact-contact-button-url" type="text" id="button1" value="<?= $dataGit['contact_git_btn_url'];?>" placeholder="Button Url" />
											</div>
										</div>
										
									</div>
								</div>
								
								<div class="create-blog-btn-row">
									<button class="save-blog-btn" name="save-contact-git-btn">Save Changes</button>
								</div>
								
							</div>
						</form>
						
						<!----------Get In Touch Section ends---------------->
							
					</div>
					
					
					
					<!-----------footer start------------------------>
					
						<?php include "footer.php";?>
					
					<!-----------footer start------------------------>
						
				</div>
				
			<!-------main right box ends----------------->
			
		</div>
		
	</main>
	
</body>
</html>
