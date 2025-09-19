
<?php
// نمایش خطا برای دیباگ
error_reporting(E_ALL);
ini_set('display_errors', 1);

// شروع session
session_start();

// اطلاعات اتصال به دیتابیس
$host = 'localhost';
$dbname = 'Myblog_db';
$username = 'bloguser';
$password = 'pass12345';

try {
    // اتصال به دیتابیس
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // اگر فرم ورود ارسال شده
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // دریافت اطلاعات از فرم
        $username = $_POST['username'];
        $password = $_POST['password'];

        // پیدا کردن کاربر در دیتابیس
        $sql = "SELECT * FROM users WHERE username = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        // بررسی پسورد
                // بررسی پسورد
        if ($user && password_verify($password, $user['password'])) {
            // اگر پسورد درست بود، session را تنظیم کن
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            
            // کاربر رو به داشبورد هدایت کن
            header("Location: dashboard.php");
            exit();
        } else {
            echo "نام کاربری یا رمز عبور اشتباه است!";
        }
    }
} catch (PDOException $e) {
    die("خطا در ارتباط با دیتابیس: " . $e->getMessage());
}
?>
