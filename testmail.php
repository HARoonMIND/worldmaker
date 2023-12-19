<?php
	$to_email = 'safiulrehman@gmail.com';
	$subject = 'Testing PHP Mail';
	$message = 'This mail test email';
	$headers = 'From: talent.development@tbg.qa';
	mail($to_email, $subject, $message, $headers);
	die("success");
?>