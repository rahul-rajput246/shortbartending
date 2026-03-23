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
								Manage pages
							</h3>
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
										<table class="manage-pages-table">
											<tbody>
												<tr>
													<th>#Id</th>
													<th>Name</th>
													<th>Slug</th>
													<th>Meta Title</th>
													<th>Created At</th>
													<th>Action</th>
												</tr>
												<tr>
													<td>1</td>
													<td>Home</td>
													<td>home</td>
													<td>Home</td>
													<td>2026-02-17 13:49:17</td>
													<td>
														<a class="manage-content-btn" href="homePage.php">Manage Content</a>
													</td>
												</tr>
												<tr>
													<td>2</td>
													<td>Services</td>
													<td>services</td>
													<td>Services</td>
													<td>2026-02-17 13:49:17</td>
													<td>
														<a class="manage-content-btn" href="servicePage.php">Manage Content</a>
													</td>
												</tr>
												<tr>
													<td>3</td>
													<td>Gallery</td>
													<td>gallery</td>
													<td>Gallery</td>
													<td>2026-02-17 13:49:17</td>
													<td>
														<a class="manage-content-btn" href="galleryPage.php">Manage Content</a>
													</td>
												</tr>
												<tr>
													<td>4</td>
													<td>Contact</td>
													<td>contact</td>
													<td>Contact</td>
													<td>2026-02-17 13:49:17</td>
													<td>
														<a class="manage-content-btn" href="contactPage.php">Manage Content</a>
													</td>
												</tr>
												<tr>
													<td>5</td>
													<td>Get Quote</td>
													<td>get-quote</td>
													<td>Get Quote Meta Title</td>
													<td>2026-02-17 13:49:17</td>
													<td>
														<a class="manage-content-btn" href="#">Manage Content</a>
													</td>
												</tr>
											</tbody>
										</table>
									</div>
									
									<!-----------last row starts---------------------->
							
								<div class="pages-last-row">
									<h3> Showing 1 to 5 of 5 entries</h3>
									<div class="pages-next-box">
										<h4 class="pages-previous-text">Previous</h4>
										<button class="prev-btn">1</button>
										<a class="pages-next-btn" href="#">Next</a>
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
