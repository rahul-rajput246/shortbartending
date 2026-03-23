<?php
	
	require "db.php";
	
		// home page start....
	
	if(isset($_POST['save-home-btn'])){
		//banner page.....
		
		$bannerSubtitle = $_POST['page-sub-title'];		
		$bannerTitle = $_POST['page-title'];
		$bannerColortitke = $_POST['color-title'];
		$bannerDescription = $_POST['page-description'];
		
		$bannerImg = $_FILES['banner-img']['name'];
		$bannerTmpimg = $_FILES['banner-img']['tmp_name'];
		
		$folder = "assets/images/" . $bannerImg;
		move_uploaded_file($bannerTmpimg, $folder);
		
		$bannerButton1 = $_POST['button1'];
		$bannerButton1Url = $_POST['button1-url'];
		$bannerButton2 = $_POST['button2'];
		$bannerButton2Url = $_POST['button2-url'];
		
		
		$sqlbanner = "INSERT INTO home_banner (
		
		home_banner_sub_heading, 
		home_banner_heading, 
		home_banner_color_heading, 
		home_banner_description, 
		home_banner_img, 
		home_banner_button1, 
		home_banner_button1_url, 
		home_banner_button2, 
		home_banner_button2_url
		
	) VALUES (?,?,?,?,?,?,?,?,?)";
		
		$stmtbanner = $conn->prepare($sqlbanner);
		
		$stmtbanner->bind_param("sssssssss",
			
			$bannerSubtitle,
			$bannerTitle,
			$bannerColortitke,
			$bannerDescription,
			$bannerImg,
			$bannerButton1,
			$bannerButton1Url,
			$bannerButton2,
			$bannerButton2Url
			
		);
		
		if($stmtbanner->execute()){
			header("Location: homePage.php");
			exit();
		} else {
			print "error inserting data" .$conn->error;
		}
	}
	
	// service page start...
	
	if(isset($_POST['save-service-btn'])){
		
		$serviceTitle = $_POST['service-title'];
		$serviceDescription = $_POST['service-description'];
		$serviceFBH = $_POST['service-first-box-heading'];
		$serviceFBSH = $_POST['service-first-box-sub-heading'];
		$serviceSBH = $_POST['service-second-box-heading'];
		$serviceSBSH = $_POST['service-second-box-sub-heading'];
		$serviceTBH = $_POST['service-third-box-heading'];
		$serviceTBSH  = $_POST['service-third-box-sub-heading'];
		
		$sqlService = "INSERT INTO home_services(
			home_service_heading,
			home_service_description,
			home_service_first_box_heading,
			home_service_first_box_description,
			home_service_second_box_heading,
			home_service_second_box_description,
			home_service_third_box_heading,
			home_service_third_box_description
		) VALUES(?,?,?,?,?,?,?,?)";
		
		$stmtService = $conn->prepare($sqlService);
		
		$stmtService->bind_param("ssssssss",
			
			$serviceTitle,
			$serviceDescription,
			$serviceFBH,
			$serviceFBSH,
			$serviceSBH,
			$serviceSBSH,
			$serviceTBH,
			$serviceTBSH
		);
		
		if($stmtService->execute()){
			header("Location: homePage.php");
			exit();
		} else {
			print "error inserting service data" . $conn->error;
		}
		
	}
	
	//cocktail page start...
	
	if(isset($_POST['save-cocktail-btn'])){
		
		$cocktailSubtitle = $_POST['cocktail-sub-title'];		
		$cocktailTitle = $_POST['cocktail-title'];
		$cocktailDescription = $_POST['cocktail-description'];
		
		$cocktailFBimg = $_FILES['cocktail-img']['name'];
		$cockatialFBTmpimg = $_FILES['cocktail-img']['tmp_name'];
		$cocktailFBTitle = $_POST['cocktail-img-title'];
		$cocktailFBD = $_POST['cocktail-img-description'];
		
		$folder2 = "assets/images/" . $cocktailFBimg;
		move_uploaded_file($cockatialFBTmpimg,$folder2);
		
		$cocktailFBimg2 = $_FILES['cocktail-img2']['name'];
		$cockatialFBTmpimg2 = $_FILES['cocktail-img2']['tmp_name'];
		$cocktailSBTitle = $_POST['cocktail-img-title'];
		$cocktailSBD = $_POST['cocktail-img-description'];
		
		$folder3 = "assets/images/" . $cocktailFBimg2;
		move_uploaded_file($cockatialFBTmpimg2 ,$folder3);
		
		$cocktailFBimg3 = $_FILES['cocktail-img3']['name'];
		$cockatialFBTmpimg3 = $_FILES['cocktail-img3']['tmp_name'];
		$cocktailTBTitle = $_POST['cocktail-img-title3'];
		$cocktailTBD = $_POST['cocktail-img-description3'];
		
		$folder4 = "assets/images/" . $cocktailFBimg3;
		move_uploaded_file($cockatialFBTmpimg3 ,$folder4);
		
		$sqlCocktail = "INSERT INTO home_cocktail(
		
			home_cocktail_sub_heading,
			home_cocktail_heading,
			home_cocktail_description,
			home_cocktail_box1_img,
			home_cocktail_box1_heading,
			home_cocktail_box1_sub_heading,
			home_cocktail_box2_img,
			home_cocktail_box2_heading,
			home_cocktail_box2_sub_heading,
			home_cocktail_box3_img,
			home_cocktail_box3_heading,
			home_cocktail_box3_sub_heading
		
		) VALUES(?,?,?,?,?,?,?,?,?,?,?,?)";
		
		$stmtCocktail = $conn->prepare($sqlCocktail);
		
		$stmtCocktail->bind_param("ssssssssssss",
		
			$cocktailSubtitle,
			$cocktailTitle,
			$cocktailDescription,
			$cocktailFBimg,
			$cocktailFBTitle,
			$cocktailFBD,
			$cocktailFBimg2,
			$cocktailSBTitle,
			$cocktailSBD,
			$cocktailFBimg3,
			$cocktailTBTitle,
			$cocktailTBD
			
		);
		
		if($stmtCocktail->execute()){
			header("Location: homePage.php");
			exit();
		} else {
			print "error inserting cocktail data" . $conn->error;
		}
		
	}
	
	// featured events start...
	
	if(isset($_POST['save-event-btn'])){
		
		$eventheading = $_POST['event-title'];
		$eventsubheading = $_POST['event-sub-heding'];
		$eventview = $_POST['view-all'];
		
		$eventbox1img = $_FILES['event-img']['name'];
		$eventbox1tmpimg = $_FILES['event-img']['tmp_name'];
		$eventbox1category = $_POST['event-category'];
		$eventbox1heading = $_POST['event-title'];
		
		$folder5 = "assets/images/" . $eventbox1img;
		move_uploaded_file($eventbox1tmpimg,$folder5);
		
		$eventbox2img = $_FILES['event-img2']['name'];
		$eventbox2tmpimg = $_FILES['event-img2']['tmp_name'];
		$eventbox2category = $_POST['event-category2'];
		$eventbox2heading = $_POST['event-title2'];
		
		$folder6 = "assets/images/" . $eventbox2img;
		move_uploaded_file($eventbox2tmpimg,$folder6);
		
		$eventbox3img = $_FILES['event-img3']['name'];
		$eventbox3tmpimg = $_FILES['event-img3']['tmp_name'];
		$eventbox3category = $_POST['event-category3'];
		$eventbox3heading = $_POST['event-title3'];
		
		$folder7 = "assets/images/" . $eventbox3img;
		move_uploaded_file($eventbox3tmpimg,$folder7);
		
		$eventbox4img = $_FILES['event-img4']['name'];
		$eventbox4tmpimg = $_FILES['event-img4']['tmp_name'];
		$eventbox4category = $_POST['event-category4'];
		$eventbox4heading = $_POST['event-title4'];
		
		$folder8 = "assets/images/" . $eventbox4img;
		move_uploaded_file($eventbox4tmpimg,$folder8);
		
		$sqlEvent = "INSERT INTO home_events(
		
			home_event_heading,
			home_event_sub_heading,
			home_event_view_text,
			home_event_box1_img,
			home_event_box1_heading,
			home_event_box1_category,
			home_event_box2_img,
			home_event_box2_heading,
			home_event_box2_category,
			home_event_box3_img,
			home_event_box3_heading,
			home_event_box3_category,
			home_event_box4_img,
			home_event_box4_heading,
			home_event_box4_category
		
		)VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
		
		$stmtEvent = $conn->prepare($sqlEvent);
		$stmtEvent->bind_param("sssssssssssssss",
		
			$eventheading,
			$eventsubheading,
			$eventview,
			$eventbox1img,
			$eventbox1heading,
			$eventbox1category,
			$eventbox2img,
			$eventbox2heading,
			$eventbox2category,
			$eventbox3img,
			$eventbox3heading,
			$eventbox3category,
			$eventbox4img,
			$eventbox4category,
			$eventbox4heading
			
		);
		
		if($stmtEvent->execute()){
			header("Location: homePage.php");
			exit();
		} else {
			print "error inserting data into featured Events" . $conn->error;
		}
		
	}
	
	// Clients Review..
	
	if(isset($_POST['save-review-btn'])){
		
		$reviewSubheading = $_POST['client-review-sub-heading'];
		$reviewheading = $_POST['client-review-heading'];
		$reviewBtn = $_POST['client-review-btn'];
		$reviewBtnurl = $_POST['client-review-url'];
		$reviewBox1Para = $_POST['client-review-text'];
		$reviewBox1heading = $_POST['client-review-name'];
		$reviewBox1Subheading = $_POST['client-review-event-type'];
		$reviewBox2Para = $_POST['client-review-text2'];
		$reviewBox2heading = $_POST['client-review-name2'];
		$reviewBox2Subheading = $_POST['client-review-event-type2'];
		$reviewBox3Para = $_POST['client-review-text3'];
		$reviewBox3heading = $_POST['client-review-name3'];
		$reviewBox3Subheading = $_POST['client-review-event-type3'];
		
		$sqlReview = "INSERT INTO home_review(
		
				home_review_sub_heading,
				home_review_heading,
				home_review_btn_text,
				home_review_btn_url,
				home_review_box1_para,
				home_review_box1_heading,
				home_review_box1_sub_heading,
				home_review_box2_para,
				home_review_box2_heading,
				home_review_box2_sub_heading,
				home_review_box3_para,
				home_review_box3_heading,
				home_review_box3_sub_heading	
		
		)VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?)";
		
		$stmtReview = $conn->prepare($sqlReview);
		$stmtReview->bind_param("sssssssssssss",
		
			$reviewSubheading,
			$reviewheading,
			$reviewBtn,
			$reviewBtnurl,
			$reviewBox1Para,
			$reviewBox1heading,
			$reviewBox1Subheading,
			$reviewBox2Para,
			$reviewBox2heading,
			$reviewBox2Subheading,
			$reviewBox3Para,
			$reviewBox3heading,
			$reviewBox3Subheading
		
		);
		
		if($stmtReview->execute()){
			header("Location: homePage.php");
			exit();
		} else{
			print "error inserting data" . $conn->error;
		}
		
	}
	
	
	// Book your event start...
	
	
	if(isset($_POST['save-book-btn'])){
		
		$bookSubheading = $_POST['book-event-sub-title'];
		$bookHeading = $_POST['book-event-title'];
		$bookDescription = $_POST['book-event-description'];
		$bookBtn = $_POST['book-event-btn'];
		$bookBtnUrl = $_POST['book-event-btn-url'];
		$bookBox1Title = $_POST['step1-title'];
		$bookBox1Description = $_POST['step1-description'];
		$bookBox2Title = $_POST['step1-title2'];
		$bookBox2Description = $_POST['step1-description2'];
		$bookBox3Title = $_POST['step1-title3'];
		$bookBox3Description = $_POST['step1-description3'];
		
		$sqlBook = "INSERT INTO home_book(
		
			home_book_sub_heading,
			home_book_heading,
			home_book_description,
			home_book_btn_text,
			home_book_btn_url,
			home_book_box1_title,
			home_book_box1_description,
			home_book_box2_title,
			home_book_box2_description,
			home_book_box3_title,
			home_book_box3_description
		
		)VALUES(?,?,?,?,?,?,?,?,?,?,?)";
		
		$stmtBook = $conn->prepare($sqlBook);
		$stmtBook->bind_param("sssssssssss",
		
			$bookSubheading,
			$bookHeading, 
			$bookDescription,
			$bookBtn,
			$bookBtnUrl, 
			$bookBox1Title, 
			$bookBox1Description,
			$bookBox2Title,
			$bookBox2Description, 
			$bookBox3Title,  
			$bookBox3Description 
			
		);
		
		if($stmtBook->execute()){
			header("Location: homePage.php");
			exit();
		} else {
			print "error inserting data into book your event" . $conn->error;
		}
		
	}
	
	
	// FAQ section start....
	
	if(isset($_POST['save-faq-btn'])){
	
		$faqSubHeading = $_POST['faq-sub-title'];
		$faqHeading = $_POST['faq-title'];
		$faqColorHeading = $_POST['faq-color-title'];
		$faqDescription = $_POST['faq-description'];
		$faqQ1 = $_POST['faq-question-title'];
		$faqA1 = $_POST['faq-answer'];
		$faqQ2 = $_POST['faq-question-title2'];
		$faqA2 = $_POST['faq-answer2'];
		$faqQ3 = $_POST['faq-question-title3'];
		$faqA3 = $_POST['faq-answer3'];
		$faqQ4 = $_POST['faq-question-title4'];
		$faqA4 = $_POST['faq-answer4'];
		$faqQ5 = $_POST['faq-question-title5'];
		$faqA5 = $_POST['faq-answer5'];
		$faqQ6 = $_POST['faq-question-title6'];
		$faqA6 = $_POST['faq-answer6'];
		
		$sqlFaq = "INSERT INTO home_faq(
		
			home_faq_sub_heading,
			home_faq_heading,
			home_faq_color_heading,
			home_faq_description,
			home_faq_q1,
			home_faq_a1,
			home_faq_q2,
			home_faq_a2,
			home_faq_q3,
			home_faq_a3,
			home_faq_q4,
			home_faq_a4,
			home_faq_q5,
			home_faq_a5,
			home_faq_q6,
			home_faq_a6
			
		)VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
		
		$stmtFaq = $conn->prepare($sqlFaq);
		$stmtFaq->bind_param("ssssssssssssssss",
		
			$faqSubHeading,
			$faqHeading,
			$faqColorHeading,
			$faqDescription,
			$faqQ1,
			$faqA1,
			$faqQ2, 
			$faqA2, 
			$faqQ3,
			$faqA3, 
			$faqQ4, 
			$faqA4, 
			$faqQ5,
			$faqA5, 
			$faqQ6, 
			$faqA6 
		
		);
	
		if($stmtFaq->execute()){
			header("Location: homePage.php");
			exit();
		} else {
			print "error inserting faq data" . $conn->error;
		}
	
	}
	
	//Get in touch start....
	
	if(isset($_POST['save-git-btn'])){
		
		$gitSubHeading = $_POST['get-in-touch-sub-title'];
		$gitHeading = $_POST['get-in-touch-title'];
		$gitColorHeading = $_POST['get-in-touch-color-title'];
		$gitDescription = $_POST['get-in-touch-description'];
		$gitNo = $_POST['contact-phone'];
		$gitEmail = $_POST['contact-email'];
		$gitLocation = $_POST['contact-location'];
		$gitBtn = $_POST['contact-button'];
		$gitBtnUrl = $_POST['contact-button-url'];
		
		
		$sqlgit = "INSERT INTO home_git(
		
			home_git_sub_heading,
			home_git_heading,
			home_git_color_heading,
			home_git_description,
			home_git_no,
			home_git_email,
			home_gir_location,
			home_git_btn_text,
			home_git_btn_url
			
			
		)VALUES(?,?,?,?,?,?,?,?,?)";
		
		$stmtGit = $conn->prepare($sqlgit);
		$stmtGit->bind_param("sssssssss",
		
			$gitSubHeading, 
			$gitHeading,
			$gitColorHeading, 
			$gitDescription, 
			$gitNo,
			$gitEmail,
			$gitLocation, 
			$gitBtn, 
			$gitBtnUrl 
		
		);
	
		if($stmtGit->execute()){
			header("Location: homePage.php");
			exit();
		} else {
			print "error inserting Git data" . $conn->error;
		}
		
	}
	
	// home page ends
	
	// service page starts
	
	// banner page start...
	
	if(isset($_POST['save-service-page-btn'])){
		
		$serviceSubtitle = $_POST['service-page-sub-title'];
		$servicetitle = $_POST['service-page-title'];
		$serviceColortitle = $_POST['service-page-color-title'];
		$serviceD = $_POST['service-page-description'];
		
		$serviceImg = $_FILES['service-banner-img']['name'];
		$serviceImgtmp = $_FILES['service-banner-img']['tmp_name'];
		
		$serviceFolder = "assets/images/" . $serviceImg;
		move_uploaded_file($serviceImgtmp,$serviceFolder);
		
		$serviceBtn = $_POST['service-page-button1'];
		$serviceBtnUrl = $_POST['service-page-button1-url'];
		$serviceBtn2 = $_POST['service-page-button2'];
		$serviceBtnUrl2 = $_POST['service-page-button2-url'];
		
		$serviceBanner = "INSERT INTO service_banner(
		
			service_banner_sub_heading,
			service_banner_heading,
			service_banner_color_heading,
			service_banner_description,
			service_banner_img,
			service_banner_Btn1_text,
			service_banner_Btn1_url,
			service_banner_Btn2_text,
			service_banner_Btn2_url
			
		)VALUES(?,?,?,?,?,?,?,?,?)";
		
		$serviceStmt = $conn->prepare($serviceBanner);
		$serviceStmt->bind_param("sssssssss",
		
			$serviceSubtitle,
			$servicetitle,
			$serviceColortitle, 
			$serviceD,
			$serviceImg, 
			$serviceBtn,
			$serviceBtnUrl,
			$serviceBtn2,
			$serviceBtnUrl2 
		
		);
		
		if($serviceStmt->execute()){
			header("Location: servicePage.php");
			exit();
		} else {
			print "error inserting data into service banner" . $conn->error;
		}
		
	}
	
	// service page start...
	
	if(isset($_POST['save-servicePage-btn'])){
		
		$serviceSsubheading = $_POST['serviceS-page-sub-title'];
		$serviceSheading = $_POST['serviceS-title'];
		$serviceSD = $_POST['serviceS-description'];
		$serviceBox1Heading = $_POST['service-page-box1-heading'];
		$serviceBox1D = $_POST['service-page-box1-description'];
		$serviceBox2Heading = $_POST['service-page-box2-heading'];
		$serviceBox2D = $_POST['service-page-box2-description'];
		$serviceBox3Heading = $_POST['service-page-box3-heading'];
		$serviceBox3D = $_POST['service-page-box3-description'];
		
		$serviceS = "INSERT INTO service_s(
		
			service_s_sub_heading,
			service_s_heading,
			service_s_description,
			service_s_box1_heading,
			service_s_box1_description,
			service_s_box2_heading,
			service_s_box2_description,
			service_s_box3_heading,
			service_s_box3_description
		
		)VALUES(?,?,?,?,?,?,?,?,?)";
		
		$serviceSstmt = $conn->prepare($serviceS);
		$serviceSstmt->bind_param("sssssssss",
		
			$serviceSsubheading,
			$serviceSheading, 
			$serviceSD,
			$serviceBox1Heading, 
			$serviceBox1D, 
			$serviceBox2Heading, 
			$serviceBox2D, 
			$serviceBox3Heading,
			$serviceBox3D 
		
		);
		
		if($serviceSstmt->execute()){
			header("Location: servicePage.php");
			exit();
		} else {
			print "error inserting data into services";
		}
		
		
	}
	
	// service what our client says start..
	
	if(isset($_POST['save-review_page-btn'])){
		
		$serviceReviewHeading = $_POST['client-page-heading'];
		$serviceReviewSubHeading = $_POST['client-page-sub-heading'];
		$serviceReviewbtnText = $_POST['client-page-btn-text'];
		$serviceReviewbtnUrl = $_POST['client-page-url'];
		$serviceReviewD = $_POST['client-page-box1-description'];
		$serviceReviewN = $_POST['client-page-box1-name'];
		$serviceReviewT = $_POST['client-page-box1-type'];
		$serviceReviewD2 = $_POST['client-page-box2-description'];
		$serviceReviewN2 = $_POST['client-page-box2-name'];
		$serviceReviewT2 = $_POST['client-page-box2-type'];
		$serviceReviewD3 = $_POST['client-page-box3-description'];
		$serviceReviewN3 = $_POST['client-page-box3-name'];
		$serviceReviewT3 = $_POST['client-page-box3-type'];
		
		$serviceReview = "INSERT INTO service_review(
		
			service_review_heading,
			service_review_sub_heading,
			service_review_btn_text,
			service_review_btn_url,
			service_review_box1_description,
			service_review_box1_name,
			service_review_box1_type,
			service_review_box2_description,
			service_review_box2_name,
			service_review_box2_type,
			service_review_box3_description,
			service_review_box3_name,
			service_review_box3_type
			
		
		)VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?)";
		
		$serviceReviewstmt = $conn->prepare($serviceReview);
		$serviceReviewstmt->bind_param("sssssssssssss",
		
			$serviceReviewHeading, 
			$serviceReviewSubHeading,
			$serviceReviewbtnText, 
			$serviceReviewbtnUrl, 
			$serviceReviewD,
			$serviceReviewN, 
			$serviceReviewT, 
			$serviceReviewD2,
			$serviceReviewN2,
			$serviceReviewT2, 
			$serviceReviewD3, 
			$serviceReviewN3,
			$serviceReviewT3 
		
		);
		
		if($serviceReviewstmt->execute()){
			header("Location: servicePage.php");
			exit();
		} else {
			print "error inserting data into client review section";
		}
		
		
	}
	
	
	// service book your event start....
	
	if(isset($_POST['save-service-book-btn'])){
		
		$serviceBSH = $_POST['sbest'];
		$serviceBH = $_POST['sbet'];
		$serviceBD = $_POST['sbed'];
		$serviceBbtn1Text = $_POST['sbeBtntext'];
		$serviceBbtn1Url = $_POST['sbeBtnUrl'];
		$serviceBbox1Title = $_POST['service-step1-title'];
		$serviceBbox1D = $_POST['service-step1-description'];
		$serviceBbox2Title = $_POST['service-step1-title2'];
		$serviceBbox2D = $_POST['service-step1-description2'];
		$serviceBbox3Title = $_POST['service-step1-title3'];
		$serviceBbox3D = $_POST['service-step1-description3'];
		
		$serviceBook = "INSERT INTO service_book(
		
			service_book_sub_heading,
			service_book_heading,
			service_book_description,
			service_book_btn_text,
			service_book_btn_url,
			service_book_box1_title,
			service_book_box1_description,
			service_book_box2_title,
			service_book_box2_description,
			service_book_box3_title,
			service_book_box3_description
		
		)VALUES(?,?,?,?,?,?,?,?,?,?,?)";
		
		$serviceBookstmt = $conn->prepare($serviceBook);
		$serviceBookstmt->bind_param("sssssssssss",
		
			$serviceBSH, 
			$serviceBH, 
			$serviceBD, 
			$serviceBbtn1Text,
			$serviceBbtn1Url, 
			$serviceBbox1Title, 
			$serviceBbox1D,
			$serviceBbox2Title, 
			$serviceBbox2D, 
			$serviceBbox3Title,
			$serviceBbox3D 
		
		);
		
		if($serviceBookstmt->execute()){
			header("Location: servicePage.php");
			exit();
		} else {
			print "error inserting data into book your event" . $conn->error;
		}
	
	}
	
	// service FAQ start...
	
	if(isset($_POST['save-service-faq-btn'])){
		
		$serviceFAQsubTitle = $_POST['service-faq-sub-title'];
		$serviceFAQTitle = $_POST['service-faq-title'];
		$serviceFAQcolorTitle = $_POST['service-faq-color-title'];
		$serviceFAQD = $_POST['service-faq-description'];
		$servicefaqQ1 = $_POST['service-faq-question-title'];
		$servicefaqA1 = $_POST['service-faq-answer'];
		$servicefaqQ2 = $_POST['service-faq-question-title2'];
		$servicefaqA2 = $_POST['service-faq-answer2'];
		$servicefaqQ3 = $_POST['service-faq-question-title3'];
		$servicefaqA3 = $_POST['service-faq-answer3'];
		$servicefaqQ4 = $_POST['service-faq-question-title4'];
		$servicefaqA4 = $_POST['service-faq-answer4'];
		$servicefaqQ5 = $_POST['service-faq-question-title5'];
		$servicefaqA5 = $_POST['service-faq-answer5'];
		$servicefaqQ6 = $_POST['service-faq-question-title6'];
		$servicefaqA6 = $_POST['service-faq-answer6'];
		
		$serviceFaq = "INSERT INTO service_faq(
		
			service_faq_sub_heading,
			service_faq_heading,
			service_faq_color_heading,
			service_faq_description,
			service_faq_Q1,
			service_faq_A1,
			service_faq_Q2,
			service_faq_A2,
			service_faq_Q3,
			service_faq_A3,
			service_faq_Q4,
			service_faq_A4,
			service_faq_Q5,
			service_faq_A5,
			service_faq_Q6,
			service_faq_A6
		
		)VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
		
		$serviceFaqstmt = $conn->prepare($serviceFaq);
		$serviceFaqstmt->bind_param("ssssssssssssssss",
		
			$serviceFAQsubTitle,
			$serviceFAQTitle, 
			$serviceFAQcolorTitle,
			$serviceFAQD, 
			$servicefaqQ1,
			$servicefaqA1, 
			$servicefaqQ2, 
			$servicefaqA2, 
			$servicefaqQ3,
			$servicefaqA3, 
			$servicefaqQ4,
			$servicefaqA4, 
			$servicefaqQ5,
			$servicefaqA5,
			$servicefaqQ6, 
			$servicefaqA6 
		
		);
		
		if($serviceFaqstmt->execute()){
			header("Location: servicePage.php");
			exit();
		} else {
			print "error inserting data into FAQ" . $conn->error;
		}
		
	}
	
	//  service get in touch start..
	
	if(isset($_POST['save-service-git-btn'])){
		
		$serviceGitSubTitle = $_POST['service-get-in-touch-sub-title'];
		$serviceGitTitle = $_POST['service-get-in-touch-title'];
		$serviceGitColorTitle = $_POST['service-get-in-touch-color-title'];
		$serviceGitD = $_POST['service-get-in-touch-description'];
		$serviceGitPhone = $_POST['service-contact-phone'];
		$serviceGitEmail = $_POST['service-contact-email'];
		$serviceGitLocation = $_POST['service-contact-location'];
		$serviceGitBtn = $_POST['service-contact-button'];
		$serviceGitBtnUrl = $_POST['service-contact-button-url'];
		
		$serviceGit = "INSERT INTO service_git(
		
			service_git_sub_heading	,
			service_git_heading,
			service_git_color_heading,
			service_git_description,
			service_git_phone,
			service_git_email,
			service_git_location,
			service_git_btn_text,
			service_git_btn_url
		
		)VALUES(?,?,?,?,?,?,?,?,?)";
		
		$serviceGitstmt = $conn->prepare($serviceGit);
		$serviceGitstmt->bind_param("sssssssss",
		
			$serviceGitSubTitle, 
			$serviceGitTitle, 
			$serviceGitColorTitle, 
			$serviceGitD, 
			$serviceGitPhone, 
			$serviceGitEmail, 
			$serviceGitLocation, 
			$serviceGitBtn,
			$serviceGitBtnUrl 
		
		);
		
		if($serviceGitstmt->execute()){
			header("Location: servicePage.php");
			exit();
		} else {
			print "error inserting data into Get in Touch" . $conn->error;
		}
		
	}
	
	//gallery section start...
	
	if(isset($_POST['save-gallery-banner-btn'])){
		
		$galleryBST = $_POST['gallery-page-sub-title'];
		$galleryBT = $_POST['gallery-page-title'];
		$galleryBCT = $_POST['gallery-color-title'];
		$galleryBD = $_POST['gallery-page-description'];
		
		$galleryBImg = $_FILES['gallery-banner-img']['name'];
		$galleryBImgtmp = $_FILES['gallery-banner-img']['tmp_name'];
		
		$galleryFolder = "assets/images/" . $galleryBImg;
		move_uploaded_file($galleryBImgtmp , $galleryFolder);
		
		$galleryBbtn1 = $_POST['gallery-button1'];
		$galleryBbtn1url = $_POST['gallery-button1-url'];
		$galleryBbtn2 = $_POST['gallery-button2'];
		$galleryBbtn1url2 = $_POST['gallery-button2-url'];
		
		$galleryBanner = "INSERT INTO gallery_banner(
		
			gallery_banner_sub_heading,
			gallery_banner_heading,
			gallery_banner_color_heading,
			gallery_banner_description,
			gallery_banner_img,
			gallery_banner_btn1_text,
			gallery_banner_btn1_url,
			gallery_banner_btn2_text,
			gallery_banner_btn2_url
		
		)VALUES(?,?,?,?,?,?,?,?,?)";
		
		$gallerybannerstmt = $conn->prepare($galleryBanner);
		$gallerybannerstmt->bind_param("sssssssss",
		
			$galleryBST, 
			$galleryBT, 
			$galleryBCT,
			$galleryBD, 
			$galleryBImg, 
			$galleryBbtn1,
			$galleryBbtn1url, 
			$galleryBbtn2,
			$galleryBbtn1url2 
		
		);
		
		if($gallerybannerstmt->execute()){
			header("Location: galleryPage.php");
			exit();
		} else {
			print "error inserting data in gallery banner" . $conn->error;
		}
		
		
	}
	
	// gallery images start....
	
	if(isset($_POST['save-gallery-images-btn'])){
		
		$galleryImgbtn1 = $_POST['gallery-btn1'];
		$galleryImgbtn2 = $_POST['gallery-btn2'];
		$galleryImgbtn3 = $_POST['gallery-btn3'];
		
		$galleryimg1 = $_FILES['gallery-img1']['name'];
		$galleryimg1tmp = $_FILES['gallery-img1']['tmp_name'];
		$galleryfolder2 = "assets/images/" . $galleryimg1;
		move_uploaded_file($galleryimg1tmp, $galleryfolder2);
		
		$galleryImgTitle = $_POST['gallery-img1-text'];
		
		$galleryimg2 = $_FILES['gallery-img2']['name'];
		$galleryimg2tmp = $_FILES['gallery-img2']['tmp_name'];
		$galleryfolder3 = "assets/images/" . $galleryimg2;
		move_uploaded_file($galleryimg2tmp, $galleryfolder3);
		
		$galleryImgTitle2 = $_POST['gallery-img2-text'];
		
		$galleryimg3 = $_FILES['gallery-img3']['name'];
		$galleryimg3tmp = $_FILES['gallery-img3']['tmp_name'];
		$galleryfolder4 = "assets/images/" . $galleryimg3;
		move_uploaded_file($galleryimg3tmp, $galleryfolder4);
		
		$galleryImgTitle3 = $_POST['gallery-img3-text'];
		
		$galleryimg4 = $_FILES['gallery-img4']['name'];
		$galleryimg4tmp = $_FILES['gallery-img4']['tmp_name'];
		$galleryfolder5 = "assets/images/" . $galleryimg4;
		move_uploaded_file($galleryimg4tmp, $galleryfolder5);
		
		$galleryImgTitle4 = $_POST['gallery-img4-text'];
		
		$galleryimg5 = $_FILES['gallery-img5']['name'];
		$galleryimg5tmp = $_FILES['gallery-img5']['tmp_name'];
		$galleryfolder6 = "assets/images/" . $galleryimg5;
		move_uploaded_file($galleryimg5tmp, $galleryfolder6);
		
		$galleryImgTitle5 = $_POST['gallery-img5-text'];
		
		$galleryimg6 = $_FILES['gallery-img6']['name'];
		$galleryimg6tmp = $_FILES['gallery-img6']['tmp_name'];
		$galleryfolder7 = "assets/images/" . $galleryimg6;
		move_uploaded_file($galleryimg6tmp, $galleryfolder7);
		
		$galleryImgTitle6 = $_POST['gallery-img6-text'];
		
		$galleryimg7 = $_FILES['gallery-img7']['name'];
		$galleryimg7tmp = $_FILES['gallery-img7']['tmp_name'];
		$galleryfolder8 = "assets/images/" . $galleryimg7;
		move_uploaded_file($galleryimg7tmp, $galleryfolder8);
		
		$galleryImgTitle7 = $_POST['gallery-img7-text'];
		
		$galleryimg8 = $_FILES['gallery-img8']['name'];
		$galleryimg8tmp = $_FILES['gallery-img8']['tmp_name'];
		$galleryfolder9 = "assets/images/" . $galleryimg8;
		move_uploaded_file($galleryimg8tmp, $galleryfolder9);
		
		$galleryImgTitle8 = $_POST['gallery-img8-text'];
		
		$galleryimg9 = $_FILES['gallery-img9']['name'];
		$galleryimg9tmp = $_FILES['gallery-img9']['tmp_name'];
		$galleryfolder10 = "assets/images/" . $galleryimg9;
		move_uploaded_file($galleryimg9tmp, $galleryfolder10);
		
		$galleryImgTitle9 = $_POST['gallery-img9-text'];
		
		// second images section
		
		$gallery2img1 = $_FILES['gallery2-img1']['name'];
		$gallery2img1tmp = $_FILES['gallery2-img1']['tmp_name'];
		$gallery2folder2 = "assets/images/" . $gallery2img1;
		move_uploaded_file($gallery2img1tmp, $gallery2folder2);
		
		$gallery2ImgTitle = $_POST['gallery2-img1-text'];
		
		$gallery2img2 = $_FILES['gallery2-img2']['name'];
		$gallery2img2tmp = $_FILES['gallery2-img2']['tmp_name'];
		$gallery2folder3 = "assets/images/" . $gallery2img2;
		move_uploaded_file($gallery2img2tmp, $gallery2folder3);
		
		$gallery2ImgTitle2 = $_POST['gallery2-img2-text'];
		
		$gallery2img3 = $_FILES['gallery2-img3']['name'];
		$gallery2img3tmp = $_FILES['gallery2-img3']['tmp_name'];
		$gallery2folder4 = "assets/images/" . $gallery2img3;
		move_uploaded_file($gallery2img3tmp, $gallery2folder4);
		
		$gallery2ImgTitle3 = $_POST['gallery2-img3-text'];
		
		$gallery2img4 = $_FILES['gallery2-img4']['name'];
		$gallery2img4tmp = $_FILES['gallery2-img4']['tmp_name'];
		$gallery2folder5 = "assets/images/" . $gallery2img4;
		move_uploaded_file($gallery2img4tmp, $gallery2folder5);
		
		$gallery2ImgTitle4 = $_POST['gallery2-img4-text'];
		
		$gallery2img5 = $_FILES['gallery2-img5']['name'];
		$gallery2img5tmp = $_FILES['gallery2-img5']['tmp_name'];
		$gallery2folder6 = "assets/images/" . $gallery2img5;
		move_uploaded_file($gallery2img5tmp, $gallery2folder6);
		
		$gallery2ImgTitle5 = $_POST['gallery2-img5-text'];
		
		$gallery2img6 = $_FILES['gallery2-img6']['name'];
		$gallery2img6tmp = $_FILES['gallery2-img6']['tmp_name'];
		$gallery2folder7 = "assets/images/" . $gallery2img6;
		move_uploaded_file($gallery2img6tmp, $gallery2folder7);
		
		$gallery2ImgTitle6 = $_POST['gallery2-img6-text'];
		
		$gallery2img7 = $_FILES['gallery2-img7']['name'];
		$gallery2img7tmp = $_FILES['gallery2-img7']['tmp_name'];
		$gallery2folder8 = "assets/images/" . $gallery2img7;
		move_uploaded_file($gallery2img7tmp, $gallery2folder8);
		
		$gallery2ImgTitle7 = $_POST['gallery2-img7-text'];
		
		$gallery2img8 = $_FILES['gallery2-img8']['name'];
		$gallery2img8tmp = $_FILES['gallery2-img8']['tmp_name'];
		$gallery2folder9 = "assets/images/" . $gallery2img8;
		move_uploaded_file($gallery2img8tmp, $gallery2folder9);
		
		$gallery2ImgTitle8 = $_POST['gallery2-img8-text'];
		
		$gallery2img9 = $_FILES['gallery2-img9']['name'];
		$gallery2img9tmp = $_FILES['gallery2-img9']['tmp_name'];
		$gallery2folder10 = "assets/images/" . $gallery2img9;
		move_uploaded_file($gallery2img9tmp, $gallery2folder10);
		
		$gallery2ImgTitle9 = $_POST['gallery2-img9-text'];
		
		// third images section
		
		$gallery3img1 = $_FILES['gallery3-img1']['name'];
		$gallery3img1tmp = $_FILES['gallery3-img1']['tmp_name'];
		$gallery3folder2 = "assets/images/" . $gallery3img1;
		move_uploaded_file($gallery3img1tmp, $gallery3folder2);
		
		$gallery3ImgTitle = $_POST['gallery3-img1-text'];
		
		$gallery3img2 = $_FILES['gallery3-img2']['name'];
		$gallery3img2tmp = $_FILES['gallery3-img2']['tmp_name'];
		$gallery3folder3 = "assets/images/" . $gallery3img2;
		move_uploaded_file($gallery3img2tmp, $gallery3folder3);
		
		$gallery3ImgTitle2 = $_POST['gallery3-img2-text'];
		
		$gallery3img3 = $_FILES['gallery3-img3']['name'];
		$gallery3img3tmp = $_FILES['gallery3-img3']['tmp_name'];
		$gallery3folder4 = "assets/images/" . $gallery3img3;
		move_uploaded_file($gallery3img3tmp, $gallery3folder4);
		
		$gallery3ImgTitle3 = $_POST['gallery3-img3-text'];
		
		$gallery3img4 = $_FILES['gallery3-img4']['name'];
		$gallery3img4tmp = $_FILES['gallery3-img4']['tmp_name'];
		$gallery3folder5 = "assets/images/" . $gallery3img4;
		move_uploaded_file($gallery3img4tmp, $gallery3folder5);
		
		$gallery3ImgTitle4 = $_POST['gallery3-img4-text'];
		
		$gallery3img5 = $_FILES['gallery3-img5']['name'];
		$gallery3img5tmp = $_FILES['gallery3-img5']['tmp_name'];
		$gallery3folder6 = "assets/images/" . $gallery3img5;
		move_uploaded_file($gallery3img5tmp, $gallery3folder6);
		
		$gallery3ImgTitle5 = $_POST['gallery3-img5-text'];
		
		$gallery3img6 = $_FILES['gallery3-img6']['name'];
		$gallery3img6tmp = $_FILES['gallery3-img6']['tmp_name'];
		$gallery3folder7 = "assets/images/" . $gallery3img6;
		move_uploaded_file($gallery3img6tmp, $gallery3folder7);
		
		$gallery3ImgTitle6 = $_POST['gallery3-img6-text'];
		
		$gallery3img7 = $_FILES['gallery3-img7']['name'];
		$gallery3img7tmp = $_FILES['gallery3-img7']['tmp_name'];
		$gallery3folder8 = "assets/images/" . $gallery3img7;
		move_uploaded_file($gallery3img7tmp, $gallery3folder8);
		
		$gallery3ImgTitle7 = $_POST['gallery3-img7-text'];
		
		$gallery3img8 = $_FILES['gallery3-img8']['name'];
		$gallery3img8tmp = $_FILES['gallery3-img8']['tmp_name'];
		$gallery3folder9 = "assets/images/" . $gallery3img8;
		move_uploaded_file($gallery3img8tmp, $gallery3folder9);
		
		$gallery3ImgTitle8 = $_POST['gallery3-img8-text'];
		
		$gallery3img9 = $_FILES['gallery3-img9']['name'];
		$gallery3img9tmp = $_FILES['gallery3-img9']['tmp_name'];
		$gallery3folder10 = "assets/images/" . $gallery3img9;
		move_uploaded_file($gallery3img9tmp, $gallery3folder10);
		
		$gallery3ImgTitle9 = $_POST['gallery3-img9-text'];
		
		
		$galleryImgsql = "INSERT INTO gallery_img(
		
			gallery_img_btn1_text,
			gallery_img_btn2_text,
			gallery_img_btn3_text,
			gallery_img_img1,
			gallery_img_img1_title,
			gallery_img_img2,
			gallery_img_img2_title,
			gallery_img_img3,
			gallery_img_img3_title,
			gallery_img_img4,
			gallery_img_img4_title,
			gallery_img_img5,
			gallery_img_img5_title,
			gallery_img_img6,
			gallery_img_img6_title,
			gallery_img_img7,
			gallery_img_img7_title,
			gallery_img_img8,
			gallery_img_img8_title,
			gallery_img_img9,
			gallery_img_img9_title,
			gallery_img2_img1,
			gallery_img2_img1_title,
			gallery_img2_img2,
			gallery_img2_img2_title,
			gallery_img2_img3,
			gallery_img2_img3_title,
			gallery_img2_img4,
			gallery_img2_img4_title,
			gallery_img2_img5,
			gallery_img2_img5_title,
			gallery_img2_img6,
			gallery_img2_img6_title,
			gallery_img2_img7,
			gallery_img2_img7_title,
			gallery_img2_img8,
			gallery_img2_img8_title,
			gallery_img2_img9,
			gallery_img2_img9_title,
			gallery_img3_img1,
			gallery_img3_img1_title,
			gallery_img3_img2,
			gallery_img3_img2_title,
			gallery_img3_img3,
			gallery_img3_img3_title,
			gallery_img3_img4,
			gallery_img3_img4_title,
			gallery_img3_img5,
			gallery_img3_img5_title,
			gallery_img3_img6,
			gallery_img3_img6_title,
			gallery_img3_img7,
			gallery_img3_img7_title,
			gallery_img3_img8,
			gallery_img3_img8_title,
			gallery_img3_img9,
			gallery_img3_img9_title
		)VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)"; 
		
		$galleryImgstmt = $conn->prepare($galleryImgsql);
		$galleryImgstmt->bind_param("sssssssssssssssssssssssssssssssssssssssssssssssssssssssss",
		
			$galleryImgbtn1,
			$galleryImgbtn2, 
			$galleryImgbtn3, 
			$galleryimg1,
			$galleryImgTitle,			
			$galleryimg2,
			$galleryImgTitle2,			
			$galleryimg3,
			$galleryImgTitle3,			
			$galleryimg4,
			$galleryImgTitle4,
			$galleryimg5,
			$galleryImgTitle5,
			$galleryimg6, 
			$galleryImgTitle6,
			$galleryimg7,
			$galleryImgTitle7,
			$galleryimg8,
			$galleryImgTitle8,
			$galleryimg9,
			$galleryImgTitle9,
			$gallery2img1,
			$gallery2ImgTitle,			
			$gallery2img2,
			$gallery2ImgTitle2,			
			$gallery2img3,
			$gallery2ImgTitle3,			
			$gallery2img4,
			$gallery2ImgTitle4,
			$gallery2img5,
			$gallery2ImgTitle5,
			$gallery2img6, 
			$gallery2ImgTitle6,
			$gallery2img7,
			$gallery2ImgTitle7,
			$gallery2img8,
			$gallery2ImgTitle8,
			$gallery2img9,
			$gallery2ImgTitle9, 
			$gallery3img1,
			$gallery3ImgTitle,			
			$gallery3img2,
			$gallery3ImgTitle2,			
			$gallery3img3,
			$gallery3ImgTitle3,			
			$gallery3img4,
			$gallery3ImgTitle4,
			$gallery3img5,
			$gallery3ImgTitle5,
			$gallery3img6, 
			$gallery3ImgTitle6,
			$gallery3img7,
			$gallery3ImgTitle7,
			$gallery3img8,
			$gallery3ImgTitle8,
			$gallery3img9,
			$gallery3ImgTitle9
		
		);
		
		if($galleryImgstmt->execute()){
			header("Location: galleryPage.php");
			exit();
		} else {
			print "error inserting data into gallery images section" . $conn->error;
		}
		
	}
	
	
	// contact banner page start...
	
	if(isset($_POST['save-contact-banner-btn'])){
		
		$contactBSH = $_POST['contact-sub-title'];
		$contactBH = $_POST['contact-title'];
		$contactBCH = $_POST['contact-color-title'];
		$contactBD = $_POST['contact-description'];
		
		$contactBimg = $_FILES['contact-banner-img']['name'];
		$contactBimgtmp = $_FILES['contact-banner-img']['tmp_name'];
		
		$contactFolder = "assets/images/" . $contactBimg;
		move_uploaded_file($contactBimgtmp, $contactFolder);
		
		$contactBbtn1Text = $_POST['contact-button1'];
		$contactBbtn1Url = $_POST['contact-button1-url'];
		$contactBbtn2Text = $_POST['contact-button2'];
		$contactBbtn2Url = $_POST['contact-button2-url'];
		
		$contactBsql = "INSERT INTO contact_banner(
		
			contact_banner_sub_heading,
			contact_banner_heading,
			contact_banner_color_heading,
			contact_banner_description,
			contact_banner_img,
			contact_banner_btn1_text,
			contact_banner_btn1_url,
			contact_banner_btn2_text,
			contact_banner_btn2_url
		
		)VALUES(?,?,?,?,?,?,?,?,?)";
		
		$contactBstmt = $conn->prepare($contactBsql);
		$contactBstmt->bind_param("sssssssss",
		
			$contactBSH, 
			$contactBH,
			$contactBCH,
			$contactBD, 
			$contactBimg,
			$contactBbtn1Text, 
			$contactBbtn1Url,
			$contactBbtn2Text, 
			$contactBbtn2Url
			
		);
		
		if($contactBstmt->execute()){
			header("Location: contactPage.php");
			exit();
		} else {
			print "error inseting data into contact banner section" . $conn->error;
		}
		
	}
	
	// contact Get in touch start....
	
	if(isset($_POST['save-contact-git-btn'])){
		
		$contactgitsh = $_POST['contact-get-in-touch-sub-title'];
		$contactgith = $_POST['contact-get-in-touch-title'];
		$contactgitch = $_POST['contact-get-in-touch-color-title'];
		$contactgitd = $_POST['contact-get-in-touch-description'];
		$contactgitPhone = $_POST['contact-contact-phone'];
		$contactgitGmail = $_POST['contact-contact-email'];
		$contactgitLocation = $_POST['contact-contact-location'];
		$contactgitBtn = $_POST['contact-contact-button'];
		$contactgitBtnUrl = $_POST['contact-contact-button-url'];
		
		$contactgitsql = "INSERT INTO contact_git(
		
			contact_git_sub_heading,
			contact_git_heading,
			contact_git_color_heading,
			contact_git_description,
			contact_git_phone,
			contact_git_email,
			contact_git_location,
			contact_git_btn_text,
			contact_git_btn_url
		
		)VALUES(?,?,?,?,?,?,?,?,?)";
		
		$contactgitstmt = $conn->prepare($contactgitsql);
		$contactgitstmt->bind_param("sssssssss",
		
			$contactgitsh, 
			$contactgith, 
			$contactgitch, 
			$contactgitd, 
			$contactgitPhone, 
			$contactgitGmail, 
			$contactgitLocation, 
			$contactgitBtn, 
			$contactgitBtnUrl 
		
		);
		
		if($contactgitstmt->execute()){
			header("Location: contactPage.php");
			exit();
		} else {
			print "error inserting data into contact Get in touch" . $conn->error;
		}
		
	}
	
	// get quote page start...
	
	if(isset($_POST['save-getquote-banner-btn'])){
		
		$getquoteSubHeading = $_POST['getquote-sub-title'];
		$getquoteHeading = $_POST['getquote-title'];
		$getquoteColorHeading = $_POST['getquote-color-title'];
		
		$getquoteimg = $_FILES['getquote-banner-img']['name'];
		$getquoteimgtmp = $_FILES['getquote-banner-img']['tmp_name'];
		
		$getquoteFolder = "assets/images/" . $getquoteimg;
		move_uploaded_file($getquoteimgtmp , $getquoteFolder);
		
		$getquotesql = "INSERT INTO getquote_banner(
		
			getquote_banner_img,
			getquote_banner_sub_heading,
			getquote_banner_heading,
			getquote_banner_color_heading
		
		)VALUES(?,?,?,?)";
		
		$getquotestmt = $conn->prepare($getquotesql);
		$getquotestmt->bind_param("ssss",
		
			$getquoteimg, 
			$getquoteSubHeading, 
			$getquoteHeading, 
			$getquoteColorHeading
			
			
		);
		
		if($getquotestmt->execute()){
			header("Location: getquotePage.php");
			exit();
		} else {
		 	print "error inserting data into get quote" . $conn->error;
		}
		
	}
	
	// Blog page start ... create blog page  
	
	
	if(isset($_POST['save-blog-btn'])){
		
		$blog_title = $_POST['blog_title'];
		$blog_sub_title = $_POST['blog_sub_title'];
		$blog_status = $_POST['blog_status'];
		$blog_category = $_POST['blog_category'];
		$blog_content = $_POST['content-text'];
		
		$blog_img = $_FILES['blog_img']['name'];
		$blog_img_tmp = $_FILES['blog_img']['tmp_name'];
		
		$blogFolder = "assets/images/" . $blog_img;
		move_uploaded_file($blog_img_tmp, $blogFolder);
		
		$blog_sql = "INSERT INTO blogpage(
		
			blogPage_title,
			blogpage_sub_title,
			blogPage_status,
			blogPage_category,
			blogpage_content,
			blogPage_img
		
		)VALUES(?,?,?,?,?,?)";
		
		$blog_stmt = $conn->prepare($blog_sql);
		$blog_stmt->bind_param("ssssss",
		
			$blog_title,
			$blog_sub_title,
			$blog_status,
			$blog_category,
			$blog_content,
			$blog_img 
			
		);
		
		if($blog_stmt->execute()){
			header("Location:blogPage.php");
			exit();
		} else {
			print "error creating blog". $conn->error;
		}
		
	}
	
	// Blog edit start
	
	if(isset($_POST['edit-blog-btn'])){
		
		$blog_title = $_POST['blog_title'];
		$blog_sub_title = $_POST['blog_sub_title'];
		$blog_status = $_POST['blog_status'];
		$blog_category = $_POST['blog_category'];
		$blog_content = $_POST['blog-content-text'];
		
		$blog_id = $_POST['blog_id'];
		
		$getBlog = "SELECT * FROM blogpage WHERE blog_id = '$blog_id'";
		$result = mysqli_query($conn,$getBlog);
		$rowblog = mysqli_fetch_assoc($result);
		
		if(!empty($_FILES['blog_img']['name'])){
			
			$blog_img = $_FILES['blog_img']['name'];
			$blog_img_tmp = $_FILES['blog_img']['tmp_name'];
			
			$blogFolder = "assets/images/" . $blog_img;
			move_uploaded_file($blog_img_tmp, $blogFolder);
			
		} else {
			
			$blog_img = $rowblog['blogPage_img'];
			
		}
		
		
		$blog_sql = "UPDATE blogpage SET 
		
		blogPage_title = '$blog_title',
		blogpage_sub_title = '$blog_sub_title',
		blogPage_status = '$blog_status',
		blogPage_category = '$blog_category',
		blogpage_content = '$blog_content',
		blogPage_img = '$blog_img'
		WHERE blog_id = '$blog_id'";
		
		if ($conn->query($blog_sql) === TRUE) {
		  header("Location: blogPage.php");
		  exit();
		} else {
		  echo "Error updating record: " . $conn->error;
		}
		
		
	}
	
	// blog delete query 
	
	if(isset($_GET['blog_delete'])){
		
		$blog_id = $_GET['blog_delete'];
		
		$blodDelete = "DELETE FROM blogpage WHERE blog_id = '$blog_id'";
			
			if($conn->query($blodDelete) === TRUE){
				header("Location:blog.php");
				exit();
			} else {
				print "error deleting data" . $conn->error;
			}
		}
		
		// blog Add category 
		
		if(isset($_POST['create_category_btn'])){
			
			$blog_category_name = $_POST['create_category_name'];
			$blog_category_status = $_POST['create_category_status'];
			
			$blog_categorySql = "INSERT INTO blog_category(blog_category_name,blog_category_status)VALUES(?,?)";
			
			$blog_categoryStmt = $conn->prepare($blog_categorySql);
			$blog_categoryStmt->bind_param("ss",
			
				$blog_category_name,
				$blog_category_status
			
			);
			
			if($blog_categoryStmt->execute()){
				header("Location: category.php");
			} else {
				print "error inserting category" . $conn->error;
			}
			
		}
		
		
	// Edit Blog Add Category 	
		
		if(isset($_POST['edit_category_btn'])){
			
			$blog_category_name = $_POST['create_category_name'];
			$blog_category_status = $_POST['create_category_status'];
			
			$blog_category_edit = $_POST['category_edit_id'];
			
			$blog_category_edit_update = "UPDATE blog_category SET
			
				blog_category_name = '$blog_category_name',
				blog_category_status = '$blog_category_status'
				WHERE id = '$blog_category_edit'";
				
			if ($conn->query($blog_category_edit_update) === TRUE) {
			  header("Location: category.php");
			  exit();
			} else {
			  echo "Error updating record: " . $conn->error;
			}
			
		}
		
	// Delete Blog Add Category
	
	if(isset($_GET['delete_category'])){
		
		$delete_category = $_GET['delete_category'];
		
		$category_deleteSql = "DELETE FROM blog_category WHERE id = '$delete_category'";
		
		if($conn->query($category_deleteSql) === TRUE){
			header("Location: category.php");
			exit();
		} else {
			print "error deleting category" . $conn->error;
		}
		
	}
	
	// Service Create start..
	
	if(isset($_POST['service_create_btn'])){
		
		$service_create_title = $_POST['service_create_title'];
		$service_create_status = $_POST['service_create_status'];
		$service_create_content = $_POST['service_create_content_text'];
		
		if(!empty($_FILES['service_create_img']['name'])){
			
			$service_create_img = $_FILES['service_create_img']['name'];
			$service_create_imgtmp = $_FILES['service_create_img']['tmp_name'];
			
			$service_createFolder = "assets/images/" . $service_create_img;
			move_uploaded_file($service_create_imgtmp,$service_createFolder);
			
		} else {
			
			$service_create_img = '';
			
		}
		
		$service_create_sql = "INSERT INTO service_create(
		
			service_create_img,
			service_create_title,
			service_create_status,
			service_create_content
		
		)VALUES(?,?,?,?)";
		
		$service_create_stmt = $conn->prepare($service_create_sql);
		$service_create_stmt->bind_param("ssss",
		
			$service_create_img,
			$service_create_title,
			$service_create_status,
			$service_create_content
			
		);
		
		if($service_create_stmt->execute()){
			header("Location: manageServices.php");
			exit();
		} else{
			print "error inserting data" . $conn->error;
		}
		
	}
	
	// Service Create Edit start..
	
	if(isset($_POST['service_create_edit_btn'])){
		
		$service_create_title = $_POST['service_create_title'];
		$service_create_status = $_POST['service_create_status'];
		$service_create_content = $_POST['service_create_content_text'];
		
		$service_edit_id = $_POST['service_edit_id'];
		
		$service_editSql = "SELECT * FROM service_create WHERE id = '$service_edit_id'";
		$service_editResult = mysqli_query($conn,$service_editSql);
		$service_editData = mysqli_fetch_assoc($service_editResult);
		
		if(!empty($_FILES['service_create_img']['name'])){
			
			$service_create_img = $_FILES['service_create_img']['name'];
			$service_create_imgtmp = $_FILES['service_create_img']['tmp_name'];
			
			$service_createFolder = "assets/images/" . $service_create_img;
			move_uploaded_file($service_create_imgtmp,$service_createFolder);
			
		} else {
			
			$service_create_img = $service_editData['service_create_img'];
			
		}
		
		$service_create_update = "UPDATE service_create SET
		
			service_create_title = '$service_create_title',
			service_create_status = '$service_create_status',
			service_create_content = '$service_create_content',
			service_create_img = '$service_create_img'
			WHERE id =	'$service_edit_id'";
			
		if($conn->query($service_create_update) === TRUE){
			header("Location: manageServices.php");
			exit();
		} else {
			print "error updating data" . $conn->error;
		}
		
	}
	
	// Service Create Delete start..
	
	if(isset($_GET['delete_service_categoty'])){
		
		$delete_service = $_GET['delete_service_categoty'];
		
		$delete_service_sql = "DELETE FROM service_create WHERE id = $delete_service";
		
		if($conn->query($delete_service_sql) === TRUE){
			header("Location: manageServices.php");
			exit();
		} else {
			print "error deleting services" . $conn->error;
		}
		
	}
	
	// create gallery start...
	
	if(isset($_POST['create_gallery_btn'])){
		
		$create_gallery_tite = $_POST['create_gallery_name'];
		$create_gallery_category = $_POST['create_gallery_status'];
		
		if(!empty($_FILES['create_gallery_img']['name'])){
			
			$create_gallery_img = $_FILES['create_gallery_img']['name'];
			$create_gallery_imgtmp = $_FILES['create_gallery_img']['tmp_name'];
			
			$createGalleryFolder = "assets/images/" . $create_gallery_img;
			move_uploaded_file($create_gallery_imgtmp,$createGalleryFolder);
			
		} else {
			$create_gallery_img = '';
		}
		
		$create_gallerySql = "INSERT INTO gallery_create(
		
			gallery_create_title,
			gallery_create_category	,
			gallery_create_img
		
		)VALUES(?,?,?)";
		
		$create_galleryStmt = $conn->prepare($create_gallerySql);
		$create_galleryStmt->bind_param("sss",
		
			$create_gallery_tite,
			$create_gallery_category,
			$create_gallery_img
		
		);
		
		if($create_galleryStmt->execute()){
			header("Location:manageGallery.php");
			exit();
		} else {
			print "error inserting data" . $conn->error;
		}
		
		
	}
	
	// Update gallery start...
	
	if(isset($_POST['update_gallery_btn'])){
		
		$create_gallery_tite = $_POST['create_gallery_name'];
		$create_gallery_category = $_POST['create_gallery_status'];
		
		$create_gallery_id = $_POST['create_gallery_id'];
		
		$create_gallery_sql = "SELECT * FROM gallery_create WHERE id = '$create_gallery_id'";
		$create_gallery_result = mysqli_query($conn,$create_gallery_sql);
		$create_gallery_data = mysqli_fetch_assoc($create_gallery_result);
		
		if(!empty($_FILES['create_gallery_img']['name'])){
			
			$create_gallery_img = $_FILES['create_gallery_img']['name'];
			$create_gallery_imgtmp = $_FILES['create_gallery_img']['tmp_name'];
			
			$createGalleryFolder = "assets/images/" . $create_gallery_img;
			move_uploaded_file($create_gallery_imgtmp,$createGalleryFolder);
			
		} else {
			$create_gallery_img = $create_gallery_data['gallery_create_img'];
		}
		
		$updateGallerySql = "UPDATE gallery_create SET
		
			gallery_create_title = '$create_gallery_tite',
			gallery_create_category	= '$create_gallery_category',
			gallery_create_img = '$create_gallery_img'
			WHERE id = '$create_gallery_id'";
			
		if($conn->query($updateGallerySql) === TRUE){
			header("Location: manageGallery.php");
			exit();
		} else {
			print "error updating data" . $conn->error;
		}
		
	}
	
	// Delete gallery start...
	
	if(isset($_GET['gallery_delete'])){
		
		$gallery_delete = $_GET['gallery_delete'];
		
		$gallery_delete_query = "DELETE FROM gallery_create WHERE id = $gallery_delete";
		
		if($conn->query($gallery_delete_query) === TRUE){
			header("Location:manageGallery.php");
			exit();
		} else {
			print "error deleting data" . $conn->error;
		}
		
	}
	
	
	// blog comment start
	
	if(isset($_POST['comment_btn'])){
		
		$comment_name = $_POST['comment_name'];
		$comment_email = $_POST['comment_email'];
		$comment_text = $_POST['comment_text'];
		
		$blog_id = $_POST['blog_id'];
		
		$reply_id = $_POST['reply_id'];
		
		$commentSql = "INSERT INTO blog_comment(
		
			blog_id,
			reply_id,
			blog_comment_name,
			blog_comment_email,
			blog_comment_text
			
		)VALUES(?,?,?,?,?)";
		
		$commentStmt = $conn->prepare($commentSql);
		$commentStmt->bind_param("iisss",
		
			$blog_id,
			$reply_id,
			$comment_name,
			$comment_email,
			$comment_text
		
		);
		
		if($commentStmt->execute()){
			header("Location: blogContent.php?blog_id=" . $blog_id);
			exit();
		} else {
			print "error inserting data" . $conn->error;
		}
		
	}
	
	
?>