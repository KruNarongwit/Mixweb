<?php
// เชื่อมต่อฐานข้อมูล MySQL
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $conn->real_escape_string($_POST['student_id']);
    $first_name = $conn->real_escape_string($_POST['first_name']);
    $last_name = $conn->real_escape_string($_POST['last_name']);
    $class = $conn->real_escape_string($_POST['class']);

    $sql = "INSERT INTO student (student_id, first_name, last_name, class) VALUES ('$student_id', '$first_name', '$last_name', '$class')";
    if ($conn->query($sql) === TRUE) {
        echo '<div style="background:#c8e6c9;padding:10px;border-radius:8px;color:#256029;margin:16px 0;">บันทึกข้อมูลสำเร็จ</div>';
    } else {
        echo '<div style="background:#ffcdd2;padding:10px;border-radius:8px;color:#b71c1c;margin:16px 0;">เกิดข้อผิดพลาด: ' . $conn->error . '</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เพิ่มนักเรียน</title>
    <style>
        body {
            background: #e3f2fd;
            color: #1565c0;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 500px;
            margin: 40px auto;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 24px #90caf9;
            padding: 32px 24px;
        }
        h1 {
            text-align: center;
            color: #1976d2;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        label {
            font-weight: bold;
        }
        input, select {
            padding: 8px;
            border-radius: 6px;
            border: 1px solid #bbdefb;
            font-size: 1rem;
        }
        button {
            background: #1976d2;
            color: #fff;
            padding: 10px 0;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            margin-top: 12px;
            transition: background 0.2s;
        }
        button:hover {
            background: #1565c0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>เพิ่มนักเรียน</h1>
        <form action="add.php" method="post">
            <label for="student_id">รหัสนักเรียน</label>
            <input type="text" id="student_id" name="student_id" required>

            <label for="first_name">ชื่อ</label>
            <input type="text" id="first_name" name="first_name" required>

            <label for="last_name">นามสกุล</label>
            <input type="text" id="last_name" name="last_name" required>

            <label for="class">ชั้น</label>
            <input type="text" id="class" name="class" required>

            <button type="submit">บันทึก</button>
        </form>
    </div>
</body>
</html>
