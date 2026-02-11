// สคริปต์นี้ใช้ Node.js และไลบรารี mysql2 ในการสร้างฐานข้อมูลและตารางนักเรียน
// ก่อนรันให้ติดตั้ง mysql2 ด้วยคำสั่ง: npm install mysql2

const mysql = require('mysql2/promise');

async function main() {
    // กำหนดค่าการเชื่อมต่อ MySQL (ปรับตามเครื่องของคุณ)
    const connection = await mysql.createConnection({
        host: 'localhost',
        user: 'root',
        password: '', // ถ้ามีรหัสผ่านให้ใส่ในนี้
    });

    // สร้างฐานข้อมูล
    await connection.query(`CREATE DATABASE IF NOT EXISTS test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci`);
    await connection.query(`USE test`);

    // สร้างตาราง student
    await connection.query(`
        CREATE TABLE IF NOT EXISTS student (
            student_id VARCHAR(10) PRIMARY KEY,
            first_name VARCHAR(100) NOT NULL,
            last_name VARCHAR(100) NOT NULL,
            class VARCHAR(20) NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    `);

    console.log('สร้างฐานข้อมูลและตาราง student เรียบร้อยแล้ว');
    await connection.end();
}

main().catch(err => {
    console.error('เกิดข้อผิดพลาด:', err);
});
