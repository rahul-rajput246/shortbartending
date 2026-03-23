<?php
	require "dynamic.php";
	
	$sqlbanner = "SELECT * FROM home_banner ORDER BY id DESC LIMIT 1";
	$result = mysqli_query($conn,$sqlbanner);
	$data = mysqli_fetch_assoc($result);
	
	//service page...
	
	$sqlService = "SELECT * FROM home_services ORDER BY id DESC LIMIT 1";
	$resultService = mysqli_query($conn , $sqlService);
	$dataService = mysqli_fetch_assoc($resultService);
	
	// cocktail page..
	
	$sqlcocktail = "SELECT * FROM home_cocktail ORDER BY id DESC LIMIT 1";
	$resultcocktail = mysqli_query($conn, $sqlcocktail);
	$datacocktail = mysqli_fetch_assoc($resultcocktail);
	
	//Featured Events...
	
	$sqlEvent = "SELECT * FROM home_events ORDER BY id DESC LIMIT 1";
	$resultEvent = mysqli_query($conn,$sqlEvent);
	$dataEvent = mysqli_fetch_assoc($resultEvent);
	
	//Review page....
	
	$sqlReview = "SELECT * FROM home_review ORDER BY id DESC LIMIT 1";
	$resultReview = mysqli_query($conn,$sqlReview);
	$dataReview = mysqli_fetch_assoc($resultReview);
	
	// book your event start
	
	$sqlBook = "SELECT * FROM home_book ORDER BY id DESC LIMIT 1";
	$resultBook = mysqli_query($conn ,$sqlBook);
	$dataBook = mysqli_fetch_assoc($resultBook);
	
	// FAQ start...
	
	$sqlFaq = "SELECT * FROM home_faq ORDER BY id DESC LIMIT 1";
	$resultFaq = mysqli_query($conn,$sqlFaq);
	$dataFaq = mysqli_fetch_assoc($resultFaq);
	
	// Get in Touch start....
	
	$sqlGit = "SELECT * FROM home_git ORDER BY id DESC LIMIT 1";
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
								<input class="page-title-input" type="text" name="home-page-title" id="page-title" value="Home" placeholder="Page Title" />
							</div>
							<div class="page-title-box">
								<label class="page-title-label" for="page-slug">Page Slug</label>
								<input class="page-title-input" type="text" name="home-page-slug" id="page-title" value="home" placeholder="Page Slug" />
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
									<input class="page-title-input" name="page-sub-title" type="text" id="page-sub-title" value="<?= $data['home_banner_sub_heading'];?>" placeholder="Sub Heading" />
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="heading">Heading</label>
									<input class="page-title-input" name="page-title" type="text" id="page-heading" value="<?= $data['home_banner_heading'];?>" placeholder="Heading" />
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="color-heading">Color Heading</label>
									<input class="page-title-input" name="color-title" type="text" id="color-title" value="<?= $data['home_banner_color_heading'];?>" placeholder="Color Heading" />
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="description">Description</label>
									<input class="page-title-input" name="page-description" type="text" id="page-description" value="<?= $data['home_banner_description'];?>" placeholder="Banner Description" />
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="description">Banner Image</label>
									<input class="page-title-input" name="banner-img" type="file" id="banner-img" />
									
									<div class="choose-file-img-box"></div>
								</div>
								<div class="page-button-row">
									<div class="button-box">
										<label class="page-title-label" for="description">Button 1 Text</label>
										<input class="page-title-input" name="button1" type="text" id="button1" value="<?= $data['home_banner_button1'];?>" placeholder="Button Text" />
									</div>
									<div class="button-box">
										<label class="page-title-label" for="description">Button 1 Url</label>
										<input class="page-title-input" name="button1-url" type="text" id="button1" value="<?= $data['home_banner_button1_url'];?>" placeholder="Button Url" />
									</div>
								</div>
								<div class="page-button-row">
									<div class="button-box">
										<label class="page-title-label" for="description">Button 2 Text</label>
										<input class="page-title-input" name="button2" type="text" id="button2" value="<?= $data['home_banner_button2'];?>" placeholder="Button Text" />
									</div>
									<div class="button-box">
										<label class="page-title-label" for="description">Button 2 Url</label>
										<input class="page-title-input" name="button2-url" type="text" id="button2" value="<?= $data['home_banner_button2_url'];?>" placeholder="Button Url" />
									</div>
								</div>
								
								<div class="create-blog-btn-row">
									<button class="save-blog-btn" name="save-home-btn">Save Changes</button>
								</div>
								
							</div>
						</form>
						<!-----------Hero Banner ends------------------------>	
						
						<!----------Service section start---------------->
						
							<form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" 
							enctype="multipart/form-data">	
								<div class="admin-home-container">
									<div class="page-setting-title-box">
										<h3>Services Section</h3>
									</div>
									<div class="page-title-box">
										<label class="page-title-label" for="heading">Heading</label>
										<input class="page-title-input" name="service-title" type="text" id="service-title" value="<?= $dataService['home_service_heading'];?>" placeholder="Heading" />
									</div>
									<div class="page-title-box">
										<label class="page-title-label" for="description">Description</label>
										<input class="page-title-input" name="service-description" type="text" id="service-description" value="<?= $dataService['home_service_description'];?>" placeholder="Service Description" />
									</div>
									<div class="page-title-box">
										<label class="page-title-label" for="first-box-heading">Heading</label>
										<input class="page-title-input" name="service-first-box-heading" type="text" id="service-first-box-heading" value="<?= $dataService['home_service_first_box_heading'];?>" placeholder="private celebration" />
									</div>
									<div class="page-title-box">
										<label class="page-title-label" for="first-box-sub-heading">Description</label>
										<input class="page-title-input" name="service-first-box-sub-heading" type="text" id="service-first-box-sub-heading" value="<?= $dataService['home_service_first_box_description'];?>" placeholder="Bespoke cocktail menus crafted..." />
									</div>
									<div class="page-title-box">
										<label class="page-title-label" for="second-box-heading">Heading</label>
										<input class="page-title-input" name="service-second-box-heading" type="text" id="service-second-box-heading" value="<?= $dataService['home_service_second_box_heading'];?>" placeholder="Private Celebrations" />
									</div>
									<div class="page-title-box">
										<label class="page-title-label" for="second-box-sub-heading">Description</label>
										<input class="page-title-input" name="service-second-box-sub-heading" type="text" id="service-second-box-sub-heading" value="<?= $dataService['home_service_second_box_description'];?>" placeholder="Bespoke cocktail menus crafted..." />
									</div>
									<div class="page-title-box">
										<label class="page-title-label" for="third-box-heading">Heading</label>
										<input class="page-title-input" name="service-third-box-heading" type="text" id="service-third-box-heading" value="<?= $dataService['home_service_third_box_heading'];?>" placeholder="Private Celebrations" />
									</div>
									<div class="page-title-box">
										<label class="page-title-label" for="third-box-sub-heading">Description</label>
										<input class="page-title-input" name="service-third-box-sub-heading" type="text" id="service-third-box-sub-heading" value="<?= $dataService['home_service_third_box_description'];?>" placeholder="Bespoke cocktail menus crafted..." />
									</div>
									<div class="service-note-row">
										<p>
											<span>Note:</span>
											Service will auto display you can manage it on service option on dashboard.
										</p>
									</div>
									
										<div class="create-blog-btn-row">
											<button class="save-blog-btn" name="save-service-btn">Save Changes</button>
										</div>
									
								</div>
							</form>
						
						<!----------Service section ends---------------->
						
						<!----------Featured Cocktails section starts---------------->
						
						<form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>"
						enctype="multipart/form-data">	
							<div class="admin-home-container">
								<div class="page-setting-title-box">
									<h3>Featured Cocktails</h3>
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="sub-heading">Sub Heading</label>
									<input class="page-title-input" name="cocktail-sub-title" type="text" id="page-title" value="<?= $datacocktail['home_cocktail_sub_heading'];?>" />
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="heading">Heading</label>
									<input class="page-title-input" name="cocktail-title" type="text" id="service-title" value="<?= $datacocktail['home_cocktail_heading'];?>" />
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="description">Description</label>
									<input class="page-title-input" name="cocktail-description" type="text" id="service-description" value="<?= $datacocktail['home_cocktail_description'];?>" />
								</div>
								
								<div class="cocktail-line"></div>
								
								<div class="cocktail-list-box">
									<div class="page-setting-title-box">
										<h3>Cocktails List</h3>
										
										<div class="cocktail-sub-box">
											<div class="page-title-box">
												<label class="page-title-label" for="cicktail-image">Cocktail Image</label>
												<input class="page-title-input" name="cocktail-img" type="file" id="cocktail-img" />
												<div class="cocktail-img-box"></div>
											</div>
											
											<div class="page-title-box">
												<label class="page-title-label" for="heading">Cocktail Title</label>
												<input class="page-title-input" name="cocktail-img-title" type="text" id="cocktail-img-title" value="<?= $datacocktail['home_cocktail_box1_heading'];?>" />
											</div>
											<div class="page-title-box">
												<label class="page-title-label" for="description">Cocktail Description</label>
												<input class="page-title-input" name="cocktail-img-description" type="text" id="cocktail-img-description" value="<?= $datacocktail['home_cocktail_box1_sub_heading'];?>" />
											</div>
											
											<button class="remove-cocktail-btn">Remove</button>
											
										</div>
										
										<div class="cocktail-sub-box">
											<div class="page-title-box">
												<label class="page-title-label" for="cicktail-image">Cocktail Image</label>
												<input class="page-title-input" name="cocktail-img2" type="file" id="cocktail-img2" />
												<div class="cocktail-img-box"></div>
											</div>
											
											<div class="page-title-box">
												<label class="page-title-label" for="heading">Cocktail Title</label>
												<input class="page-title-input" name="cocktail-img-title2" type="text" id="cocktail-img-title" value="<?= $datacocktail['home_cocktail_box2_heading'];?>" />
											</div>
											<div class="page-title-box">
												<label class="page-title-label" for="description">Cocktail Description</label>
												<input class="page-title-input" name="cocktail-img-description2" type="text" id="cocktail-img-description" value="<?= $datacocktail['home_cocktail_box2_sub_heading'];?>" />
											</div>
											
											<button class="remove-cocktail-btn">Remove</button>
											
										</div>
										
										<div class="cocktail-sub-box">
											<div class="page-title-box">
												<label class="page-title-label" for="cicktail-image">Cocktail Image</label>
												<input class="page-title-input" name="cocktail-img3" type="file" id="cocktail-img3" />
												<div class="cocktail-img-box"></div>
											</div>
											
											<div class="page-title-box">
												<label class="page-title-label" for="heading">Cocktail Title</label>
												<input class="page-title-input" name="cocktail-img-title3" type="text" id="cocktail-img-title" value="<?= $datacocktail['home_cocktail_box3_heading'];?>" />
											</div>
											<div class="page-title-box">
												<label class="page-title-label" for="description">Cocktail Description</label>
												<input class="page-title-input" name="cocktail-img-description3" type="text" id="cocktail-img-description" value="<?= $datacocktail['home_cocktail_box3_sub_heading'];?>" />
											</div>
											
											<button class="remove-cocktail-btn">Remove</button>
											
										</div>
										
										<!----------add toggle one------------->
										
										<!--------
										
										<div class="cocktail-sub-box-toggle">
											<div class="page-title-box">
												<label class="page-title-label" for="cicktail-image">Cocktail Image</label>
												<input class="page-title-input" name="cocktail-img" type="file" id="cocktail-img" />
												<div class="cocktail-img-box"></div>
											</div>
											
											<div class="page-title-box">
												<label class="page-title-label" for="heading">Cocktail Title</label>
												<input class="page-title-input" name="cocktail-img-title" type="text" id="cocktail-img-title"  />
											</div>
											<div class="page-title-box">
												<label class="page-title-label" for="description">Cocktail Description</label>
												<input class="page-title-input" name="cocktail-img-description" type="text" id="cocktail-img-description" value="" />
											</div>
											
											<button class="remove-cocktail-btn">Remove</button>
											
										</div>
										
										-------->
										
										<button class="add-cocktail-btn">+ Add Cocktail</button>
										
									</div>
								</div>
								
									<div class="create-blog-btn-row">
										<button class="save-blog-btn" name="save-cocktail-btn">Save Changes</button>
									</div>
								
							</div>
						</form>
						
						<!----------Featured Cocktails section starts---------------->
						
						<!----------Featured Events section starts---------------->
						
						<form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>"
						enctype="multipart/form-data">	
							<div class="admin-home-container">
								<div class="page-setting-title-box">
									<h3>Featured Events</h3>
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="section-heading">Section Heading</label>
									<input class="page-title-input" name="event-title" type="text" id="event-title" value="<?= $dataEvent['home_event_sub_heading'];?>" />
								</div>
								<div class="page-button-row">
									<div class="button-box">
										<label class="page-title-label" for="sub-heading">sub heading</label>
										<input class="page-title-input" name="event-sub-heding" type="text" id="event-sub-heding" value="<?= $dataEvent['home_event_heading'];?>" placeholder="sub heading" />
									</div>
									<div class="button-box">
										<label class="page-title-label" for="view-all-button-text">View All Text</label>
										<input class="page-title-input" name="view-all" type="text" id="view-all" value="<?= $dataEvent['home_event_view_text'];?>" placeholder="View All" />
									</div>
								</div>
								
								<div class="cocktail-line"></div>
								
								<div class="cocktail-list-box">
									<div class="page-setting-title-box">
										<h3>Events List</h3>
										
										<div class="cocktail-sub-box">
											<div class="page-title-box">
												<label class="page-title-label" for="event-image">Event Image</label>
												<input class="page-title-input" name="event-img" type="file" id="event-img" />
												<div class="cocktail-img-box"></div>
											</div>
											
											<div class="page-title-box">
												<label class="page-title-label" for="event-Category">Event Category</label>
												<input class="page-title-input" name="event-category" type="text" id="event-category" value="<?= $dataEvent['home_event_box1_category'];?>" />
											</div>
											<div class="page-title-box">
												<label class="page-title-label" for="event-title">Event Title</label>
												<input class="page-title-input" name="event-title" type="text" id="event-title" value="<?= $dataEvent['home_event_box1_heading'];?>" />
											</div>
											
											<button class="remove-cocktail-btn">Remove</button>
											
										</div>
										
										<div class="cocktail-sub-box">
											<div class="page-title-box">
												<label class="page-title-label" for="event-image">Event Image</label>
												<input class="page-title-input" name="event-img2" type="file" id="event-img" />
												<div class="cocktail-img-box"></div>
											</div>
											
											<div class="page-title-box">
												<label class="page-title-label" for="event-category">Event Category</label>
												<input class="page-title-input" name="event-category2" type="text" id="event-category" value="<?= $dataEvent['home_event_box2_category'];?>" />
											</div>
											<div class="page-title-box">
												<label class="page-title-label" for="description">Event Title</label>
												<input class="page-title-input" name="event-title2" type="text" id="event-title2" value="<?= $dataEvent['home_event_box2_heading'];?>" />
											</div>
											
											<button class="remove-cocktail-btn">Remove</button>
											
										</div>
										
										<div class="cocktail-sub-box">
											<div class="page-title-box">
												<label class="page-title-label" for="event-image">Event Image</label>
												<input class="page-title-input" name="event-img3" type="file" id="event-img" />
												<div class="cocktail-img-box"></div>
											</div>
											
											<div class="page-title-box">
												<label class="page-title-label" for="event-Category">Event Category</label>
												<input class="page-title-input" name="event-category3" type="text" id="event-category" value="<?= $dataEvent['home_event_box3_category'];?>" />
											</div>
											<div class="page-title-box">
												<label class="page-title-label" for="description">Event Title</label>
												<input class="page-title-input" name="event-title3" type="text" id="event-title" value="<?= $dataEvent['home_event_box3_heading'];?>" />
											</div>
											
											<button class="remove-cocktail-btn">Remove</button>
											
										</div>
										
										<div class="cocktail-sub-box">
											<div class="page-title-box">
												<label class="page-title-label" for="event-image">Event Image</label>
												<input class="page-title-input" name="event-img4" type="file" id="event-img" />
												<div class="cocktail-img-box"></div>
											</div>
											
											<div class="page-title-box">
												<label class="page-title-label" for="event-Category">Event Category</label>
												<input class="page-title-input" name="event-category4" type="text" id="event-category" value="<?= $dataEvent['home_event_box4_category'];?>" />
											</div>
											<div class="page-title-box">
												<label class="page-title-label" for="description">Event Title</label>
												<input class="page-title-input" name="event-title4" type="text" id="event-title" value="<?= $dataEvent['home_event_box4_heading'];?>" />
											</div>
											
											<button class="remove-cocktail-btn">Remove</button>
											
										</div>
										
										<!----------add toggle one------------->
										
										<!-------
										<div class="cocktail-sub-box">
											<div class="page-title-box">
												<label class="page-title-label" for="event-image">Event Image</label>
												<input class="page-title-input" name="event-img4" type="file" id="event-img" />
												<div class="cocktail-img-box"></div>
											</div>
											
											<div class="page-title-box">
												<label class="page-title-label" for="event-Category">Event Category</label>
												<input class="page-title-input" name="event-Category4" type="text" id="event-Category" value="" />
											</div>
											<div class="page-title-box">
												<label class="page-title-label" for="description">Event Title</label>
												<input class="page-title-input" name="Event-Title4" type="text" id="Event-Title" value="" />
											</div>
											
											<button class="remove-cocktail-btn">Remove</button>
											
										</div>
										
										--------->
										
										<button class="add-cocktail-btn">+ Add Cocktail</button>
										
									</div>
								</div>
								
								<div class="create-blog-btn-row">
									<button class="save-blog-btn" name="save-event-btn">Save Changes</button>
								</div>
								
							</div>
						</form>
						
						<!----------Featured Events section ends---------------->
						
						<!----------Client Reviews Section starts---------------->
						
						<form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>"
						enctype="multipart/form-data">	
							<div class="admin-home-container">
								<div class="page-setting-title-box">
									<h3>Client Reviews Section</h3>
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="section-heading">Section Heading</label>
									<input class="page-title-input" name="client-review-heading" type="text" id="event-title" value="<?= $dataReview['home_review_heading'];?>" />
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="section-sub-heading">Section Sub Heading</label>
									<input class="page-title-input" name="client-review-sub-heading" type="text" id="event-title" value="<?= $dataReview['home_review_sub_heading'];?>" />
								</div>
								<div class="page-button-row">
									<div class="button-box">
										<label class="page-title-label" for="view-all-button-text">Button Text</label>
										<input class="page-title-input" name="client-review-btn" type="text" id="view-all"  placeholder="Start Your Project" value="<?= $dataReview['home_review_btn_text'];?>" />
									</div>
									<div class="button-box">
										<label class="page-title-label" for="view-all-button-url">Button Url</label>
										<input class="page-title-input" name="client-review-url" type="text" id="button1" value="<?= $dataReview['home_review_btn_url'];?>" placeholder="Url" />
									</div>
								</div>
								
								<div class="cocktail-line"></div>
								
								<div class="cocktail-list-box">
									<div class="page-setting-title-box">
										<h3>Reviews List</h3>
										
										<div class="cocktail-sub-box">
											<div class="page-title-box">
												<label class="page-title-label" for="star-rating">Star Rating</label>
												<select name="review-rating" class="form-select">
													<option value="0">5</option>
													<option value="1">4</option>
													<option value="2">3</option>
													<option value="3">2</option>
													<option value="4">1</option>
												</select>
											</div>
											
											<div class="page-title-box">
												<label class="page-title-label" for="review-text">Review Text</label>
												<input class="page-title-input" name="client-review-text" type="text" id="client-review-text" value="<?= $dataReview['home_review_box1_para'];?>" />
											</div>
											<div class="page-title-box">
												<label class="page-title-label" for="client-name">Client Name</label>
												<input class="page-title-input" name="client-review-name" type="text" id="client-review-name" value="<?= $dataReview['home_review_box1_heading'];?>" />
											</div>
											<div class="page-title-box">
												<label class="page-title-label" for="client-type-event">Client Type / Event</label>
												<input class="page-title-input" name="client-review-event-type" type="text" id="client-review-even-type" value="<?= $dataReview['home_review_box1_sub_heading'];?>" />
											</div>
											
											<button class="remove-cocktail-btn">Remove</button>
											
										</div>
										
										<div class="cocktail-sub-box">
											<div class="page-title-box">
												<label class="page-title-label" for="star-rating">Star Rating</label>
												<select name="review-rating2" class="form-select">
													<option value="0">5</option>
													<option value="1">4</option>
													<option value="2">3</option>
													<option value="3">2</option>
													<option value="4">1</option>
												</select>
											</div>
											
											<div class="page-title-box">
												<label class="page-title-label" for="review-text">Review Text</label>
												<input class="page-title-input" name="client-review-text2" type="text" id="client-review-text2" value="<?= $dataReview['home_review_box2_para'];?>" />
											</div>
											<div class="page-title-box">
												<label class="page-title-label" for="client-name">Client Name</label>
												<input class="page-title-input" name="client-review-name2" type="text" id="client-review-name2" value="<?= $dataReview['home_review_box2_heading'];?>" />
											</div>
											<div class="page-title-box">
												<label class="page-title-label" for="client-type-event">Client Type / Event</label>
												<input class="page-title-input" name="client-review-event-type2" type="text" id="client-review-even-type2" value="<?= $dataReview['home_review_box2_sub_heading'];?>" />
											</div>
											
											<button class="remove-cocktail-btn">Remove</button>
											
										</div>
										
										<div class="cocktail-sub-box">
											<div class="page-title-box">
												<label class="page-title-label" for="star-rating">Star Rating</label>
												<select name="review-rating3" class="form-select">
													<option value="0">5</option>
													<option value="1">4</option>
													<option value="2">3</option>
													<option value="3">2</option>
													<option value="4">1</option>
												</select>
											</div>
											
											<div class="page-title-box">
												<label class="page-title-label" for="review-text">Review Text</label>
												<input class="page-title-input" name="client-review-text3" type="text" id="client-review-text3" value="<?= $dataReview['home_review_box3_para'];?>" />
											</div>
											<div class="page-title-box">
												<label class="page-title-label" for="client-name">Client Name</label>
												<input class="page-title-input" name="client-review-name3" type="text" id="client-review-name3" value="<?= $dataReview['home_review_box3_heading'];?>" />
											</div>
											<div class="page-title-box">
												<label class="page-title-label" for="client-type-event">Client Type / Event</label>
												<input class="page-title-input" name="client-review-event-type3" type="text" id="client-review-even-type3" value="<?= $dataReview['home_review_box3_sub_heading'];?>" />
											</div>
											
											<button class="remove-cocktail-btn">Remove</button>
											
										</div>
										
										<button class="add-cocktail-btn">+ Add Cocktail</button>
										
									</div>
								</div>
								
								<div class="create-blog-btn-row">
									<button class="save-blog-btn" name="save-review-btn">Save Changes</button>
								</div>
								
							</div>
						</form>
						
						<!----------Featured Events section starts---------------->
						
						<!----------Book Your Event Section starts---------------->
						
						<form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>"
						enctype="multipart/form-data">	
							<div class="admin-home-container">
								<div class="page-setting-title-box">
									<h3>Book Your Event Section</h3>
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="sub-heading">Sub Heading</label>
									<input class="page-title-input" name="book-event-sub-title" type="text" id="book-event-title" value="<?= $dataBook['home_book_sub_heading'];?>" placeholder="HOW IT WORKS" />
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="heading">Heading</label>
									<input class="page-title-input" name="book-event-title" type="text" id="book-event-title" value="<?= $dataBook['home_book_heading'];?>" placeholder="Book Your Event" />
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="description">Description</label>
									<input class="page-title-input" name="book-event-description" type="text" id="book-event-description" value="<?= $dataBook['home_book_description'];?>" />
								</div>
								<div class="page-button-row">
									<div class="button-box">
										<label class="page-title-label" for="description">Button 1 Text</label>
										<input class="page-title-input" name="book-event-btn" type="text" id="book-event-btn" value="<?= $dataBook['home_book_btn_text'];?>" placeholder="GET STARTED TODAY" />
									</div>
									<div class="button-box">
										<label class="page-title-label" for="description">Button 1 Url</label>
										<input class="page-title-input" name="book-event-btn-url" type="text" id="book-event-btn-url" value="<?= $dataBook['home_book_btn_url'];?>" placeholder="Button Url" />
									</div>
								</div>
								
								<div class="cocktail-line"></div>
								
								<div class="cocktail-list-box">
									<div class="page-setting-title-box">
										<h3>Steps (Fixed 3 Boxes)</h3>
										
										<div class="cocktail-sub-box">
											<h6>Step 1</h6>
											<div class="page-title-box">
												<label class="page-title-label" for="step1-title">Step 1 Title</label>
												<input class="page-title-input" name="step1-title" type="text" id="step1-title" value="<?= $dataBook['home_book_box1_title'];?>" placeholder="Choose Your Date" />
											</div>
											
											<div class="page-title-box">
												<label class="page-title-label" for="step1-description">Step 1 Description</label>
												<input class="page-title-input" name="step1-description" type="text" id="step1-description" value="<?= $dataBook['home_book_box1_description'];?>" placeholder="Select your preferred event date..." />
											</div>
											
											<button class="remove-cocktail-btn">Remove</button>
											
										</div>
										
										<div class="cocktail-sub-box">
											<h6>Step 2</h6>
											<div class="page-title-box">
												<label class="page-title-label" for="step2-title">Step 2 Title</label>
												<input class="page-title-input" name="step1-title2" type="text" id="step1-title2" value="<?= $dataBook['home_book_box2_title'];?>" placeholder="Customise Your Menu" />
											</div>
											
											<div class="page-title-box">
												<label class="page-title-label" for="step2-description">Step 2 Description</label>
												<input class="page-title-input" name="step1-description2" type="text" id="step1-description2" value="<?= $dataBook['home_book_box2_description'];?>" placeholder="Customise Your Menu" />
											</div>
											
											<button class="remove-cocktail-btn">Remove</button>
											
										</div>
										
										<div class="cocktail-sub-box">
											<h6>Step 3</h6>
											<div class="page-title-box">
												<label class="page-title-label" for="step3-title">Step 3 Title</label>
												<input class="page-title-input" name="step1-title3" type="text" id="step1-title3" value="<?= $dataBook['home_book_box3_title'];?>" placeholder="We Bring The Bar" />
											</div>
											
											<div class="page-title-box">
												<label class="page-title-label" for="step3-description">Step 3 Description</label>
												<input class="page-title-input" name="step1-description3" type="text" id="step1-description3" value="<?= $dataBook['home_book_box3_description'];?>" placeholder="We Bring The Bar" />
											</div>
											
											<button class="remove-cocktail-btn">Remove</button>
											
										</div>
										
										<button class="add-cocktail-btn">+ Add Cocktail</button>
										
									</div>
								</div>
								
								<div class="create-blog-btn-row">
									<button class="save-blog-btn" name="save-book-btn">Save Changes</button>
								</div>
								
							</div>
						</form>
						
						<!----------Book Your Event Section ends---------------->
						
						<!----------FAQ Section Starts---------------->
						
						<form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>"
						enctype="multipart/form-data">	
							<div class="admin-home-container">
								<div class="page-setting-title-box">
									<h3>FAQ Section</h3>
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="sub-heading">Sub Heading</label>
									<input class="page-title-input" name="faq-sub-title" type="text" id="faq-sub-title" value="<?= $dataFaq['home_faq_sub_heading'];?>" placeholder="FAQ" />
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="heading">Heading</label>
									<input class="page-title-input" name="faq-title" type="text" id="faq-title" value="<?= $dataFaq['home_faq_heading'];?>" placeholder="Questions?" />
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="color-heading">Color Heading</label>
									<input class="page-title-input" name="faq-color-title" type="text" id="faq-color-title" value="<?= $dataFaq['home_faq_color_heading'];?>" placeholder="We’ve Got Answers." />
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="description">Description</label>
									<input class="page-title-input" name="faq-description" type="text" id="faq-description" value="<?= $dataFaq['home_faq_description'];?>" placeholder="Everything you need to know..." />
								</div>
								
								<div class="cocktail-line"></div>
								
								<div class="cocktail-list-box">
									<div class="page-setting-title-box">
										<h3>FAQ List</h3>
										
										<div class="cocktail-sub-box">
											<div class="page-title-box">
												<label class="page-title-label" for="question">Question</label>
												<input class="page-title-input" name="faq-question-title" type="text" id="faq-question-title" value="<?= $dataFaq['home_faq_q1'];?>" />
											</div>
											
											<div class="page-title-box">
												<label class="page-title-label" for="answer">Answer</label>
												<input class="page-title-input" name="faq-answer" type="text" id="faq-answer" value="<?= $dataFaq['home_faq_a1'];?>" />
											</div>
											
											<button class="remove-cocktail-btn">Remove</button>
											
										</div>
										
										<div class="cocktail-sub-box">
											<div class="page-title-box">
												<label class="page-title-label" for="question">Question</label>
												<input class="page-title-input" name="faq-question-title2" type="text" id="faq-question-title2" value="<?= $dataFaq['home_faq_q2'];?>" />
											</div>
											
											<div class="page-title-box">
												<label class="page-title-label" for="answer">Answer</label>
												<input class="page-title-input" name="faq-answer2" type="text" id="faq-answer2" value="<?= $dataFaq['home_faq_a2'];?>" />
											</div>
											
											<button class="remove-cocktail-btn">Remove</button>
											
										</div>
										
										<div class="cocktail-sub-box">
											<div class="page-title-box">
												<label class="page-title-label" for="question">Question</label>
												<input class="page-title-input" name="faq-question-title3" type="text" id="faq-question-title3" value="<?= $dataFaq['home_faq_q3'];?>" />
											</div>
											
											<div class="page-title-box">
												<label class="page-title-label" for="answer">Answer</label>
												<input class="page-title-input" name="faq-answer3" type="text" id="faq-answer3" value="<?= $dataFaq['home_faq_a3'];?>" />
											</div>
											
											<button class="remove-cocktail-btn">Remove</button>
											
										</div>
										
										<div class="cocktail-sub-box">
											<div class="page-title-box">
												<label class="page-title-label" for="question">Question</label>
												<input class="page-title-input" name="faq-question-title4" type="text" id="faq-question-title4" value="<?= $dataFaq['home_faq_q4'];?>" />
											</div>
											
											<div class="page-title-box">
												<label class="page-title-label" for="answer">Answer</label>
												<input class="page-title-input" name="faq-answer4" type="text" id="faq-answer4" value="<?= $dataFaq['home_faq_a4'];?>" />
											</div>
											
											<button class="remove-cocktail-btn">Remove</button>
											
										</div>
										
										<div class="cocktail-sub-box">
											<div class="page-title-box">
												<label class="page-title-label" for="question">Question</label>
												<input class="page-title-input" name="faq-question-title5" type="text" id="faq-question-title5" value="<?= $dataFaq['home_faq_q5'];?>" />
											</div>
											
											<div class="page-title-box">
												<label class="page-title-label" for="answer">Answer</label>
												<input class="page-title-input" name="faq-answer5" type="text" id="faq-answer5" value="<?= $dataFaq['home_faq_a5'];?>" />
											</div>
											
											<button class="remove-cocktail-btn">Remove</button>
											
										</div>
										
										<div class="cocktail-sub-box">
											<div class="page-title-box">
												<label class="page-title-label" for="question">Question</label>
												<input class="page-title-input" name="faq-question-title6" type="text" id="faq-question-title6" value="<?= $dataFaq['home_faq_q6'];?>" />
											</div>
											
											<div class="page-title-box">
												<label class="page-title-label" for="answer">Answer</label>
												<input class="page-title-input" name="faq-answer6" type="text" id="faq-answer6" value="<?= $dataFaq['home_faq_a6'];?>" />
											</div>
											
											<button class="remove-cocktail-btn">Remove</button>
											
										</div>
										
										<button class="add-cocktail-btn">+ Add FAQ</button>
										
									</div>
								</div>
								
								<div class="create-blog-btn-row">
									<button class="save-blog-btn" name="save-faq-btn">Save Changes</button>
								</div>
								
							</div>
						</form>
						
						<!----------FAQ Section ends---------------->
						
						<!----------Get In Touch Section starts---------------->
						
						<form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>"
						enctype="multipart/form-data">	
							<div class="admin-home-container">
								<div class="page-setting-title-box">
									<h3>Get In Touch Section</h3>
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="sub-heading">Sub Heading</label>
									<input class="page-title-input" name="get-in-touch-sub-title" type="text" id="get-in-touch-sub-title" value="<?= $dataGit['home_git_sub_heading'];?>" placeholder="GET IN TOUCH" />
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="heading">Heading</label>
									<input class="page-title-input" name="get-in-touch-title" type="text" id="get-in-touch-title" value="<?= $dataGit['home_git_heading'];?>" placeholder="Let’s Create Something" />
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="color-heading">Color Heading</label>
									<input class="page-title-input" name="get-in-touch-color-title" type="text" id="get-in-touch-color-title" value="<?= $dataGit['home_git_color_heading'];?>" placeholder="Extraordinary" />
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="description">Description</label>
									<input class="page-title-input" name="get-in-touch-description" type="text" id="get-in-touch-description" value="<?= $dataGit['home_git_description'];?>" placeholder="Ready to elevate your next event? Contact us for a personalised quote..." />
								</div>
								
								<div class="cocktail-line"></div>
								
								<div class="cocktail-list-box">
									<div class="page-setting-title-box">
										<h3>Contact Information Boxes</h3>
										
										<div class="cocktail-sub-box">
											<h6>Phone</h6>
											<div class="page-title-box">
												<label class="page-title-label" for="phone-number">Phone Number</label>
												<input class="page-title-input" name="contact-phone" type="number" id="contact-phone" value="<?= $dataGit['home_git_no'];?>" placeholder="+61 400 000 000" />
											</div>
											
										</div>
										
										<div class="cocktail-sub-box">
											<h6>Email</h6>
											<div class="page-title-box">
												<label class="page-title-label" for="email address">Email Address</label>
												<input class="page-title-input" name="contact-email" type="email" id="contact-email" value="<?= $dataGit['home_git_email'];?>" placeholder="hello@shotbartending.com.au" />
											</div>
											
										</div>
										
										<div class="cocktail-sub-box">
											<h6>Location</h6>
											<div class="page-title-box">
												<label class="page-title-label" for="email address">Location Text</label>
												<input class="page-title-input" name="contact-location" type="text" id="contact-location" value="<?= $dataGit['home_git_location'];?>" placeholder="Sydney, Australia" />
											</div>
											
										</div>
										
										<div class="cocktail-line"></div>
										
										<div class="page-button-row">
											<div class="button-box">
												<label class="page-title-label" for="button-text">Button Text</label>
												<input class="page-title-input" name="contact-button" type="text" id="button1" value="<?= $dataGit['home_git_btn_text'];?>" placeholder="Button Text" />
											</div>
											<div class="button-box">
												<label class="page-title-label" for="button-url">Button 1 Url</label>
												<input class="page-title-input" name="contact-button-url" type="text" id="button1" value="<?= $dataGit['home_git_btn_url'];?>" placeholder="Button Url" />
											</div>
										</div>
										
									</div>
								</div>
								
								<div class="create-blog-btn-row">
									<button class="save-blog-btn" name="save-git-btn">Save Changes</button>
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
