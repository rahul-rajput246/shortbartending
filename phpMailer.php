<?php
//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'src/Exception.php';
require 'src/PHPMailer.php';
require 'src/SMTP.php';

	$successfulMsg = "";
	$error = "";
	
	if(isset($_POST['contact_form_btn'])){
		
		$name = $_POST['contact_name'];
		$email = $_POST['contact_email'];
		$phone = $_POST['contact_phone'];
		$subject = $_POST['contact_subject'];
		$msg = $_POST['contact_message'];
		
		$contactSql = "INSERT INTO contact_form(
		
			contact_form_name,
			contact_form_email,
			contact_form_phone,
			contact_form_subject,
			contact_form_msg
		
		)VALUES(?,?,?,?,?)";
		
		$contactStmt = $conn->prepare($contactSql);
		$contactStmt->bind_param("sssss",
		
			$name,
			$email, 
			$phone,
			$subject, 
			$msg
		
		);
		
	if($contactStmt->execute()){
			
//Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
    //Server settings
  //  $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = 'rahulrajput20112005@gmail.com';                     //SMTP username
    $mail->Password   = 'buih sxwc cvfc iliv';                               //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;            //Enable implicit TLS encryption
    $mail->Port       = 587;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    //Recipients
    $mail->setFrom($email, $name);
    $mail->addAddress('rahulrajput20112005@gmail.com', 'Rahul Rajput');     //Add a recipient
    $mail->addReplyTo($email, $name);

    //Attachments
    //$mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
   // $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = $subject;
    $mail->Body = "
	<b>Name:</b> $name <br>
	<b>Email:</b> $email <br>
	<b>Phone:</b> $phone <br>
	<b>Subject:</b> $subject <br>
	<b>Message:</b> $msg";
    $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

    $mail->send();
	
	$successfulMsg = "Thank You For Submitting Form..";
	
} catch (Exception $e) {
    $error = "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
	}
}
	}