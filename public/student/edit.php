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

// รับ id
$student_id = isset($_GET['id']) ? $conn->real_escape_string($_GET['id']) : '';

// ดึงข้อมูลเดิม
$student = null;
if ($student_id) {
    $sql = "SELECT * FROM student WHERE student_id='$student_id'";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        $student = $result->fetch_assoc();
    }
}

// อัปเดตข้อมูล
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = $conn->real_escape_string($_POST['first_name']);
    $last_name = $conn->real_escape_string($_POST['last_name']);
    $class = $conn->real_escape_string($_POST['class']);
    $sql = "UPDATE student SET first_name='$first_name', last_name='$last_name', class='$class' WHERE student_id='$student_id'";
    if ($conn->query($sql) === TRUE) {
        header('Location: ../index.php');
        exit();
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
    <title>แก้ไขข้อมูลนักเรียน</title>
    <style>
        body { background: #e3f2fd; color: #1565c0; font-family: Arial, sans-serif; margin: 0; padding: 0; }
        .container { max-width: 500px; margin: 40px auto; background: #fff; border-radius: 16px; box-shadow: 0 4px 24px #90caf9; padding: 32px 24px; }
        h1 { text-align: center; color: #1976d2; }
        form { display: flex; flex-direction: column; gap: 16px; }
        label { font-weight: bold; }
        input, select { padding: 8px; border-radius: 6px; border: 1px solid #bbdefb; font-size: 1rem; }
        button { background: #1976d2; color: #fff; padding: 10px 0; border: none; border-radius: 8px; font-size: 1.1rem; font-weight: bold; cursor: pointer; margin-top: 12px; transition: background 0.2s; }
        button:hover { background: #1565c0; }
    </style>
</head>
<body>
    <div class="container">
        <h1>แก้ไขข้อมูลนักเรียน</h1>
        <?php if ($student): ?>
        <form method="post">
            <label>รหัสนักเรียน</label>
            <input type="text" value="<?= htmlspecialchars($student['student_id']) ?>" disabled>
            <label>ชื่อ</label>
            <input type="text" name="first_name" value="<?= htmlspecialchars($student['first_name']) ?>" required>
            <label>นามสกุล</label>
            <input type="text" name="last_name" value="<?= htmlspecialchars($student['last_name']) ?>" required>
            <label>ชั้น</label>
            <input type="text" name="class" value="<?= htmlspecialchars($student['class']) ?>" required>
            <button type="submit">บันทึกการแก้ไข</button>
        </form>
        <?php else: ?>
            <div style="color:#b71c1c;">ไม่พบข้อมูลนักเรียน</div>
        <?php endif; ?>
    </div>
</body>
</html>
