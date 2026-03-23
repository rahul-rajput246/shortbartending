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
		
		<!--------header end--------->
		
		<div class="containerBox">
			
			<aside class="aside-bar">
			
				<div class="aside-profile-box">
					<a class="aside-profile" href="#">
						<div class="aside-img-box">
							<img src="assets/images/profile-pic.png" />
							<span class="availability-status"></span>
							<div class="aside-name-box">
								<p class="aside-profile-name">Tannous</p>
								<p class="sub-aside-profile-name">Admin</p>
							</div>
						</div>
						<svg class="bookmark" xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="m438-424 183-184-42-42-141 141-57-56-42 42 99 99ZM200-120v-665q0-24 18-42t42-18h440q24 0 42 18t18 42v665L480-240 200-120Z"/></svg>
					</a>
				</div>
				
				<ul class="aside-nav">
					<li class="aside-nav-items active">
						<a class="aside-nav-a" href="dashboard.php">
							<div class="aside-span">
								<span>Dashboard</span>
							</div>
							<div class="aside-span-icon-box">
								<svg class="home" xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="M160-120v-480l320-240 320 240v480H560v-280H400v280H160Z"/></svg>
							</div>
						</a>
					</li>
					
					<li class="aside-nav-sec-items">
						<a class="aside-nav-a" data-open="#blogs">
							<div class="aside-span">
								<span>Manager Blogs</span>
							</div>
							<div class="aside-span-icon-box">
								<svg class="svg-items" xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="M360-200v-80h480v80H360Zm0-240v-80h480v80H360Zm0-240v-80h480v80H360ZM200-160q-33 0-56.5-23.5T120-240q0-33 23.5-56.5T200-320q33 0 56.5 23.5T280-240q0 33-23.5 56.5T200-160Zm0-240q-33 0-56.5-23.5T120-480q0-33 23.5-56.5T200-560q33 0 56.5 23.5T280-480q0 33-23.5 56.5T200-400Zm-56.5-263.5Q120-687 120-720t23.5-56.5Q167-800 200-800t56.5 23.5Q280-753 280-720t-23.5 56.5Q233-640 200-640t-56.5-23.5Z"/></svg>
							</div>
						</a>
						<li class="sub-menu li-toggle" id="blogs">
							<a href="blogPage.php" class="li-toggle-a">
								<svg class="hover-li-toggle" xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="M647-440H160v-80h487L423-744l57-56 320 320-320 320-57-56 224-224Z"/></svg>
								<span>All Blogs</span>
							</a>
						</li>
					</li>
					
					<li id="first">
						<a class="aside-nav-a" href="#" data-open="#pages">
							<div class="aside-span">
								<span>Manager Pages</span>
							</div>
							<div class="aside-span-icon-box">
								<svg class="svg-items" xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="M360-200v-80h480v80H360Zm0-240v-80h480v80H360Zm0-240v-80h480v80H360ZM200-160q-33 0-56.5-23.5T120-240q0-33 23.5-56.5T200-320q33 0 56.5 23.5T280-240q0 33-23.5 56.5T200-160Zm0-240q-33 0-56.5-23.5T120-480q0-33 23.5-56.5T200-560q33 0 56.5 23.5T280-480q0 33-23.5 56.5T200-400Zm-56.5-263.5Q120-687 120-720t23.5-56.5Q167-800 200-800t56.5 23.5Q280-753 280-720t-23.5 56.5Q233-640 200-640t-56.5-23.5Z"/></svg>
							</div>
						</a>
						<li class="sub-menu li-toggle-sec" id="pages">
							<a href="managePages.php" class="li-toggle-a">
								<svg class="hover-li-toggle" xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="M647-440H160v-80h487L423-744l57-56 320 320-320 320-57-56 224-224Z"/></svg>
								<span>All Pages</span>
							</a>
							<a href="category.php" class="li-toggle-a">
								<svg class="hover-li-toggle" xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="M647-440H160v-80h487L423-744l57-56 320 320-320 320-57-56 224-224Z"/></svg>
								<span>Category</span>
							</a>
						</li>
					</li>
					
					<li id="second">
						<a class="aside-nav-a" href="#" data-open="#services">
							<div class="aside-span">
								<span>Manager Services</span>
							</div>
							<div class="aside-span-icon-box">
								<svg class="svg-items" xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="M160-40v-80h640v80H160Zm0-800v-80h640v80H160Zm320 400q50 0 85-35t35-85q0-50-35-85t-85-35q-50 0-85 35t-35 85q0 50 35 85t85 35ZM80-160v-640h800v640H80Zm150-80h500q-45-56-109-88t-141-32q-77 0-141 32t-109 88Z"/></svg>
							</div>
						</a>
						<li class="sub-menu li-toggle-third" id="services">
							<a href="manageServices.php" class="li-toggle-a">
								<svg class="hover-li-toggle" xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="M647-440H160v-80h487L423-744l57-56 320 320-320 320-57-56 224-224Z"/></svg>
								<span>All Services</span>
							</a>
							<a href="newService.php" class="li-toggle-a">
								<svg class="hover-li-toggle" xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="M647-440H160v-80h487L423-744l57-56 320 320-320 320-57-56 224-224Z"/></svg>
								<span>New Services</span>
							</a>
						</li>
					</li>
					
					<li id="third">
						<a class="aside-nav-a" href="#" data-open="#gallery">
							<div class="aside-span">
								<span>Manager Gallery</span>
							</div>
							<div class="aside-span-icon-box">
								<svg class="svg-items" xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="M360-400h400L622-580l-92 120-62-80-108 140Zm-40 160q-33 0-56.5-23.5T240-320v-480q0-33 23.5-56.5T320-880h480q33 0 56.5 23.5T880-800v480q0 33-23.5 56.5T800-240H320Zm0-80h480v-480H320v480ZM160-80q-33 0-56.5-23.5T80-160v-560h80v560h560v80H160Zm160-720h480v480H320v-480Z"/></svg>
							</div>
						</a>
						<li class="sub-menu li-toggle-forth" id="gallery">
							<a href="manageGallery.php" class="li-toggle-a">
								<svg class="hover-li-toggle" xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="M647-440H160v-80h487L423-744l57-56 320 320-320 320-57-56 224-224Z"/></svg>
								<span>All Gallery</span>
							</a>
							<a href="#" class="li-toggle-a">
								<svg class="hover-li-toggle" xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="M647-440H160v-80h487L423-744l57-56 320 320-320 320-57-56 224-224Z"/></svg>
								<span>Gallery Category</span>
							</a>
						</li>
					</li>
					
					<li id="forth">
						<a class="aside-nav-a" href="#" data-open="#setting">
							<div class="aside-span" href="#">
								<span>Manager Setting</span>
							</div>
							<div class="aside-span-icon-box">
								<svg class="svg-items" xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="M160-80v-560h120v-80q0-83 58.5-141.5T480-920q83 0 141.5 58.5T680-720v80h120v560H160Zm376.5-223.5Q560-327 560-360t-23.5-56.5Q513-440 480-440t-56.5 23.5Q400-393 400-360t23.5 56.5Q447-280 480-280t56.5-23.5ZM360-640h240v-80q0-50-35-85t-85-35q-50 0-85 35t-35 85v80Z"/></svg>
							</div>
						</a>
						<li class="sub-menu li-toggle-fifth" id="setting">
							<a href="#" class="li-toggle-a">
								<svg class="hover-li-toggle" xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="M647-440H160v-80h487L423-744l57-56 320 320-320 320-57-56 224-224Z"/></svg>
								<span>Settings</span>
							</a>
							<a href="#" class="li-toggle-a">
								<svg class="hover-li-toggle" xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="M647-440H160v-80h487L423-744l57-56 320 320-320 320-57-56 224-224Z"/></svg>
								<span>Trusted Logos</span>
							</a>
						</li>
					</li>
					
					<li class="aside-nav-items">
						<a class="aside-nav-a" href="#">
							<div class="aside-span">
								<span>My Profile</span>
							</div>
							<div class="aside-span-icon-box">
								<svg class="home" xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="M560-120v-123l263-262 123 122-263 263H560Zm-400-40v-112q0-34 17.5-62.5T224-378q62-31 126-46.5T480-440q37 0 73 4.5t72 14.5L480-276v116H160Zm663-184 37-39-37-37-38 38 38 38ZM367-527q-47-47-47-113t47-113q47-47 113-47t113 47q47 47 47 113t-47 113q-47 47-113 47t-113-47Z"/></svg>
							</div>
						</a>
					</li>
					
					<li class="aside-nav-items">
						<a class="aside-nav-a" href="logout.php">
							<div class="aside-span">
								<span>Sign Out</span>
							</div>
							<div class="aside-span-icon-box">
								<svg class="home" xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="M120-120v-720h360v80H200v560h280v80H120Zm520-160-55-58 102-102H360v-80h327L585-622l55-58 200 200-200 200Z"/></svg>
							</div>
						</a>
					</li>
				</ul>
			</aside>
	
	</script>
	
	
</body>
</html>
