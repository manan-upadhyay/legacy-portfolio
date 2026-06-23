<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;


if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];
    $phone = $_POST['phone'];
    $date = date("D M d, Y G:i");

    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "portfolio";

    function getjson()
    {
        global $name, $email, $message, $phone, $date;

        $file = "responses";
        $file_name = $file . '.json';

        if (file_exists("$file_name")) {

            $current_data = file_get_contents("$file_name");
            $array_data = json_decode($current_data, true);

            $new_data =  array(
                'Name' => $name,
                'Email' => $email,
                'Phone' => $phone,
                'Date' => $date,
                'Message' => $message,
            );

            $array_data[] = $new_data;
            return json_encode($array_data);
        } else {
            $new_data =  array(
                'Name' => $name,
                'Email' => $email,
                'Phone' => $phone,
                'Date' => $date,
                'Message' => $message,
            );
            $array_data[] = $new_data;
            return json_encode($array_data);
        }
    }

    $file = "responses";
    $file_name = $file . '.json';

    if (file_put_contents("$file_name", getjson())) {
    } else {
        echo 'There is some error';
    }

    $conn = mysqli_connect($servername, $username, $password, $dbname);

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $sql = "INSERT INTO Feedback (NAME, EMAIL, PHONE, MESSAGE, TIME)
VALUES ('$name', '$email', '$phone', '$message','$date')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>window.location.assign('success.html')</script>";
        // header("Location: success.html");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    mysqli_close($conn);

    require 'mail/Exception.php';
    require 'mail/PHPMailer.php';
    require 'mail/SMTP.php';


    $mail = new PHPMailer(true);

    try {
        //Server settings
        $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
        $mail->isSMTP();                                            //Send using SMTP
        $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
        $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
        $mail->Username   = 'mananthetester@gmail.com';                     //SMTP username
        $mail->Password   = 'testingtestis';                               //SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
        $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

        //Recipients
        $mail->setFrom('contactme@mananupadhyay.ga', 'Portfolio');
        $mail->addAddress('manantheassassin@gmail.com', 'Manan Upadhyay');     //Add a recipient

        $mail->Subject = 'Contact Me - Form submission (Portfolio)';
        $mail->Body    = "<div style='background-color:#f2f2f2; padding:10px; padding-left:50px; padding-right:50px; padding-bottom:20px;'>" . "<h2 style='text-align:center; color:#666666;'> PORTFOLIO RESPONSE </h2><hr style='border:1px solid #e6e6e6;'>" . "<span style='color:lightcoral';><strong>" . $name . "</strong></span>" . " has sent a message:" . "<br />" . "<p style='background-color:#ffffff; color:#333333; padding:15px; font-style:italic; border-radius:10px; text-align:center;'> \" " . $message . "\"</p><br /> <h4 style='color:#808080; padding-bottom:0; margin-bottom:0;'> User Info: </h4><p style='color:#808080; padding-top:0; margin-top:0;'> Name: " . $name . "<br /> Email: " . $email . "<br /> Phone: " . $phone . "<br /> Time: " . $date . "</p></div>";
        $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

        $mail->send();
        // echo 'Message has been sent';
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }

    $mail = new PHPMailer(true);

    try {
        //Server settings
        $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
        $mail->isSMTP();                                            //Send using SMTP
        $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
        $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
        $mail->Username   = 'mananthetester@gmail.com';                     //SMTP username
        $mail->Password   = 'testingtestis';                               //SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
        $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

        //Recipients
        $mail->setFrom('contactme@mananupadhyay.ga', 'Portfolio');
        $mail->addAddress($email, $name);     //Add a recipient
        // $mail->addAddress('ellen@example.com');               //Name is optional
        // $mail->addReplyTo('info@example.com', 'Information');
        // $mail->addCC('cc@example.com');
        // $mail->addBCC('bcc@example.com');

        //Attachments
        // $mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
        // $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name

        //Content
        $mail->isHTML(true);                                  //Set email format to HTML
        $mail->Subject = 'Hey There!';
        $mail->Body    = "<div style='background-color:#f2f2f2; padding:10px; padding-left:50px; padding-right:50px; padding-bottom:20px;'>" . "<h2 style='text-align:center; color:#666666;'> PORTFOLIO RESPONSE </h2><hr style='border:1px solid #e6e6e6;'>" . "<span> Hey </span><span style='color:lightcoral';><strong>" . $name . "</strong></span>,<br />" . " Thank you for checking out my portfolio. Your response has been recorded: " . "<br />" . "<p style='background-color:#ffffff; color:#333333; padding:15px; font-style:italic; border-radius:10px; text-align:center;'> \" " . $message . "\"</p><br /> <h4 style='color:#808080; padding-bottom:0; margin-bottom:0;'> - Manan Upadhyay </h4></div>";
        $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

        $mail->send();
        // echo 'Message has been sent';



    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
} else {
    echo "Please Login & Press Submit Button";
}
