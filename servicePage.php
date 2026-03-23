<?php
	require "dynamic.php";
	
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
								<input class="page-title-input" type="text" name="service-page-title" id="page-title" value="Service" placeholder="Page Title" />
							</div>
							<div class="page-title-box">
								<label class="page-title-label" for="page-slug">Page Slug</label>
								<input class="page-title-input" type="text" name="service-page-slug" id="page-title" value="service" placeholder="Page Slug" />
							</div>
						</div>
						
						
						<!-----------Home page setting start------------------------>	
						
						<!-----------Hero Banner Start------------------------>	
						
						<form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" enctype="multipart/form-data">	
						
							<div class="admin-home-container">
								<div class="page-setting-title-box">
									<h3>Hero Banner</h3>
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="sub-heading">Sub Heading</label>
									<input class="page-title-input" name="service-page-sub-title" type="text" id="page-sub-title" value="<?= $dataService['service_banner_sub_heading'];?>" placeholder="Sub Heading" />
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="heading">Heading</label>
									<input class="page-title-input" name="service-page-title" type="text" id="page-heading" value="<?= $dataService['service_banner_heading'];?>" placeholder="Heading" />
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="color-heading">Color Heading</label>
									<input class="page-title-input" name="service-page-color-title" type="text" id="color-title" value="<?= $dataService['service_banner_color_heading'];?>" placeholder="Color Heading" />
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="description">Description</label>
									<input class="page-title-input" name="service-page-description" type="text" id="page-description" value="<?= $dataService['service_banner_description'];?>" placeholder="Banner Description" />
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="description">Banner Image</label>
									<input class="page-title-input" name="service-banner-img" type="file" id="banner-img" />
									
								</div>
								<div class="page-button-row">
									<div class="button-box">
										<label class="page-title-label" for="description">Button 1 Text</label>
										<input class="page-title-input" name="service-page-button1" type="text" id="button1" value="<?= $dataService['service_banner_Btn1_text'];?>" placeholder="Button Text" />
									</div>
									<div class="button-box">
										<label class="page-title-label" for="description">Button 1 Url</label>
										<input class="page-title-input" name="service-page-button1-url" type="text" id="button1" value="<?= $dataService['service_banner_Btn1_url'];?>" placeholder="Button Url" />
									</div>
								</div>
								<div class="page-button-row">
									<div class="button-box">
										<label class="page-title-label" for="description">Button 2 Text</label>
										<input class="page-title-input" name="service-page-button2" type="text" id="button2" value="<?= $dataService['service_banner_Btn2_text'];?>" placeholder="Button Text" />
									</div>
									<div class="button-box">
										<label class="page-title-label" for="description">Button 2 Url</label>
										<input class="page-title-input" name="service-page-button2-url" type="text" id="button2" value="<?= $dataService['service_banner_Btn2_url'];?>" placeholder="Button Url" />
									</div>
								</div>
								
								<div class="create-blog-btn-row">
									<button class="save-blog-btn" name="save-service-page-btn">Save Changes</button>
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
										<label class="page-title-label" for="sub-heading">Sub Heading</label>
										<input class="page-title-input" name="serviceS-page-sub-title" type="text" id="page-sub-title" value="<?= $dataS['service_s_sub_heading'];?>" placeholder="Sub Heading" />
									</div>
									<div class="page-title-box">
										<label class="page-title-label" for="heading">Heading</label>
										<input class="page-title-input" name="serviceS-title" type="text" id="service-title" value="<?= $dataS['service_s_heading'];?>" placeholder="Heading" />
									</div>
									<div class="page-title-box">
										<label class="page-title-label" for="description">Description</label>
										<input class="page-title-input" name="serviceS-description" type="text" id="service-description" value="<?= $dataS['service_s_description'];?>" placeholder="Service Description" />
									</div>
									<div class="page-title-box">
										<label class="page-title-label" for="first-box-heading">Heading</label>
										<input class="page-title-input" name="service-page-box1-heading" type="text" id="service-first-box-heading" value="<?= $dataS['service_s_box1_heading'];?>" placeholder="private celebration" />
									</div>
									<div class="page-title-box">
										<label class="page-title-label" for="first-box-sub-heading">Description</label>
										<input class="page-title-input" name="service-page-box1-description" type="text" id="service-first-box-sub-heading" value="<?= $dataS['service_s_box1_description'];?>" placeholder="Bespoke cocktail menus crafted..." />
									</div>
									<div class="page-title-box">
										<label class="page-title-label" for="second-box-heading">Heading</label>
										<input class="page-title-input" name="service-page-box2-heading" type="text" id="service-second-box-heading" value="<?= $dataS['service_s_box2_heading'];?>" placeholder="Private Celebrations" />
									</div>
									<div class="page-title-box">
										<label class="page-title-label" for="second-box-sub-heading">Description</label>
										<input class="page-title-input" name="service-page-box2-description" type="text" id="service-second-box-sub-heading" value="<?= $dataS['service_s_box2_description'];?>" placeholder="Bespoke cocktail menus crafted..." />
									</div>
									<div class="page-title-box">
										<label class="page-title-label" for="third-box-heading">Heading</label>
										<input class="page-title-input" name="service-page-box3-heading" type="text" id="service-third-box-heading" value="<?= $dataS['service_s_box3_heading'];?>" placeholder="Private Celebrations" />
									</div>
									<div class="page-title-box">
										<label class="page-title-label" for="third-box-sub-heading">Description</label>
										<input class="page-title-input" name="service-page-box3-description" type="text" id="service-third-box-sub-heading" value="<?= $dataS['service_s_box3_description'];?>" placeholder="Bespoke cocktail menus crafted..." />
									</div>
									<div class="service-note-row">
										<p>
											<span>Note:</span>
											Service will auto display you can manage it on service option on dashboard.
										</p>
									</div>
									
										<div class="create-blog-btn-row">
											<button class="save-blog-btn" name="save-servicePage-btn">Save Changes</button>
										</div>
									
								</div>
							</form>
						
						<!----------Service section ends---------------->
						
						<!----------Client Reviews Section starts---------------->
						
						<form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>"
						enctype="multipart/form-data">	
							<div class="admin-home-container">
								<div class="page-setting-title-box">
									<h3>Client Reviews Section</h3>
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="section-heading">Section Heading</label>
									<input class="page-title-input" name="client-page-heading" type="text" id="event-title" value="<?= $datareview['service_review_heading'];?>" />
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="section-sub-heading">Section Sub Heading</label>
									<input class="page-title-input" name="client-page-sub-heading" type="text" id="event-title" value="<?= $datareview['service_review_sub_heading'];?>" />
								</div>
								<div class="page-button-row">
									<div class="button-box">
										<label class="page-title-label" for="view-all-button-text">Button Text</label>
										<input class="page-title-input" name="client-page-btn-text" type="text" id="view-all"  value="<?= $datareview['service_review_btn_text'];?>" placeholder="Start Your Project" />
									</div>
									<div class="button-box">
										<label class="page-title-label" for="view-all-button-url">Button Url</label>
										<input class="page-title-input" name="client-page-url" type="text" id="button1" value="<?= $datareview['service_review_btn_url'];?>" placeholder="Url" />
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
												<input class="page-title-input" name="client-page-box1-description" type="text" id="client-review-text" value="<?= $datareview['service_review_box1_description'];?>" />
											</div>
											<div class="page-title-box">
												<label class="page-title-label" for="client-name">Client Name</label>
												<input class="page-title-input" name="client-page-box1-name" type="text" id="client-review-name" value="<?= $datareview['service_review_box1_name'];?>" />
											</div>
											<div class="page-title-box">
												<label class="page-title-label" for="client-type-event">Client Type / Event</label>
												<input class="page-title-input" name="client-page-box1-type" type="text" id="client-review-even-type" value="<?= $datareview['service_review_box1_type'];?>" />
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
												<input class="page-title-input" name="client-page-box2-description" type="text" id="client-review-text2" value="<?= $datareview['service_review_box2_description'];?>" />
											</div>
											<div class="page-title-box">
												<label class="page-title-label" for="client-name">Client Name</label>
												<input class="page-title-input" name="client-page-box2-name" type="text" id="client-review-name2" value="<?= $datareview['service_review_box2_name'];?>" />
											</div>
											<div class="page-title-box">
												<label class="page-title-label" for="client-type-event">Client Type / Event</label>
												<input class="page-title-input" name="client-page-box2-type" type="text" id="client-review-even-type2" value="<?= $datareview['service_review_box2_type'];?>" />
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
												<input class="page-title-input" name="client-page-box3-description" type="text" id="client-review-text3" value="<?= $datareview['service_review_box3_description'];?>" />
											</div>
											<div class="page-title-box">
												<label class="page-title-label" for="client-name">Client Name</label>
												<input class="page-title-input" name="client-page-box3-name" type="text" id="client-review-name3" value="<?= $datareview['service_review_box3_name'];?>" />
											</div>
											<div class="page-title-box">
												<label class="page-title-label" for="client-type-event">Client Type / Event</label>
												<input class="page-title-input" name="client-page-box3-type" type="text" id="client-review-even-type3" value="<?= $datareview['service_review_box3_type'];?>" />
											</div>
											
											<button class="remove-cocktail-btn">Remove</button>
											
										</div>
										
										<button class="add-cocktail-btn">+ Add Cocktail</button>
										
									</div>
								</div>
								
								<div class="create-blog-btn-row">
									<button class="save-blog-btn" name="save-review_page-btn">Save Changes</button>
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
									<input class="page-title-input" name="sbest" type="text" id="book-event-title" value="<?= $databook['service_book_sub_heading'];?>" placeholder="HOW IT WORKS" />
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="heading">Heading</label>
									<input class="page-title-input" name="sbet" type="text" id="book-event-title" value="<?= $databook['service_book_heading'];?>" placeholder="Book Your Event" />
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="description">Description</label>
									<input class="page-title-input" name="sbed" type="text" id="book-event-description" value="<?= $databook['service_book_description'];?>" placeholder="Three simple steps to an unforgettable experience" />
								</div>
								<div class="page-button-row">
									<div class="button-box">
										<label class="page-title-label" for="description">Button 1 Text</label>
										<input class="page-title-input" name="sbeBtntext" type="text" id="book-event-btn" value="<?= $databook['service_book_btn_text'];?>" placeholder="GET STARTED TODAY" />
									</div>
									<div class="button-box">
										<label class="page-title-label" for="description">Button 1 Url</label>
										<input class="page-title-input" name="sbeBtnUrl" type="text" id="book-event-btn-url" value="<?= $databook['service_book_btn_url'];?>" placeholder="Button Url" />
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
												<input class="page-title-input" name="service-step1-title" type="text" id="step1-title" value="<?= $databook['service_book_box1_title'];?>" placeholder="Choose Your Date" />
											</div>
											
											<div class="page-title-box">
												<label class="page-title-label" for="step1-description">Step 1 Description</label>
												<input class="page-title-input" name="service-step1-description" type="text" id="step1-description" value="<?= $databook['service_book_box1_description'];?>" placeholder="Select your preferred event date..." />
											</div>
											
											<button class="remove-cocktail-btn">Remove</button>
											
										</div>
										
										<div class="cocktail-sub-box">
											<h6>Step 2</h6>
											<div class="page-title-box">
												<label class="page-title-label" for="step2-title">Step 2 Title</label>
												<input class="page-title-input" name="service-step1-title2" type="text" id="step1-title2" value="<?= $databook['service_book_box2_title'];?>" placeholder="Customise Your Menu" />
											</div>
											
											<div class="page-title-box">
												<label class="page-title-label" for="step2-description">Step 2 Description</label>
												<input class="page-title-input" name="service-step1-description2" type="text" id="step1-description2" value="<?= $databook['service_book_box2_description'];?>" />
											</div>
											
											<button class="remove-cocktail-btn">Remove</button>
											
										</div>
										
										<div class="cocktail-sub-box">
											<h6>Step 3</h6>
											<div class="page-title-box">
												<label class="page-title-label" for="step3-title">Step 3 Title</label>
												<input class="page-title-input" name="service-step1-title3" type="text" id="step1-title3" value="<?= $databook['service_book_box3_title'];?>" placeholder="We Bring The Bar" />
											</div>
											
											<div class="page-title-box">
												<label class="page-title-label" for="step3-description">Step 3 Description</label>
												<input class="page-title-input" name="service-step1-description3" type="text" id="step1-description3" value="<?= $databook['service_book_box3_description'];?>" placeholder="We Bring The Bar" />
											</div>
											
											<button class="remove-cocktail-btn">Remove</button>
											
										</div>
										
										<button class="add-cocktail-btn">+ Add Cocktail</button>
										
									</div>
								</div>
								
								<div class="create-blog-btn-row">
									<button class="save-blog-btn" name="save-service-book-btn">Save Changes</button>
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
									<input class="page-title-input" name="<?= $datafaq['service_faq_sub_heading'];?>" type="text" id="faq-sub-title" value="FAQ" placeholder="FAQ" />
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="heading">Heading</label>
									<input class="page-title-input" name="service-faq-title" type="text" id="faq-title" value="<?= $datafaq['service_faq_heading'];?>" placeholder="Questions?" />
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="color-heading">Color Heading</label>
									<input class="page-title-input" name="service-faq-color-title" type="text" id="faq-color-title" value="<?= $datafaq['service_faq_color_heading'];?>" placeholder="We’ve Got Answers." />
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="description">Description</label>
									<input class="page-title-input" name="service-faq-description" type="text" id="faq-description" value="<?= $datafaq['service_faq_description'];?>" placeholder="Everything you need to know..." />
								</div>
								
								<div class="cocktail-line"></div>
								
								<div class="cocktail-list-box">
									<div class="page-setting-title-box">
										<h3>FAQ List</h3>
										
										<div class="cocktail-sub-box">
											<div class="page-title-box">
												<label class="page-title-label" for="question">Question</label>
												<input class="page-title-input" name="service-faq-question-title" type="text" id="faq-question-title" value="<?= $datafaq['service_faq_Q1'];?>" />
											</div>
											
											<div class="page-title-box">
												<label class="page-title-label" for="answer">Answer</label>
												<input class="page-title-input" name="service-faq-answer" type="text" id="faq-answer" value="<?= $datafaq['service_faq_A1'];?>" />
											</div>
											
											<button class="remove-cocktail-btn">Remove</button>
											
										</div>
										
										<div class="cocktail-sub-box">
											<div class="page-title-box">
												<label class="page-title-label" for="question">Question</label>
												<input class="page-title-input" name="service-faq-question-title2" type="text" id="faq-question-title2" value="<?= $datafaq['service_faq_Q2'];?>" />
											</div>
											
											<div class="page-title-box">
												<label class="page-title-label" for="answer">Answer</label>
												<input class="page-title-input" name="service-faq-answer2" type="text" id="faq-answer2" value="<?= $datafaq['service_faq_A2'];?>" />
											</div>
											
											<button class="remove-cocktail-btn">Remove</button>
											
										</div>
										
										<div class="cocktail-sub-box">
											<div class="page-title-box">
												<label class="page-title-label" for="question">Question</label>
												<input class="page-title-input" name="service-faq-question-title3" type="text" id="faq-question-title3" value="<?= $datafaq['service_faq_Q3'];?>" />
											</div>
											
											<div class="page-title-box">
												<label class="page-title-label" for="answer">Answer</label>
												<input class="page-title-input" name="service-faq-answer3" type="text" id="faq-answer3" value="<?= $datafaq['service_faq_A3'];?>" />
											</div>
											
											<button class="remove-cocktail-btn">Remove</button>
											
										</div>
										
										<div class="cocktail-sub-box">
											<div class="page-title-box">
												<label class="page-title-label" for="question">Question</label>
												<input class="page-title-input" name="service-faq-question-title4" type="text" id="faq-question-title4" value="<?= $datafaq['service_faq_Q4'];?>" />
											</div>
											
											<div class="page-title-box">
												<label class="page-title-label" for="answer">Answer</label>
												<input class="page-title-input" name="service-faq-answer4" type="text" id="faq-answer4" value="<?= $datafaq['service_faq_A4'];?>" />
											</div>
											
											<button class="remove-cocktail-btn">Remove</button>
											
										</div>
										
										<div class="cocktail-sub-box">
											<div class="page-title-box">
												<label class="page-title-label" for="question">Question</label>
												<input class="page-title-input" name="service-faq-question-title5" type="text" id="faq-question-title5" value="<?= $datafaq['service_faq_Q5'];?>" />
											</div>
											
											<div class="page-title-box">
												<label class="page-title-label" for="answer">Answer</label>
												<input class="page-title-input" name="service-faq-answer5" type="text" id="faq-answer5" value="<?= $datafaq['service_faq_A5'];?>" />
											</div>
											
											<button class="remove-cocktail-btn">Remove</button>
											
										</div>
										
										<div class="cocktail-sub-box">
											<div class="page-title-box">
												<label class="page-title-label" for="question">Question</label>
												<input class="page-title-input" name="service-faq-question-title6" type="text" id="faq-question-title6" value="<?= $datafaq['service_faq_Q6'];?>" />
											</div>
											
											<div class="page-title-box">
												<label class="page-title-label" for="answer">Answer</label>
												<input class="page-title-input" name="service-faq-answer6" type="text" id="faq-answer6" value="<?= $datafaq['service_faq_A6'];?>" />
											</div>
											
											<button class="remove-cocktail-btn">Remove</button>
											
										</div>
										
										<button class="add-cocktail-btn">+ Add FAQ</button>
										
									</div>
								</div>
								
								<div class="create-blog-btn-row">
									<button class="save-blog-btn" name="save-service-faq-btn">Save Changes</button>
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
									<input class="page-title-input" name="service-get-in-touch-sub-title" type="text" id="get-in-touch-sub-title" value="<?= $datagit['service_git_sub_heading'];?>" placeholder="GET IN TOUCH" />
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="heading">Heading</label>
									<input class="page-title-input" name="service-get-in-touch-title" type="text" id="get-in-touch-title" value="<?= $datagit['service_git_heading'];?>" placeholder="Let’s Create Something" />
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="color-heading">Color Heading</label>
									<input class="page-title-input" name="service-get-in-touch-color-title" type="text" id="get-in-touch-color-title" value="<?= $datagit['service_git_color_heading'];?>" placeholder="Extraordinary" />
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="description">Description</label>
									<input class="page-title-input" name="service-get-in-touch-description" type="text" id="get-in-touch-description" value="<?= $datagit['service_git_description'];?>" placeholder="Ready to elevate your next event? Contact us for a personalised quote..." />
								</div>
								
								<div class="cocktail-line"></div>
								
								<div class="cocktail-list-box">
									<div class="page-setting-title-box">
										<h3>Contact Information Boxes</h3>
										
										<div class="cocktail-sub-box">
											<h6>Phone</h6>
											<div class="page-title-box">
												<label class="page-title-label" for="phone-number">Phone Number</label>
												<input class="page-title-input" name="service-contact-phone" type="number" id="contact-phone" value="<?= $datagit['service_git_phone'];?>" placeholder="+61 400 000 000" />
											</div>
											
										</div>
										
										<div class="cocktail-sub-box">
											<h6>Email</h6>
											<div class="page-title-box">
												<label class="page-title-label" for="email address">Email Address</label>
												<input class="page-title-input" name="service-contact-email" type="email" id="contact-email" value="<?= $datagit['service_git_email'];?>" placeholder="hello@shotbartending.com.au" />
											</div>
											
										</div>
										
										<div class="cocktail-sub-box">
											<h6>Location</h6>
											<div class="page-title-box">
												<label class="page-title-label" for="email address">Location Text</label>
												<input class="page-title-input" name="service-contact-location" type="text" id="contact-location" value="<?= $datagit['service_git_location'];?>" placeholder="Sydney, Australia" />
											</div>
											
										</div>
										
										<div class="cocktail-line"></div>
										
										<div class="page-button-row">
											<div class="button-box">
												<label class="page-title-label" for="button-text">Button Text</label>
												<input class="page-title-input" name="service-contact-button" type="text" id="button1" value="<?= $datagit['service_git_btn_text'];?>" placeholder="Button Text" />
											</div>
											<div class="button-box">
												<label class="page-title-label" for="button-url">Button 1 Url</label>
												<input class="page-title-input" name="service-contact-button-url" type="text" id="button1" value="<?= $datagit['service_git_btn_url'];?>" placeholder="Button Url" />
											</div>
										</div>
										
									</div>
								</div>
								
								<div class="create-blog-btn-row">
									<button class="save-blog-btn" name="save-service-git-btn">Save Changes</button>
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
