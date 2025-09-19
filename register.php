<?php
// نمایش خطاها برای دیباگ راحت‌تر (بعداً غیرفعال می‌کنیم)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// اطلاعات اتصال به دیتابیس
$host = 'localhost';
$dbname = 'Myblog_db';
$username = 'bloguser';
$password = 'pass12345';

try {
    // اتصال به دیتابیس با PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // اگر فرم ثبت‌نام ارسال شده
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // دریافت مقادیر از فرم
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        
        // هش کردن رمز عبور برای امنیت
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // آماده کردن query برای درج کاربر جدید
        $sql = "INSERT INTO users (username, email, password) VALUES (:username, :email, :password)";
        $stmt = $pdo->prepare($sql);
        
        // bind parameters برای جلوگیری از SQL injection
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashed_password);
        
        // اجرای query
        if ($stmt->execute()) {
            echo "ثبت‌نام با موفقیت انجام شد! <a href='login.html'>ورود به سیستم</a>";
        } else {
            echo "خطا در ثبت‌نام!";
        }
    }
} catch (PDOException $e) {
    echo "خطای اتصال: " . $e->getMessage();
}
?>
