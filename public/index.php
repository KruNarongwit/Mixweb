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
$students = [];
$sql = "SELECT * FROM student ORDER BY student_id";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management</title>
    <style>
        body {
            background: #e3f2fd;
            color: #1565c0;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 800px;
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
        .actions {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 16px;
        }
        .actions a {
            background: #1976d2;
            color: #fff;
            padding: 8px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.2s;
        }
        .actions a:hover {
            background: #1565c0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
        }
        th, td {
            padding: 12px 8px;
            border-bottom: 1px solid #bbdefb;
            text-align: left;
        }
        th {
            background: #e3f2fd;
            color: #1565c0;
        }
        tr:last-child td {
            border-bottom: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>ระบบจัดการข้อมูลนักเรียน</h1>
        <div class="actions">
            <a href="student/add.php">เพิ่มนักเรียน</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>รหัสนักเรียน</th>
                    <th>ชื่อ</th>
                    <th>นามสกุล</th>
                    <th>ชั้น</th>
                    <th>จัดการ</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($students) > 0): ?>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?= htmlspecialchars($student['student_id']) ?></td>
                            <td><?= htmlspecialchars($student['first_name']) ?></td>
                            <td><?= htmlspecialchars($student['last_name']) ?></td>
                            <td><?= htmlspecialchars($student['class']) ?></td>
                            <td>
                                <a href="student/edit.php?id=<?= urlencode($student['student_id']) ?>">แก้ไข</a> |
                                <a href="student/delete.php?id=<?= urlencode($student['student_id']) ?>">ลบ</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="5" style="text-align:center;">ไม่พบข้อมูลนักเรียน</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
