<?php

	require "db.php";
	require "dynamic.php";
	
	$sql = "SELECT * FROM service_create ORDER BY id DESC LIMIT 1";
	$result = mysqli_query($conn,$sql);
	$dataedit = mysqli_fetch_assoc($result);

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
								 Edit Service
							</h3>
						</div>
						
							
						<!-----------create new Category start------------------------>	
						
							<div class="create-blog-container">
								<div class="create-blog-sub-container">
									<div class="create-blog-heading-row">
										<h3>Edit Main Service Info</h3>
									</div>
									
									<form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" enctype="multipart/form-data">
									<div class="create-blog-content-container">
										<div class="first-input-box">
											<label class="create-blog-title" for="blog">Service Title</label>
											<input type="text" value="<?= $dataedit['service_create_title']; ?>" name="service_create_title" id="title" class="form-control" placeholder="Service Title">
										</div>
										
										<div class="second-input-box">
											<label class="create-blog-title" for="status">Service Status</label>
											<select name="service_create_status" class="form-select" >
												<option value="0">Active</option>
												<option value="1">InActive</option>
											</select>
										</div>
										
									</div>
									
										
									<div class="create-blog-content-container">	
										<div class="second-input-box">
											<label class="create-blog-title" for="blog">Service Image</label>
											<input class="form-control" type="file" id="formFile" name="service_create_img">
										</div>
									</div>
									
									<div class="toolbox">
									
									<h3 class="toolbar-heading">Content</h3>
										<div class="toolbox-row">
										
											<div class="toolbox-arrow-box">
												<div class="arrow-box">
													<button class="right-arrow-btn">
														<svg class="toolbar-left-arrow-svg" viewBox="0 0 20 20">
															<path d="m5.042 9.367 2.189 1.837a.75.75 0 0 1-.965 1.149l-3.788-3.18a.747.747 0 0 1-.21-.284.75.75 0 0 1 .17-.945L6.23 4.762a.75.75 0 1 1 .964 1.15L4.863 7.866h8.917A.75.75 0 0 1 14 7.9a4 4 0 1 1-1.477 7.718l.344-1.489a2.5 2.5 0 1 0 1.094-4.73l.008-.032H5.042z"></path>
														</svg>
													</button>
												</div>
												
												<div class="arrow-box">
													<button class="right-arrow-btn">
														<svg class="toolbar-left-arrow-svg" viewBox="0 0 20 20">
															<path d="m14.958 9.367-2.189 1.837a.75.75 0 0 0 .965 1.149l3.788-3.18a.747.747 0 0 0 .21-.284.75.75 0 0 0-.17-.945L13.77 4.762a.75.75 0 1 0-.964 1.15l2.331 1.955H6.22A.75.75 0 0 0 6 7.9a4 4 0 1 0 1.477 7.718l-.344-1.489A2.5 2.5 0 1 1 6.039 9.4l-.008-.032h8.927z"></path>
														</svg>
													</button>
												</div>
											</div>
											
											<div class="toolbar-p-box">
												<div class="sub-toolbar-p-box">
													<h4>Paragraph</h4>
													<svg class="toolbar-down-arrow" viewBox="0 0 10 10">
														<path d="M.941 4.523a.75.75 0 1 1 1.06-1.06l3.006 3.005 3.005-3.005a.75.75 0 1 1 1.06 1.06l-3.549 3.55a.75.75 0 0 1-1.168-.136L.941 4.523z"></path>
													</svg>
													
													<div class="para-toggle-box">				
														<div class="sub-para-toggle-box">
															<a href="#" class="para-toggle-p">Paragraph</a>
														</div>
														<div class="sub-para-toggle-box">
															<a href="#" class="para-toggle-h1">Heading 1</a>
														</div>
														<div class="sub-para-toggle-box">
															<a href="#" class="para-toggle-h2">Heading 2</a>
														</div>
														<div class="sub-para-toggle-box">
															<a href="#" class="para-toggle-h3">Heading 3</a>
														</div>
													</div>
												</div>
											</div>
											
											<div class="bold-italic-box">
												<div class="sub-bold-italic-box">
													<button class="bold-btn">
														<svg class="bold-icon" viewBox="0 0 20 20">
															<path d="M10.187 17H5.773c-.637 0-1.092-.138-1.364-.415-.273-.277-.409-.718-.409-1.323V4.738c0-.617.14-1.062.419-1.332.279-.27.73-.406 1.354-.406h4.68c.69 0 1.288.041 1.793.124.506.083.96.242 1.36.478.341.197.644.447.906.75a3.262 3.262 0 0 1 .808 2.162c0 1.401-.722 2.426-2.167 3.075C15.05 10.175 16 11.315 16 13.01a3.756 3.756 0 0 1-2.296 3.504 6.1 6.1 0 0 1-1.517.377c-.571.073-1.238.11-2 .11zm-.217-6.217H7v4.087h3.069c1.977 0 2.965-.69 2.965-2.072 0-.707-.256-1.22-.768-1.537-.512-.319-1.277-.478-2.296-.478zM7 5.13v3.619h2.606c.729 0 1.292-.067 1.69-.2a1.6 1.6 0 0 0 .91-.765c.165-.267.247-.566.247-.897 0-.707-.26-1.176-.778-1.409-.519-.232-1.31-.348-2.375-.348H7z"></path>
														</svg>
													</button>
													
													<button class="bold-btn">
														<svg class="bold-icon" viewBox="0 0 20 20">
															<path d="m9.586 14.633.021.004c-.036.335.095.655.393.962.082.083.173.15.274.201h1.474a.6.6 0 1 1 0 1.2H5.304a.6.6 0 0 1 0-1.2h1.15c.474-.07.809-.182 1.005-.334.157-.122.291-.32.404-.597l2.416-9.55a1.053 1.053 0 0 0-.281-.823 1.12 1.12 0 0 0-.442-.296H8.15a.6.6 0 0 1 0-1.2h6.443a.6.6 0 1 1 0 1.2h-1.195c-.376.056-.65.155-.823.296-.215.175-.423.439-.623.79l-2.366 9.347z"></path>
														</svg>
													</button>
												</div>
											</div>
											
											<div class="toolbar-urls-box">
												<div class="sub-toolbar-urls-box">
													<button class="link-btn">
														<svg class="link-btn-icon" viewBox="0 0 20 20">
														<path d="m11.077 15 .991-1.416a.75.75 0 1 1 1.229.86l-1.148 1.64a.748.748 0 0 1-.217.206 5.251 5.251 0 0 1-8.503-5.955.741.741 0 0 1 .12-.274l1.147-1.639a.75.75 0 1 1 1.228.86L4.933 10.7l.006.003a3.75 3.75 0 0 0 6.132 4.294l.006.004zm5.494-5.335a.748.748 0 0 1-.12.274l-1.147 1.639a.75.75 0 1 1-1.228-.86l.86-1.23a3.75 3.75 0 0 0-6.144-4.301l-.86 1.229a.75.75 0 0 1-1.229-.86l1.148-1.64a.748.748 0 0 1 .217-.206 5.251 5.251 0 0 1 8.503 5.955zm-4.563-2.532a.75.75 0 0 1 .184 1.045l-3.155 4.505a.75.75 0 1 1-1.229-.86l3.155-4.506a.75.75 0 0 1 1.045-.184z"></path>
														</svg>
													</button>
													
													<button class="link-btn">
														<svg class="link-btn-icon" viewBox="0 0 20 20">
														<path d="M6.91 10.54c.26-.23.64-.21.88.03l3.36 3.14 2.23-2.06a.64.64 0 0 1 .87 0l2.52 2.97V4.5H3.2v10.12l3.71-4.08zm10.27-7.51c.6 0 1.09.47 1.09 1.05v11.84c0 .59-.49 1.06-1.09 1.06H2.79c-.6 0-1.09-.47-1.09-1.06V4.08c0-.58.49-1.05 1.1-1.05h14.38zm-5.22 5.56a1.96 1.96 0 1 1 3.4-1.96 1.96 1.96 0 0 1-3.4 1.96z"></path>
														</svg>
													</button>
													
													<button class="link-btn">
														<svg class="link-btn-icon" viewBox="0 0 20 20">
														<path d="M3 6v3h4V6H3zm0 4v3h4v-3H3zm0 4v3h4v-3H3zm5 3h4v-3H8v3zm5 0h4v-3h-4v3zm4-4v-3h-4v3h4zm0-4V6h-4v3h4zm1.5 8a1.5 1.5 0 0 1-1.5 1.5H3A1.5 1.5 0 0 1 1.5 17V4c.222-.863 1.068-1.5 2-1.5h13c.932 0 1.778.637 2 1.5v13zM12 13v-3H8v3h4zm0-4V6H8v3h4z"></path>
														</svg>
														<svg class="link-btn-arrow-icon-video" viewBox="0 0 10 10">
														<path d="M.941 4.523a.75.75 0 1 1 1.06-1.06l3.006 3.005 3.005-3.005a.75.75 0 1 1 1.06 1.06l-3.549 3.55a.75.75 0 0 1-1.168-.136L.941 4.523z"></path>
														</svg>
													</button>
													
													<button class="link-btn">
														<svg class="link-btn-icon" viewBox="0 0 20 20">
														<path d="M3 10.423a6.5 6.5 0 0 1 6.056-6.408l.038.67C6.448 5.423 5.354 7.663 5.22 10H9c.552 0 .5.432.5.986v4.511c0 .554-.448.503-1 .503h-5c-.552 0-.5-.449-.5-1.003v-4.574zm8 0a6.5 6.5 0 0 1 6.056-6.408l.038.67c-2.646.739-3.74 2.979-3.873 5.315H17c.552 0 .5.432.5.986v4.511c0 .554-.448.503-1 .503h-5c-.552 0-.5-.449-.5-1.003v-4.574z"></path>
														</svg>
													</button>
													
													<button class="link-btn">
														<svg class="link-btn-icon" viewBox="0 0 20 20">
														<path d="M18.68 3.03c.6 0 .59-.03.59.55v12.84c0 .59.01.56-.59.56H1.29c-.6 0-.59.03-.59-.56V3.58c0-.58-.01-.55.6-.55h17.38zM15.77 15V5H4.2v10h11.57zM2 4v1h1V4H2zm0 2v1h1V6H2zm0 2v1h1V8H2zm0 2v1h1v-1H2zm0 2v1h1v-1H2zm0 2v1h1v-1H2zM17 4v1h1V4h-1zm0 2v1h1V6h-1zm0 2v1h1V8h-1zm0 2v1h1v-1h-1zm0 2v1h1v-1h-1zm0 2v1h1v-1h-1zM7.5 7.177a.4.4 0 0 1 .593-.351l5.133 2.824a.4.4 0 0 1 0 .7l-5.133 2.824a.4.4 0 0 1-.593-.35V7.176v.001z"></path>
														</svg>
														<svg class="link-btn-arrow-icon-video" viewBox="0 0 10 10">
														<path d="M.941 4.523a.75.75 0 1 1 1.06-1.06l3.006 3.005 3.005-3.005a.75.75 0 1 1 1.06 1.06l-3.549 3.55a.75.75 0 0 1-1.168-.136L.941 4.523z"></path>
														</svg>
													</button>
													
												</div>
											</div>
											
											
										<div class="toolbar-dots-box">
											<div class="sub-toolbar-dots-box">
												<button class="dots-btn">
													<svg class="dots-icon" viewBox="0 0 20 20">
														<path d="M7 5.75c0 .414.336.75.75.75h9.5a.75.75 0 1 0 0-1.5h-9.5a.75.75 0 0 0-.75.75zm-6 0C1 4.784 1.777 4 2.75 4c.966 0 1.75.777 1.75 1.75 0 .966-.777 1.75-1.75 1.75C1.784 7.5 1 6.723 1 5.75zm6 9c0 .414.336.75.75.75h9.5a.75.75 0 1 0 0-1.5h-9.5a.75.75 0 0 0-.75.75zm-6 0c0-.966.777-1.75 1.75-1.75.966 0 1.75.777 1.75 1.75 0 .966-.777 1.75-1.75 1.75-.966 0-1.75-.777-1.75-1.75z"></path>
													</svg>
												</button>
												<button class="dots-btn">
													<svg class="dots-icon" viewBox="0 0 20 20">
														<path d="M7 5.75c0 .414.336.75.75.75h9.5a.75.75 0 1 0 0-1.5h-9.5a.75.75 0 0 0-.75.75zM3.5 3v5H2V3.7H1v-1h2.5V3zM.343 17.857l2.59-3.257H2.92a.6.6 0 1 0-1.04 0H.302a2 2 0 1 1 3.995 0h-.001c-.048.405-.16.734-.333.988-.175.254-.59.692-1.244 1.312H4.3v1h-4l.043-.043zM7 14.75a.75.75 0 0 1 .75-.75h9.5a.75.75 0 1 1 0 1.5h-9.5a.75.75 0 0 1-.75-.75z"></path>
													</svg>
												</button>
												<button class="dots-btn">
													<svg class="dots-icon" viewBox="0 0 20 20">
														<path d="M2 3.75c0 .414.336.75.75.75h14.5a.75.75 0 1 0 0-1.5H2.75a.75.75 0 0 0-.75.75zm5 6c0 .414.336.75.75.75h9.5a.75.75 0 1 0 0-1.5h-9.5a.75.75 0 0 0-.75.75zM2.75 16.5h14.5a.75.75 0 1 0 0-1.5H2.75a.75.75 0 1 0 0 1.5zm1.618-9.55L.98 9.358a.4.4 0 0 0 .013.661l3.39 2.207A.4.4 0 0 0 5 11.892V7.275a.4.4 0 0 0-.632-.326z"></path>
													</svg>
												</button>
												<button class="dots-btn">
													<svg class="dots-icon" viewBox="0 0 20 20">
														<path d="M2 3.75c0 .414.336.75.75.75h14.5a.75.75 0 1 0 0-1.5H2.75a.75.75 0 0 0-.75.75zm5 6c0 .414.336.75.75.75h9.5a.75.75 0 1 0 0-1.5h-9.5a.75.75 0 0 0-.75.75zM2.75 16.5h14.5a.75.75 0 1 0 0-1.5H2.75a.75.75 0 1 0 0 1.5zM1.632 6.95 5.02 9.358a.4.4 0 0 1-.013.661l-3.39 2.207A.4.4 0 0 1 1 11.892V7.275a.4.4 0 0 1 .632-.326z"></path>
													</svg>
												</button>
											</div>
										</div>
									</div>
									
										<div class="content-text-box">
											<textarea id="editor" type="text" class="content-text" row="10" name="service_create_content_text"><?= $dataedit['service_create_content'];?></textarea>
										</div>	
									
									
									
									<!------
									<div class="create-blog-content-container">	
										<div class="first-input-box">
											<label class="create-blog-title" for="blog">Meta Title</label>
											<input class="form-control" type="text" id="formFile" placeholder="Meta Title">
										</div>
										
										<div class="second-input-box">
											<label class="create-blog-title" for="blog">Meta Description</label>
											<input class="form-control" type="text" id="formFile" placeholder="Meta Description">
										</div>
									</div>
									--->
									
								</div>
								
								<input type="hidden" name="service_edit_id" value="<?= $dataedit['id']; ?>">
								
								<div class="create-blog-btn-row">
									<button class="save-blog-btn" type="submit" name="service_create_edit_btn">Update Blog</button>
								</div>
							</form>
							</div>
						
						<!-----------create new Services end-------------------->	
						
						<!--------------Main Service info start-----------
						
							<div class="single-Page-banner-container">
								<div class="sub-single-page-container">
									<div class="single-page-heading-box">
										<h4 class="single-page-heading">Single Page Banner</h4>
									</div>
										<div class="create-blog-content-container">
											<div class="first-input-box">
												<label class="create-blog-title" for="blog">Banner Image</label>
												<input class="form-control" type="file" id="formFile">
											</div>
											
											<div class="first-input-box">
												<label class="create-blog-title" for="blog">Banner Title</label>
												<input type="text" name="title" id="title" class="form-control" placeholder="Banner Title">
											</div>
											
										</div>
										<div class="create-blog-content-container">
											<div class="first-input-box">
												<label class="create-blog-title" for="blog">Colored Title</label>
												<input type="text" name="title" id="title" class="form-control" placeholder="Colored Title">
											</div>
											
											<div class="first-input-box">
												<label class="create-blog-title" for="blog">Banner Description</label>
												<input type="text" name="title" id="title" class="form-control" placeholder="Banner Description">
											</div>
											
										</div>
										<div class="create-blog-content-container">
											<div class="first-input-box">
												<label class="create-blog-title" for="blog">Button 1 Text</label>
												<input type="text" name="title" id="title" class="form-control" placeholder="Button 1 Text">
											</div>
											
											<div class="first-input-box">
												<label class="create-blog-title" for="blog">Button 1 URL</label>
												<input type="text" name="title" id="title" class="form-control" placeholder="Button 1 URL">
											</div>
											
										</div>
										<div class="create-blog-content-container">
											<div class="first-input-box">
												<label class="create-blog-title" for="blog">Button 2 Text</label>
												<input type="text" name="title" id="title" class="form-control" placeholder="Button 2 Text">
											</div>
											
											<div class="first-input-box">
												<label class="create-blog-title" for="blog">Button 2 URL</label>
												<input type="text" name="title" id="title" class="form-control" placeholder="Button 2 URL">
											</div>
											
										</div>
										
								</div>
							</div>
							
							------>
						
						<!--------------Main Service info end----------------->
						
						<!--------------Addons Start---------
						
							<div class="addons-container">
								<div class="addon-page-heading-box">
									<h4 class="single-page-heading">Addons</h4>
								</div>
								<div class="addons-sub-container">
									<div class="addon-input-title-box">
										<label class="input-addon-title" for="addon-title">Addon Title</label>
										<input type="text" class="addon-input" name="addon-input" placeholder="Addon Title"/>
									</div>
									<div class="addon-input-title-box">
										<label class="input-addon-title" for="addon-title">Addon Description</label>
										<input type="text" class="addon-input" name="addon-input" placeholder="Addon Description"/>
									</div>
									<div class="addon-input-title-box">
										<label class="create-blog-title" for="blog">Addon Image</label>
										<input class="form-control" type="file" id="formFile">
									</div>
									<div class="addon-input-title-box">
										<label class="input-addon-title" for="addon-title">Addon Price</label>
										<input type="number" class="addon-input" name="addon-input" placeholder="Addon Title"/>
									</div>
									
									<div class="create-blog-btn-row">
										<button class="save-blog-btn">Save Blog</button>
									</div>
									
								</div>
							</div>
							
							-------->
						
						<!--------------Addons end----------------->
						
							
						</div>
					
					
					
					<!-----------footer start------------------------>
					
						<?php include "footer.php";?>
					
					<!-----------footer start------------------------>
						
					</div>
				
			<!-------main right box ends----------------->
			
		</div>
		
	</main>
<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
<script>
    CKEDITOR.replace('editor');
</script>	
</body>
</html>
