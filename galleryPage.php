<?php
	require "dynamic.php";
	
	// gallery banner start..
	
	$sqlbanner = "SELECT * FROM gallery_banner ORDER BY id DESC LIMIT 1";
	$result = mysqli_query($conn,$sqlbanner);
	$data = mysqli_fetch_assoc($result);
	
	// gallery images start..
	
	$sqlimg = "SELECT * FROM gallery_img ORDER BY id DESC LIMIT 1";
	$resultimg = mysqli_query($conn,$sqlimg);
	$dataimg = mysqli_fetch_assoc($resultimg);
	
	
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
								<input class="page-title-input" type="text" name="home-page-title" id="page-title" value="Gallery" placeholder="Page Title" />
							</div>
							<div class="page-title-box">
								<label class="page-title-label" for="page-slug">Page Slug</label>
								<input class="page-title-input" type="text" name="home-page-slug" id="page-title" value="gallery" placeholder="Page Slug" />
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
									<input class="page-title-input" name="gallery-page-sub-title" type="text" id="page-sub-title" value="<?= $data['gallery_banner_sub_heading'];?>" placeholder="Sub Heading" />
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="heading">Heading</label>
									<input class="page-title-input" name="gallery-page-title" type="text" id="page-heading" value="<?= $data['gallery_banner_heading'];?>" placeholder="Heading" />
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="color-heading">Color Heading</label>
									<input class="page-title-input" name="gallery-color-title" type="text" id="color-title" value="<?= $data['gallery_banner_color_heading'];?>" placeholder="Color Heading" />
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="description">Description</label>
									<input class="page-title-input" name="gallery-page-description" type="text" id="page-description" value="<?= $data['gallery_banner_description'];?>" placeholder="Banner Description" />
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="description">Banner Image</label>
									<input class="page-title-input" name="gallery-banner-img" type="file" id="banner-img" />
								</div>
								<div class="page-button-row">
									<div class="button-box">
										<label class="page-title-label" for="description">Button 1 Text</label>
										<input class="page-title-input" name="gallery-button1" type="text" id="button1" value="<?= $data['gallery_banner_btn1_text'];?>" placeholder="Button Text" />
									</div>
									<div class="button-box">
										<label class="page-title-label" for="description">Button 1 Url</label>
										<input class="page-title-input" name="gallery-button1-url" type="text" id="button1" value="<?= $data['gallery_banner_btn1_url'];?>" placeholder="Button Url" />
									</div>
								</div>
								<div class="page-button-row">
									<div class="button-box">
										<label class="page-title-label" for="description">Button 2 Text</label>
										<input class="page-title-input" name="gallery-button2" type="text" id="button2" value="<?= $data['gallery_banner_btn2_text'];?>" placeholder="Button Text" />
									</div>
									<div class="button-box">
										<label class="page-title-label" for="description">Button 2 Url</label>
										<input class="page-title-input" name="gallery-button2-url" type="text" id="button2" value="<?= $data['gallery_banner_btn2_url'];?>" placeholder="Button Url" />
									</div>
								</div>
								
								<div class="create-blog-btn-row">
									<button class="save-blog-btn" name="save-gallery-banner-btn">Save Changes</button>
								</div>
								
							</div>
						</form>
						<!-----------Hero Banner ends------------------------>

						<!-----------Images section one Start------------------------>
						
							<form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" 
							enctype="multipart/form-data">
							
								<div class="admin-home-container">
									<div class="page-setting-title-box">
										<h3>Images Section 1</h3>
									</div>
									<div class="page-title-box">
										<label class="page-title-label" for="wedding-planning">wedding planning</label>
										<input class="page-title-input" name="gallery-btn1" type="text" id="page-sub-title" value="<?= $dataimg['gallery_img_btn1_text'];?>" placeholder="Sub Heading" />
									</div>
									<div class="page-title-box">
										<label class="page-title-label" for="wedding-planning">Private Celebrations</label>
										<input class="page-title-input" name="gallery-btn2" type="text" id="page-sub-title" value="<?= $dataimg['gallery_img_btn2_text'];?>" placeholder="Sub Heading" />
									</div>
									<div class="page-title-box">
										<label class="page-title-label" for="wedding-planning">Corporate Gatherings</label>
										<input class="page-title-input" name="gallery-btn3" type="text" id="page-sub-title" value="<?= $dataimg['gallery_img_btn3_text'];?>" placeholder="Sub Heading" />
									</div>
									
									<div class="page-title-box">
										<label class="page-title-label" for="gallery-image">Gallery Image 1</label>
										<input class="page-title-input" name="gallery-img1" type="file" id="banner-img" />
									</div>
									<div class="page-title-box">
										<label class="page-title-label" for="gallery-image-text">Gallery Image 1 Heading</label>
										<input class="page-title-input" name="gallery-img1-text" type="text" id="faq-sub-title" value="<?= $dataimg['gallery_img_img1_title'];?>" placeholder="FAQ" />
									</div>
									<div class="page-title-box">
										<label class="page-title-label" for="gallery-image">Gallery Image 2</label>
										<input class="page-title-input" name="gallery-img2" type="file" id="banner-img" />
									</div>
									<div class="page-title-box">
										<label class="page-title-label" for="gallery-image-text">Gallery Image 2 Heading</label>
										<input class="page-title-input" name="gallery-img2-text" type="text" id="faq-sub-title" value="<?= $dataimg['gallery_img_img2_title'];?>" placeholder="FAQ" />
									</div>
									<div class="page-title-box">
										<label class="page-title-label" for="gallery-image">Gallery Image 3</label>
										<input class="page-title-input" name="gallery-img3" type="file" id="banner-img" />
									</div>
									<div class="page-title-box">
										<label class="page-title-label" for="gallery-image-text">Gallery Image 3 Heading</label>
										<input class="page-title-input" name="gallery-img3-text" type="text" id="faq-sub-title" value="<?= $dataimg['gallery_img_img3_title'];?>" placeholder="FAQ" />
									</div>
									<div class="page-title-box">
										<label class="page-title-label" for="gallery-image">Gallery Image 4</label>
										<input class="page-title-input" name="gallery-img4" type="file" id="banner-img" />
									</div>
									<div class="page-title-box">
										<label class="page-title-label" for="gallery-image-text">Gallery Image 4 Heading</label>
										<input class="page-title-input" name="gallery-img4-text" type="text" id="faq-sub-title" value="<?= $dataimg['gallery_img_img4_title'];?>" placeholder="FAQ" />
									</div>
									<div class="page-title-box">
										<label class="page-title-label" for="gallery-image">Gallery Image 5</label>
										<input class="page-title-input" name="gallery-img5" type="file" id="banner-img" />
									</div>
									<div class="page-title-box">
										<label class="page-title-label" for="gallery-image-text">Gallery Image 5 Heading</label>
										<input class="page-title-input" name="gallery-img5-text" type="text" id="faq-sub-title" value="<?= $dataimg['gallery_img_img5_title'];?>" placeholder="FAQ" />
									</div>
									<div class="page-title-box">
										<label class="page-title-label" for="gallery-image">Gallery Image 6</label>
										<input class="page-title-input" name="gallery-img6" type="file" id="banner-img" />
									</div>
									<div class="page-title-box">
										<label class="page-title-label" for="gallery-image-text">Gallery Image 6 Heading</label>
										<input class="page-title-input" name="gallery-img6-text" type="text" id="faq-sub-title" value="<?= $dataimg['gallery_img_img6_title'];?>" placeholder="FAQ" />
									</div>
									<div class="page-title-box">
										<label class="page-title-label" for="gallery-image">Gallery Image 7</label>
										<input class="page-title-input" name="gallery-img7" type="file" id="banner-img" />
									</div>
									<div class="page-title-box">
										<label class="page-title-label" for="gallery-image-text">Gallery Image 7 Heading</label>
										<input class="page-title-input" name="gallery-img7-text" type="text" id="faq-sub-title" value="<?= $dataimg['gallery_img_img7_title'];?>" placeholder="FAQ" />
									</div>
									<div class="page-title-box">
										<label class="page-title-label" for="gallery-image">Gallery Image 8</label>
										<input class="page-title-input" name="gallery-img8" type="file" id="banner-img" />
									</div>
									<div class="page-title-box">
										<label class="page-title-label" for="gallery-image-text">Gallery Image 8 Heading</label>
										<input class="page-title-input" name="gallery-img8-text" type="text" id="faq-sub-title" value="<?= $dataimg['gallery_img_img8_title'];?>" placeholder="FAQ" />
									</div>
									<div class="page-title-box">
										<label class="page-title-label" for="gallery-image">Gallery Image 9</label>
										<input class="page-title-input" name="gallery-img9" type="file" id="banner-img" />
									</div>
									<div class="page-title-box">
										<label class="page-title-label" for="gallery-image-text">Gallery Image 9 Heading</label>
										<input class="page-title-input" name="gallery-img9-text" type="text" id="faq-sub-title" value="<?= $dataimg['gallery_img_img9_title'];?>" placeholder="FAQ" />
									</div>
									
								<!-----------Images section second Start------------------------>
						
								<div class="cocktail-list-box">
									
										<div class="page-setting-title-box">
											<h3>Images Section 2</h3>
										</div>
									
									<div class="cocktail-sub-box">
									
										<div class="page-title-box">
											<label class="page-title-label" for="gallery-image">Gallery Image 1</label>
											<input class="page-title-input" name="gallery2-img1" type="file" id="banner-img" />
										</div>
										<div class="page-title-box">
											<label class="page-title-label" for="gallery-image-text">Gallery Image 1 Heading</label>
											<input class="page-title-input" name="gallery2-img1-text" type="text" id="faq-sub-title" value="<?= $dataimg['gallery_img2_img1_title'];?>" placeholder="FAQ" />
										</div>
										<div class="page-title-box">
											<label class="page-title-label" for="gallery-image">Gallery Image 2</label>
											<input class="page-title-input" name="gallery2-img2" type="file" id="banner-img" />
										</div>
										<div class="page-title-box">
											<label class="page-title-label" for="gallery-image-text">Gallery Image 2 Heading</label>
											<input class="page-title-input" name="gallery2-img2-text" type="text" id="faq-sub-title" value="<?= $dataimg['gallery_img2_img2_title'];?>" placeholder="FAQ" />
										</div>
										<div class="page-title-box">
											<label class="page-title-label" for="gallery-image">Gallery Image 3</label>
											<input class="page-title-input" name="gallery2-img3" type="file" id="banner-img" />
										</div>
										<div class="page-title-box">
											<label class="page-title-label" for="gallery-image-text">Gallery Image 3 Heading</label>
											<input class="page-title-input" name="gallery2-img3-text" type="text" id="faq-sub-title" value="<?= $dataimg['gallery_img2_img3_title'];?>" placeholder="FAQ" />
										</div>
										<div class="page-title-box">
											<label class="page-title-label" for="gallery-image">Gallery Image 4</label>
											<input class="page-title-input" name="gallery2-img4" type="file" id="banner-img" />
										</div>
										<div class="page-title-box">
											<label class="page-title-label" for="gallery-image-text">Gallery Image 4 Heading</label>
											<input class="page-title-input" name="gallery2-img4-text" type="text" id="faq-sub-title" value="<?= $dataimg['gallery_img2_img4_title'];?>" placeholder="FAQ" />
										</div>
										<div class="page-title-box">
											<label class="page-title-label" for="gallery-image">Gallery Image 5</label>
											<input class="page-title-input" name="gallery2-img5" type="file" id="banner-img" />
										</div>
										<div class="page-title-box">
											<label class="page-title-label" for="gallery-image-text">Gallery Image 5 Heading</label>
											<input class="page-title-input" name="gallery2-img5-text" type="text" id="faq-sub-title" value="<?= $dataimg['gallery_img2_img5_title'];?>" placeholder="FAQ" />
										</div>
										<div class="page-title-box">
											<label class="page-title-label" for="gallery-image">Gallery Image 6</label>
											<input class="page-title-input" name="gallery2-img6" type="file" id="banner-img" />
										</div>
										<div class="page-title-box">
											<label class="page-title-label" for="gallery-image-text">Gallery Image 6 Heading</label>
											<input class="page-title-input" name="gallery2-img6-text" type="text" id="faq-sub-title" value="<?= $dataimg['gallery_img2_img6_title'];?>" placeholder="FAQ" />
										</div>
										<div class="page-title-box">
											<label class="page-title-label" for="gallery-image">Gallery Image 7</label>
											<input class="page-title-input" name="gallery2-img7" type="file" id="banner-img" />
										</div>
										<div class="page-title-box">
											<label class="page-title-label" for="gallery-image-text">Gallery Image 7 Heading</label>
											<input class="page-title-input" name="gallery2-img7-text" type="text" id="faq-sub-title" value="<?= $dataimg['gallery_img2_img7_title'];?>" placeholder="FAQ" />
										</div>
										<div class="page-title-box">
											<label class="page-title-label" for="gallery-image">Gallery Image 8</label>
											<input class="page-title-input" name="gallery2-img8" type="file" id="banner-img" />
										</div>
										<div class="page-title-box">
											<label class="page-title-label" for="gallery-image-text">Gallery Image 8 Heading</label>
											<input class="page-title-input" name="gallery2-img8-text" type="text" id="faq-sub-title" value="<?= $dataimg['gallery_img2_img8_title'];?>" placeholder="FAQ" />
										</div>
										<div class="page-title-box">
											<label class="page-title-label" for="gallery-image">Gallery Image 9</label>
											<input class="page-title-input" name="gallery2-img9" type="file" id="banner-img" />
										</div>
										<div class="page-title-box">
											<label class="page-title-label" for="gallery-image-text">Gallery Image 9 Heading</label>
											<input class="page-title-input" name="gallery2-img9-text" type="text" id="faq-sub-title" value="<?= $dataimg['gallery_img2_img9_title'];?>" placeholder="FAQ" />
										</div>
										
									</div>
								</div>
						
								<!-----------Images second section Ends------------------------>
								
								<!-----------Images third section Starts------------------------>
								
									<div class="cocktail-list-box">
									
										<div class="page-setting-title-box">
											<h3>Images Section 3</h3>
										</div>
									
									<div class="cocktail-sub-box">
									
										<div class="page-title-box">
											<label class="page-title-label" for="gallery-image">Gallery Image 1</label>
											<input class="page-title-input" name="gallery3-img1" type="file" id="banner-img" />
										</div>
										<div class="page-title-box">
											<label class="page-title-label" for="gallery-image-text">Gallery Image 1 Heading</label>
											<input class="page-title-input" name="gallery3-img1-text" type="text" id="faq-sub-title" value="<?= $dataimg['gallery_img3_img1_title'];?>" placeholder="FAQ" />
										</div>
										<div class="page-title-box">
											<label class="page-title-label" for="gallery-image">Gallery Image 2</label>
											<input class="page-title-input" name="gallery3-img2" type="file" id="banner-img" />
										</div>
										<div class="page-title-box">
											<label class="page-title-label" for="gallery-image-text">Gallery Image 2 Heading</label>
											<input class="page-title-input" name="gallery3-img2-text" type="text" id="faq-sub-title" value="<?= $dataimg['gallery_img3_img2_title'];?>" placeholder="FAQ" />
										</div>
										<div class="page-title-box">
											<label class="page-title-label" for="gallery-image">Gallery Image 3</label>
											<input class="page-title-input" name="gallery3-img3" type="file" id="banner-img" />
										</div>
										<div class="page-title-box">
											<label class="page-title-label" for="gallery-image-text">Gallery Image 3 Heading</label>
											<input class="page-title-input" name="gallery3-img3-text" type="text" id="faq-sub-title" value="<?= $dataimg['gallery_img3_img3_title'];?>" placeholder="FAQ" />
										</div>
										<div class="page-title-box">
											<label class="page-title-label" for="gallery-image">Gallery Image 4</label>
											<input class="page-title-input" name="gallery3-img4" type="file" id="banner-img" />
										</div>
										<div class="page-title-box">
											<label class="page-title-label" for="gallery-image-text">Gallery Image 4 Heading</label>
											<input class="page-title-input" name="gallery3-img4-text" type="text" id="faq-sub-title" value="<?= $dataimg['gallery_img3_img4_title'];?>" placeholder="FAQ" />
										</div>
										<div class="page-title-box">
											<label class="page-title-label" for="gallery-image">Gallery Image 5</label>
											<input class="page-title-input" name="gallery3-img5" type="file" id="banner-img" />
										</div>
										<div class="page-title-box">
											<label class="page-title-label" for="gallery-image-text">Gallery Image 5 Heading</label>
											<input class="page-title-input" name="gallery3-img5-text" type="text" id="faq-sub-title" value="<?= $dataimg['gallery_img3_img5_title'];?>" placeholder="FAQ" />
										</div>
										<div class="page-title-box">
											<label class="page-title-label" for="gallery-image">Gallery Image 6</label>
											<input class="page-title-input" name="gallery3-img6" type="file" id="banner-img" />
										</div>
										<div class="page-title-box">
											<label class="page-title-label" for="gallery-image-text">Gallery Image 6 Heading</label>
											<input class="page-title-input" name="gallery3-img6-text" type="text" id="faq-sub-title" value="<?= $dataimg['gallery_img3_img6_title'];?>" placeholder="FAQ" />
										</div>
										<div class="page-title-box">
											<label class="page-title-label" for="gallery-image">Gallery Image 7</label>
											<input class="page-title-input" name="gallery3-img7" type="file" id="banner-img" />
										</div>
										<div class="page-title-box">
											<label class="page-title-label" for="gallery-image-text">Gallery Image 7 Heading</label>
											<input class="page-title-input" name="gallery3-img7-text" type="text" id="faq-sub-title" value="<?= $dataimg['gallery_img3_img7_title'];?>" placeholder="FAQ" />
										</div>
										<div class="page-title-box">
											<label class="page-title-label" for="gallery-image">Gallery Image 8</label>
											<input class="page-title-input" name="gallery3-img8" type="file" id="banner-img" />
										</div>
										<div class="page-title-box">
											<label class="page-title-label" for="gallery-image-text">Gallery Image 8 Heading</label>
											<input class="page-title-input" name="gallery3-img8-text" type="text" id="faq-sub-title" value="<?= $dataimg['gallery_img3_img8_title'];?>" placeholder="FAQ" />
										</div>
										<div class="page-title-box">
											<label class="page-title-label" for="gallery-image">Gallery Image 9</label>
											<input class="page-title-input" name="gallery3-img9" type="file" id="banner-img" />
										</div>
										<div class="page-title-box">
											<label class="page-title-label" for="gallery-image-text">Gallery Image 9 Heading</label>
											<input class="page-title-input" name="gallery3-img9-text" type="text" id="faq-sub-title" value="<?= $dataimg['gallery_img3_img9_title'];?>" placeholder="FAQ" />
										</div>
										
									</div>
								</div>
								
								<!-----------Images third section Ends------------------------>
									
									
									<div class="create-blog-btn-row">
										<button class="save-blog-btn" name="save-gallery-images-btn">Save Changes</button>
									</div>
									
								</div>
						
							</form>
						
						<!-----------Images section first Ends------------------------>
						
						
							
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
