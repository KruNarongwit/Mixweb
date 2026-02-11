<?php
// TiDB Cloud Connection
$host = 'gateway01.ap-southeast-1.prod.aws.tidbcloud.com';
$user = 'wuLHvd3nQdKfApQ.root';
$password = 'S2ObvbjI9NtagSaG';
$dbname = 'test1';
$port = 4000;
$conn = new mysqli($host, $user, $password, $dbname, $port);
if ($conn->connect_error) {
    die('เชื่อมต่อฐานข้อมูลล้มเหลว: ' . $conn->connect_error);
}

$student_id = isset($_GET['id']) ? $conn->real_escape_string($_GET['id']) : '';
if ($student_id) {
    $sql = "DELETE FROM student WHERE student_id='$student_id'";
    $conn->query($sql);
}
header('Location: ../index.php');
exit();
