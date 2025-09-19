


<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

// اطلاعات اتصال به دیتابیس
$host = 'localhost';
$dbname = 'Myblog_db';
$username = 'bloguser';
$password = 'pass12345';

$message = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // اگر آیدی پست را دریافت کرده‌ایم
    if (isset($_GET['id'])) {
        $post_id = $_GET['id'];
        
        // ابتدا بررسی کن که پست متعلق به کاربر فعلی است
        $check_sql = "SELECT * FROM posts WHERE id = ? AND user_id = ?";
        $check_stmt = $pdo->prepare($check_sql);
        $check_stmt->execute([$post_id, $_SESSION['user_id']]);
        $post = $check_stmt->fetch();
        
        if ($post) {
            // ابتدا نظرات مرتبط با این پست را حذف کن
            $delete_comments_sql = "DELETE FROM comments WHERE post_id = ?";
            $delete_comments_stmt = $pdo->prepare($delete_comments_sql);
            $delete_comments_stmt->execute([$post_id]);
            
            // حالا خود پست را حذف کن
            $delete_post_sql = "DELETE FROM posts WHERE id = ?";
            $delete_post_stmt = $pdo->prepare($delete_post_sql);
            $delete_post_stmt->execute([$post_id]);
            
            $message = "پست و نظرات مربوطه با موفقیت حذف شد!";
        } else {
            $message = "پست پیدا نشد یا شما دسترسی ندارید!";
        }
        
        // بازگشت به پنل مدیریت
        header("Location: dashboard.php?message=" . urlencode($message));
        exit();
    }

} catch (PDOException $e) {
    die("خطا در حذف پست: " . $e->getMessage());
}

// اگر مستقیم به این صفحه دسترسی پیدا شود
header("Location: dashboard.php");
exit();
?>
