<?php
	
	require "db.php";
	require "dynamic.php";
	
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
	
	//$sqlblog = "SELECT * FROM blogpage ORDER BY blog_id DESC";	
	//$resultblog = mysqli_query($conn,$sqlblog);
	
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
								Manage Pages
							</h3>
							<a href="CreateNewBlog.php" class="pages-create-new">Create New +</a>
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
													<th>Title</th>
													<th>Category</th>
													<th>Status</th>
													<th>Action</th>
												</tr>
												
												<?php 
												
													while($row = mysqli_fetch_assoc($resultblog)){
													
												?>
												
												<tr>
													<td>
														<img class="dash-blog-img" src="assets/images/<?= $row['blogPage_img'];?>" />
													</td>
													<td><?= $row['blogPage_title'];?></td>
													<td><?php
														
														if($row['blogPage_category'] == 0){
															print "Blog";
														} else {
															print "Top News";
														}
													
													?></td>
													
													<td><?php 
													
													
														if($row['blogPage_status'] == 0){
															print "Published";
														} else {
															print "Draft";
														}
													
													?></td>
													
													<td>
														<a class="blog-edit-btn" 
														href="Blogedit.php?blog_id=<?= $row['blog_id'];?>">Edit</a>
														
														<a class="blog-delete-btn" href="blogPage.php?blog_delete=<?= $row['blog_id'];?>" onclick= "return confirm('Are you sure you want to delete this blog?');">Delete</a>
													</td>
												</tr>
												
												<?php
												
													}
													
												?>
											</tbody>
										</table>
									</div>
									
									<!-----------last row starts---------------------->
							
								<div class="pages-last-row">
									<h3> Showing Pages <?= $page ?> of <?= $total_pages ?></h3>
									<div class="pages-next-box">
										
										<?php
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
										?>
									</div>
								</div>
							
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
