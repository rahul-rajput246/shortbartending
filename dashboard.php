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
								Dashboard
							</h3>
							<h3 class="overview-icon">
								Overview
								<svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="M508.5-291.5Q520-303 520-320t-11.5-28.5Q497-360 480-360t-28.5 11.5Q440-337 440-320t11.5 28.5Q463-280 480-280t28.5-11.5ZM440-440h80v-240h-80v240Zm40 360q-83 0-156-31.5T197-197q-54-54-85.5-127T80-480q0-83 31.5-156T197-763q54-54 127-85.5T480-880q83 0 156 31.5T763-763q54 54 85.5 127T880-480q0 83-31.5 156T763-197q-54 54-127 85.5T480-80Zm0-80q134 0 227-93t93-227q0-134-93-227t-227-93q-134 0-227 93t-93 227q0 134 93 227t227 93Zm0-320Z"/></svg>
							</h3>
						</div>
						
						
					<!----------six cards start----------->
					
						<div class="main-cards-row">
							
							<div class="main-cards">
								<div class="first-card-box">
									<h3>3</h3>
									<p>Total Services</p>
									<a href="#" class="card-btn">Manage Services</a>
								</div>
							</div>
							
							<div class="main-cards">
								<div class="first-card-box">
									<h3>2</h3>
									<p>Total Blogs</p>
									<a href="#" class="card-btn">Manage Blogs</a>
								</div>
							</div>
							
							<div class="main-cards">
								<div class="first-card-box">
									<h3>2</h3>
									<p>Blog Categories</p>
									<a href="#" class="card-btn">Manage Categories</a>
								</div>
							</div>
							
							<div class="main-cards">
								<div class="first-card-box">
									<h3>8</h3>
									<p>Total Gallery Images</p>
									<a href="#" class="card-btn">Manage Gallery</a>
								</div>
							</div>
							
							<div class="main-cards">
								<div class="first-card-box">
									<h3>3</h3>
									<p>Gallery Categories</p>
									<a href="#" class="card-btn">Manage Categories</a>
								</div>
							</div>
							
							<div class="main-cards">
								<div class="first-card-box">
									<h3>5</h3>
									<p>Trusted Logos</p>
									<a href="#" class="card-btn">Manage Trusted Section</a>
								</div>
							</div>	
							
						</div>
					
					<!----------six cards end----------->
					
					<!-----------Data tables start---------------------->
					
						<div class="dashboard-table-row">
							
							<div class="first-table-container">
								<div class="table-container-box">
								<h3>Recent Blogs</h3>
									<div class="table-responsive">	
										<table class="recent-blogs">
											<tbody>
												<tr>
													<th>Tital</th>
													<th>Date</th>
												</tr>
												<tr>
													<td>Top Social Media Marketing Agency in Mohali</td>
													<td>19 Feb 2026</td>
												</tr>
												<tr>
													<td>Test Blog</td>
													<td>19 Feb 2026</td>
												</tr>
											</tbody>
										</table>
									</div>
								</div>
							</div>
							
							<div class="first-table-container">
								<div class="table-container-box">
								<h3>Recent Services</h3>
									<div class="table-responsive">	
										<table class="recent-blogs">
												<tbody>
													<tr>
														<th>Tital</th>
														<th>Date</th>
													</tr>
													<tr>
														<td>Corporate Gatherings</td>
														<td>19 Feb 2026</td>
													</tr>
													<tr>
														<td>Private Celebrations</td>
														<td>19 Feb 2026</td>
													</tr>
													<tr>
														<td>Wedding Planning</td>
														<td>19 Feb 2026</td>
													</tr>
												</tbody>
											</table>
										</div>
									</div>	
								</div>
							</div>
							
						</div>
					
					<!-----------Data tables ends---------------------->
					
					<!-----------footer start------------------------>
					
						<?php include "footer.php";?>
					
					<!-----------footer start------------------------>
						
					</div>
				
			<!-------main right box ends----------------->
			
		</div>
		
	</main>
	
	
	
</body>
</html>
