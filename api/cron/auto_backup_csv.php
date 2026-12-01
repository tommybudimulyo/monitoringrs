<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
// use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

function send_to_email($target_email, $list_attachment, $msg)
{
    //Create an instance; passing `true` enables exceptions
    $mail = new PHPMailer(true);
    try {
        //Server settings
        // $mail->SMTPDebug = SMTP::DEBUG_SERVER;  //Enable verbose debug output
        $mail->isSMTP();                        //Send using SMTP
        $mail->Host = 'mamedical.id';       //Set the SMTP server to send through
        $mail->SMTPAuth = true;                 //Enable SMTP authentication
        $mail->Username = 'bot_no_reply@mamedical.id';   //SMTP username
        $mail->Password = 'TSYTlYu8qsfoDeW';             //SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;    //Enable implicit TLS encryption
        $mail->Port = 465;                                  //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

        //Recipients
        $mail->setFrom('bot_no_reply@mamedical.id', 'Auto backup log alarm mamedical');
        $mail->addAddress($target_email);

        //Attachments
        foreach ($list_attachment as $k => $v) {
            $mail->addAttachment($v); //Add attachments
        }

        //Content
        $mail->isHTML(true);//Set email format to HTML
        $mail->Subject = 'Backup log alarm mamedical';
        $mail->Body = $msg;
        $mail->AltBody = $msg;

        $mail->send();
        return ['status' => true, 'target' => $target_email];
    } catch (Exception $e) {
        return ['status' => false, 'target' => $target_email, 'err' => $mail->ErrorInfo];
    }
}

function get_list_email(&$conn)
{
    $ret = [];
    # Get user from table
    $sql = "SELECT email FROM auto_backup_receiver WHERE enable = 1";
    $result = $conn->query($sql);
    if ($result->num_rows <= 0) {
        return $ret;
    }
    while ($row = $result->fetch_assoc()) {
        $ret[] = $row['email'];
    }
    return $ret;
}

function flush_table(&$conn, $table)
{
    $sql = "DELETE FROM " . $table;
    return $conn->query($sql);
}

function backup_table(&$conn, $table, $target_path_output)
{
    # Backup master alarm
    $sql = "SELECT * FROM " . $table;
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $file = fopen($target_path_output, 'w');
        $first = true;
        while ($row = $result->fetch_assoc()) {
            if ($first) {
                $first = false;
                fputcsv($file, array_keys($row));
            }
            fputcsv($file, $row);
        }
        // Close the file
        fclose($file);
        return $target_path_output;
    }
    return false;
}

// Create connection
$conn = new mysqli("localhost", "u362583449_mamedical", "SOz&^po!D1", "u362583449_mamedical");
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_list = get_list_email($conn);

if (count($user_list) <= 0) {
    header('Content-Type: application/json; charset=utf-8');
    die(json_encode([
        'status' => false,
        'msg' => 'There is no receiver user'
    ]));
}

$tanggal = date('Y-m-d');
$target_output = __DIR__ . '/output/last_' . $tanggal . '_' . uniqid() . '_';

$path_output = [];
$flush_status = [];
if ($path = backup_table($conn, "devices_master_alarm_log", $target_output . "master_alarm.csv")) {
    $path_output[] = $path;
    $flush_status[] = ['table' => "devices_master_alarm_log", 'success' => flush_table($conn, 'devices_master_alarm_log')];
}
if ($path = backup_table($conn, "devices_area_alarm_log", $target_output . "area_alarm.csv")) {
    $path_output[] = $path;
    $flush_status[] = ['table' => "devices_area_alarm_log", 'success' => flush_table($conn, 'devices_area_alarm_log')];
}

$status = count($path_output) > 0;
$send_email_status = [];
if ($status) {
    foreach ($user_list as $k => $email) {
        $send_email_status[] = send_to_email($email, $path_output, 'Backup log alarm pada ' . $tanggal);
    }
}

header('Content-Type: application/json; charset=utf-8');
echo json_encode([
    'status' => $status,
    'msg' => $status ? 'success' : 'No data to backup',
    'file_output' => $path_output,
    'mail_status' => $send_email_status,
    'flush_status' => $flush_status
]);

$conn->close();