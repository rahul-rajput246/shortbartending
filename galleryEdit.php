<?php

	require "db.php";
	require "dynamic.php";
	
	$sql = "SELECT * FROM gallery_create ORDER BY id DESC LIMIT 1";
	$result = mysqli_query($conn,$sql);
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
								 Update Gallery 
							</h3>
						</div>
						
							
						<!-----------create new Category start------------------------>	
							
							<div class="new-Category-box">
								<form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" enctype="multipart/form-data">
									<label class="new-cato-text" for="title">Title</label>
									<input class="nci" type="text" value="<?= $data['gallery_create_title'];?>" name="create_gallery_name" required>
									<label class="new-cato-status-text">Status</label>
									<select class="gallery-cato-status" name="create_gallery_status" id="list">
										<option value="0">Wedding Planning</option>
										<option value="1">Private Celebration</option>
										<option value="2">Corporate Gathering</option>
									</select>
									<label class="create-blog-title" for="blog">Featured Image</label>
									<input class="form-control" name="create_gallery_img" type="file" id="formFile">
									
									<input type="hidden" name="create_gallery_id" value="<?= $data['id']; ?>">
									
									<button type="submit" name="update_gallery_btn" class="gallery-create-new"> Update </button>
								</form>
							</div>
						
						<!-----------create new Category ends------------------------>	
						
							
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
