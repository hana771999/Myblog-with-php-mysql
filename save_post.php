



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

// تابع برای آپلود عکس
function uploadImage($file) {
    $target_dir = "uploads/";
    
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0755, true);
    }
    
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
    $max_size = 2 * 1024 * 1024;
    
    $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $file_name = uniqid() . '.' . $file_extension;
    $target_path = $target_dir . $file_name;
    
    if (!in_array($file_extension, $allowed_types)) {
        throw new Exception('فقط فایل‌های JPG, JPEG, PNG, GIF مجاز هستند.');
    }
    
    if ($file['size'] > $max_size) {
        throw new Exception('حجم فایل نباید بیشتر از 2MB باشد.');
    }
    
    if (move_uploaded_file($file['tmp_name'], $target_path)) {
        return $target_path;
    } else {
        throw new Exception('خطا در آپلود فایل.');
    }
}

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $title = $_POST['title'];
        $content = $_POST['content'];
        $user_id = $_SESSION['user_id'];
        
        // پردازش آپلود عکس (با مدیریت خطا)
        $image_path = null;
        $upload_message = '';
        
        if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
            try {
                $image_path = uploadImage($_FILES['image']);
                $upload_message = ' و عکس با موفقیت آپلود شد';
            } catch (Exception $e) {
                $upload_message = ' اما خطا در آپلود عکس: ' . $e->getMessage();
                error_log("آپلود عکس失敗: " . $e->getMessage());
            }
        }
        
        // ذخیره پست در دیتابیس (حتی اگر عکس آپلود نشده)
        $sql = "INSERT INTO posts (user_id, title, content, image) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user_id, $title, $content, $image_path]);

        $message = "پست با موفقیت ذخیره شد" . $upload_message;
        header("Location: dashboard.php?message=" . urlencode($message));
        exit();
    }
} catch (PDOException $e) {
    die("خطا در ذخیره پست: " . $e->getMessage());
}
?>
