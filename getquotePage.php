<?php
	require "dynamic.php";
	
	 // contact banner start....
	
	$sqlbanner = "SELECT * FROM getquote_banner ORDER BY id DESC LIMIT 1";
	$result = mysqli_query($conn,$sqlbanner);
	$data = mysqli_fetch_assoc($result);
	
	
	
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
								<input class="page-title-input" type="text" name="home-page-title" id="page-title" value="Getquote" placeholder="Page Title" />
							</div>
							<div class="page-title-box">
								<label class="page-title-label" for="page-slug">Page Slug</label>
								<input class="page-title-input" type="text" name="home-page-slug" id="page-title" value="getquote" placeholder="Page Slug" />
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
									<input class="page-title-input" name="getquote-sub-title" type="text" id="page-sub-title" value="<?= $data['getquote_banner_sub_heading'];?>" placeholder="Sub Heading" />
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="heading">Heading</label>
									<input class="page-title-input" name="getquote-title" type="text" id="page-heading" value="<?= $data['getquote_banner_heading'];?>" placeholder="Heading" />
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="color-heading">Color Heading</label>
									<input class="page-title-input" name="getquote-color-title" type="text" id="color-title" value="<?= $data['getquote_banner_color_heading'];?>" placeholder="Color Heading" />
								</div>
								<div class="page-title-box">
									<label class="page-title-label" for="description">Banner Image</label>
									<input class="page-title-input" name="getquote-banner-img" type="file" id="banner-img" />
								</div>
								
								<div class="create-blog-btn-row">
									<button class="save-blog-btn" name="save-getquote-banner-btn">Save Changes</button>
								</div>
								
							</div>
						</form>
						<!-----------Hero Banner ends------------------------>	
							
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
