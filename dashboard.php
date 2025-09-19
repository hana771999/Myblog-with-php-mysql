


<?php
session_start();

// اگر کاربر وارد نشده باشد، به صفحه login هدایت شود
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>

<script>
function confirmDelete(postId) {
    if (confirm('آیا مطمئن هستید که می‌خواهید این پست را حذف کنید؟\nاین عمل قابل بازگشت نیست!')) {
        window.location.href = 'delete_post.php?id=' + postId;
    }
}
</script>



    <meta charset="UTF-8">
    <title>پنل کاربری</title>
</head>
<body  style="margin: 120px 250px;"   >
    <h1>خوش آمدید <?php echo $_SESSION['username']; ?>!</h1>
<?php
// نمایش پیام اگر وجود دارد
if (isset($_GET['message'])) {
    echo '<div style="background: #d4edda; color: #155724; padding: 15px; margin: 20px 0; border-radius: 5px;">';
    echo htmlspecialchars($_GET['message']);
    echo '</div>';
}

// دریافت پست‌های کاربر
try {
    $host = 'localhost';
    $dbname = 'Myblog_db';
    $username = 'bloguser';
    $password = 'pass12345';
    
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $sql = "SELECT * FROM posts WHERE user_id = ? ORDER BY created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_SESSION['user_id']]);
    $user_posts = $stmt->fetchAll();
    
} catch (PDOException $e) {
    die("خطا در ارتباط با دیتابیس: " . $e->getMessage());
}
?>

<!-- نمایش پست‌های کاربر -->
<?php if (count($user_posts) > 0): ?>
    <h2>پست‌های شما</h2>
    <?php foreach ($user_posts as $post): ?>
        <div style="background: white; padding: 20px; margin: 15px 0; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <h3><?php echo htmlspecialchars($post['title']); ?></h3>
            <p><?php echo nl2br(htmlspecialchars(substr($post['content'], 0, 150) . '...')); ?></p>
            <small>تاریخ: <?php echo $post['created_at']; ?></small>
            <div style="margin-top: 10px;">
                <a href="edit_post.php?id=<?php echo $post['id']; ?>" style="background: #ffc107; color: black; padding: 8px 15px; text-decoration: none; border-radius: 5px; margin-left: 10px;">ویرایش</a>
                <a href="#" onclick="confirmDelete(<?php echo $post['id']; ?>)" style="background: #dc3545; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px;">حذف</a>
            </div>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>هنوز هیچ پستی ننوشته‌اید.</p>
<?php endif; ?>



    <p>این صفحه فقط برای کاربران وارد شده قابل دسترسی است.</p>
    
    <div style="margin: 20px 0;">
        <a href="create_post.php" style="background: #5cb85c; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; margin-left: 10px;">نوشتن پست جدید</a>
        <a href="index.php" style="background: #337ab7; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;">مشاهده وبلاگ</a>
    </div>

    <a href="logout.php">خروج</a>
</body>
</html>
