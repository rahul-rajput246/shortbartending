<?php
	session_start();
	if(!isset($_SESSION['user'])){
		header("Location:adminForm.php");
		exit();	
	}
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
		
			<header>
				<div class="container-box">
					<div class="heading-box">
						<a class="dashboard-brand-logo" href="#">
							<h3 class="brand-logo">Shot <span>Bar </span> Tending </h3>
						</a>
					</div>
					
					<div class="right-profile-box">
						
						<div class="right-menu-box">
							<a class="right-profile" href="#">
								<div class="img-box">
									<img src="assets/images/profile-pic.png" />
									<span class="availability-status online"></span>
								</div>
								
									<p class="profile-name">Tannous</p>
									<i class="bi bi-chevron-down"></i>	
							</a>
							<svg class="menu-icon" xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#1f1f1f"><path d="M120-240v-80h720v80H120Zm0-200v-80h720v80H120Zm0-200v-80h720v80H120Z"/></svg>
						</div>
							
						<div class="toggle-box">
							<a href="#" class="my-profile"><i class="bi bi-arrow-repeat"></i> My Profile</a>
							<a href="logout.php" class="my-profile"><i class="bi bi-box-arrow-right"></i></i> Signout</a>
						</div>
						
					</div>
				</div>
			</header>
		
		<!--------header end--------->
		
		
	
	<!------------jquery cdn------------------------>
	
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
	
	<script>
	
		$(document).ready(function(){
		
		  //first profile toggle 
		  
		  $(".right-profile").click(function(){
			$(".toggle-box").toggle();
		  });
		  
		  // aside bar
		  $(".aside-nav-items").click(function(){
			$(".aside-nav-items").removeClass("active");
			$(this).addClass("active"); 
		  });
		  
		  $(".home").click(function(){
			$(".home").removeClass("svg-color");
			$(this).addClass("svg-color"); 
		  });
		  
		  // aside bar toggle
		  
		  $(".aside-nav-a").click(function(){
			$(".sub-menu:not("+$(this).attr('data-open')+")").slideUp();
		 	$($(this).attr('data-open')).slideToggle();
		  })
		  
		  // menu icon toggle
		  
		  $(".menu-icon").click(function(){
			$(".aside-bar").slideToggle();
		  });
		  
		  //remove cocktail
		  
		  $(".remove-cocktail-btn").click(function(){
			  $(this).parent().remove();
		  });
		  
		  // add cocktail 
		
		  $(".add-cocktail-btn").click(function(){
			  $(".cocktail-sub-box-toggle").slideDown();
		  });
		  
		});
		
		
	</script>
</body>
</html>
