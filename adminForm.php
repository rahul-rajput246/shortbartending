<?php
	session_start();
	require "db.php";
	
	$sql = "INSERT into user(email,password)
	VALUES('rahul@gmail.com','rahul@2005')";
	
	/*if($conn->query($sql) === TRUE){
		print "data inserted successfully";
	} else {
		print "error inserting data". $connect_error;
	}*/
	
	$error = "";
	
	if(isset($_POST['form-btn'])){
		
		$email = $_POST['email'];
		$password = $_POST['password'];
		
		$sql = "SELECT * FROM user WHERE email='$email' AND password='$password'";
		$result = $conn->query($sql);
		
		
		
		if($result->num_rows === 1){

			$_SESSION['user'] = $email;
			
			header("Location: dashboard.php");
			exit();

		} else {
			$error = "These credentials do not match our records";
		}
		
	}
	
	
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin form</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
	<style>
		*{
			padding:0;
			margin:0;
			box-sizing:border-box;
		}
		section {
			height: 100vh;
			background-image: url(assets/images/hero-banner.jpg);
			background-size: cover;
			background-position: center;
			display: flex;
			align-items: center;
			justify-content: center;
			box-shadow: inset 0px 0px 0px 2000px #00000005;
		}
		.form {
			height: auto;
			width: 600px;
			background-color: #00000096;
			border-top: solid #b56c00;
			border-radius: 30px;
			padding: 40px;
			margin: 0 auto;
			box-shadow: 0px 0px 20px -10px #dca342;
		}
		.icon-row {
			display: flex;
			justify-content: center;
		}
		.icon-img {
			width: 100px;
		}
		label.login-form-heading {
			display: block;
			padding: 10px 0px;
			font-size: 18px;
			color: #ffffff;
			font-weight: 500;
			letter-spacing: 1px;
		}
		.input-email {
			width: 100%;
			border-radius: 10px;
			background: #00000000;
			border: 1px solid #ffffff;
			padding: 10px;
			margin-bottom: 25px;
			outline: none;
			color: #fff;
		}
		.form-btn {
			width: 100%;
			background: #e18e16;
			border-radius: 8px;
			font-family: "ubuntu-bold", sans-serif;
			font-size: 15px;
			font-weight: 800;
			padding: 10px;
			color: #fff;
			outline: none;
			border: 0px;
		}
		.forget-text {
			text-align: center;
			width: 100%;
			display: block;
			margin: 25px 18px;
			color: #dba342;
			line-height: 1;
			font-family: "ubuntu-bold", sans-serif;
			font-weight: 600;
			font-size: 14px;
		}
		.input-email:focus {
			border: 1px solid #e18e16;
		}
		.invalid-msg {
			color: red;
			font-weight: 600;
		}
	</style>
</head>
<body>
	<main>
		<section>
			<div class="container">
				<div class="row">
					<div class="col-12 col-sm-12 col-md-12 col-lg-12">
						
							<div class="form">
								<div class="icon-row">
									<img class="icon-img" src="assets/images/logo.webp" />
								</div>
								
								<form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
								
									<div class="form-items">
										<label class="login-form-heading" for="email">Email Address</label>
										<input class="input-email" type="email" name="email" id="email" autocomplete="off" required>
										<span class="invalid-msg">
											<?php echo $error; 	?>
										</span>
									</div>
									
									<div class="form-items">
										<label class="login-form-heading" for="password">Password</label>
										<input class="input-email" type="password" name="password" id="password" autocomplete="off" required>
										
									</div>
									
									<button id="form-btn" name="form-btn" class="form-btn" type="submit">SIGN IN</button>
									
									<a class="forget-text" href="passwordReset.php">Forget Your Password?</a>

								</form>
								
							</div>  
						
					</div>
				</div>
			</div>
		</section>
	</main>
</body>
</html>
