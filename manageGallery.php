<?php
	
	require "db.php";
	require "dynamic.php";
	
	
	/*
	$limit = 5;
	
	$page = isset($_GET['page']) ? $_GET['page'] : 1;
	$start_form = ($page - 1) * $limit;
	$sqlblog = "SELECT * FROM blogpage ORDER BY blog_id DESC LIMIT $start_form,$limit";
	$resultblog = mysqli_query($conn,$sqlblog);
	
	$total_query = "SELECT COUNT(blog_id) AS total FROM blogpage";
	$total_result = mysqli_query($conn,$total_query);
	$row = mysqli_fetch_assoc($total_result);
	$total_records = $row['total'];
	
	$total_pages = ceil($total_records / $limit);
	
	*/
	
	$sql = "SELECT * FROM gallery_create ORDER BY id DESC";	
	$result = mysqli_query($conn,$sql);
	
?>

<!DOCTYPE html>
<html>
<head>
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
								Manage Gallery
							</h3>
							<a href="galleryCreate.php" class="pages-create-new">Create New +</a>
						</div>
						
						
					
					
					<!-----------Data tables start---------------------->
					
						<div class="dashboard-table-row">
							
							<div class="first-table-container">
								<div class="table-container-box">
								
								<div class="pages-input-main-box">
									<label class="pages-search-text">Search:</label>
									<input class="page-search-input" type="Search" name="pages-search" />
								</div>
								
									<div class="table-responsive">	
										<table class="blog-pages-table">
											<tbody>
												<tr>
													<th>Image</th>
													<th>Category</th>
													<th>Action</th>
												</tr>
												
												<?php 
												
													while($row = mysqli_fetch_assoc($result)){
													
												?>
												
												<tr>
													<td>
														<img class="dash-blog-img" src="assets/images/<?= $row['gallery_create_img'];?>" />
													</td>
													<td><?php
														
														if($row['gallery_create_category'] == 0){
															print "Wedding Planning";
														} elseif($row['gallery_create_category'] === 1){
															print "Private Celebration";
														} else {
															print "Coporate Gathering";
														}
													
													?></td>
													
													<td>
														<a class="blog-edit-btn" 
														href="galleryEdit.php?id=<?= $row['id'];?>">Edit</a>
														
														<a class="blog-delete-btn" href="manageGallery.php?gallery_delete=<?= $row['id'];?>" onclick= "return confirm('Are you sure you want to delete this blog?');">Delete</a>
													</td>
												</tr>
												
												<?php
												
													}
													
												?>
											</tbody>
										</table>
									</div>
									
									<!-----------last row starts---------------------->
							
								
								<!---
								<div class="pages-last-row">
									<h3> Showing Pages <?= $page ?> of <?= $total_pages ?></h3>
									<div class="pages-next-box">
										
										<?php
										/*
											if($page > 1){
										?>
											<a class="pages-next-btn" href="blogPage.php?page=<?= $page-1 ?>">Previous</a>
										<?php
											}
										?>
										
										<?php
											for($i=1; $i<= $total_pages; $i++){
										?>
											<a class="prev-btn" href="blogPage.php?page=<?= $i ?>"><?= $i ?></a>
										<?php
											}
										?>
										
										<?php
											if($page < $total_pages){
										?>
											<a class="pages-next-btn" href="blogPage.php?page=<?= $page+1 ?>">Next</a>
										<?php
											}
											*/
										?>
									</div>
								</div>
								----->
							
							<!-----------last row ends---------------------->
									
								</div>
							</div>
							
							<!-----------Data tables ends---------------------->
							
							</div>
							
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
