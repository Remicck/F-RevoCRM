<?php
////////////////////////////////////////////////////
// PHPMailer - PHP email class
//
// Class for sending email using either
// sendmail, PHP mail(), or SMTP.  Methods are
// based upon the standard AspEmail(tm) classes.
//
// Copyright (C) 2001 - 2003  Brent R. Matzelle
//
// License: LGPL, see LICENSE
////////////////////////////////////////////////////

/**
 * PHPMailer - PHP email transport class
 * @package PHPMailer
 * @author Brent R. Matzelle
 * @copyright 2001 - 2003 Brent R. Matzelle
 */


//file modified by richie


require("class.smtp.php");
require("class.phpmailer.php");
require_once 'include/utils/CommonUtils.php';

/**
 * 呼び出し元（cron/intimateTaskStatus.php）は DB の行（fetch_array）の値をそのまま渡す。
 * @param string|null $to
 * @param string|null $from
 * @param string $subject
 * @param string $contents
 * @param string|null $mail_server
 * @param string|null $mail_server_username
 * @param mixed $mail_server_password Vtiger_Functions::fromProtectedText() の戻り値
 * @param string $filename
 * @param string|null $smtp_auth
 * @return void
 */
function sendmail($to,$from,$subject,$contents,$mail_server,$mail_server_username,$mail_server_password,$filename,$smtp_auth='')
{
  $mail = new PHPMailer();
  $mail->Subject = $subject;
	$mail->Body    = $contents;//"This is the HTML message body <b>in bold!</b>";

	$initialfrom = $from;

	$mail->IsSMTP();                                      // set mailer to use SMTP
	//$mail->Host = "smtp1.example.com;smtp2.example.com";  // specify main and backup server
	// DB の値が NULL のときは空文字として扱う（PHPMailer 内の文字列関数も NULL を空文字として扱う）
	$mail->Host = (string)$mail_server;  // specify main and backup server
	if($smtp_auth == 'true')
		$mail->SMTPAuth = true;
	else
		$mail->SMTPAuth = false;
	$mail->Username = (string)$mail_server_username ;//$smtp_username;  // SMTP username
	$mail->Password = Vtiger_Functions::fromProtectedText($mail_server_password);//$smtp_password; // SMTP password
	$mail->From = (string)$from;
	$mail->FromName = (string)$initialfrom;
	$mail->AddAddress((string)$to);                  // name is optional
	$mail->AddReplyTo((string)$from);
	$mail->WordWrap = 50;                                 // set word wrap to 50 characters
	$mail->IsHTML(true);                                  // set email format to HTML

	$mail->AltBody = "This is the body in plain text for non-HTML mail clients";
//	$mail->Sender= getReturnPath($mail->Host);
	if(!$mail->Send())
	{
	   echo "Message could not be sent. <p>";
	   echo "Mailer Error: " . $mail->ErrorInfo;
	   exit;
	}

}
?>
