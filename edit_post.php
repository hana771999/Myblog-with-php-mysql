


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
$post = [];

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // اگر آیدی پست را دریافت کرده‌ایم
    if (isset($_GET['id'])) {
        $post_id = $_GET['id'];
        
        // بررسی اینکه آیا این پست متعلق به کاربر فعلی است
        $sql = "SELECT * FROM posts WHERE id = ? AND user_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$post_id, $_SESSION['user_id']]);
        $post = $stmt->fetch();
        
        if (!$post) {
            $message = "پست پیدا نشد یا شما دسترسی ندارید!";
        }
    }

    // اگر فرم ویرایش ارسال شده
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['post_id'])) {
        $post_id = $_POST['post_id'];
        $title = $_POST['title'];
        $content = $_POST['content'];
        
        // آپدیت پست در دیتابیس
        $sql = "UPDATE posts SET title = ?, content = ? WHERE id = ? AND user_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$title, $content, $post_id, $_SESSION['user_id']]);
        
        $message = "پست با موفقیت ویرایش شد!";
        header("Location: dashboard.php?message=" . urlencode($message));
        exit();
    }

} catch (PDOException $e) {
    die("خطا در ارتباط با دیتابیس: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ویرایش پست</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 20px;
            min-height: 100vh;
        }
        .container {
            max-width: 800px;
            margin: 50px auto;
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(10px);
        }
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }
        input[type="text"], textarea {
            width: 100%;
            padding: 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            font-family: inherit;
            transition: border-color 0.3s ease;
        }
        input[type="text"]:focus, textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        textarea {
            height: 300px;
            resize: vertical;
        }
        button {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-size: 18px;
            width: 100%;
            transition: transform 0.3s ease;
        }
        button:hover {
            transform: translateY(-2px);
        }
        .message {
            text-align: center;
            padding: 10px;
            margin: 20px 0;
            border-radius: 5px;
            background: #f8f9fa;
            color: #333;
        }
        .back-link {
            text-align: center;
            margin-top: 20px;
        }
        .back-link a {
            color: #667eea;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>ویرایش پست</h1>
        
        <?php if ($message): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>

        <?php if ($post): ?>
            <form method="POST">
                <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
                
                <div class="form-group">
                    <label for="title">عنوان پست:</label>
                    <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($post['title']); ?>" required>
                </div>


<?php if (!empty($post['image'])): ?>
    <div class="post-image">
        <img src="<?php echo $post['image']; ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" 
             style="max-width: 100%; height: auto; border-radius: 8px; margin: 15px 0;">
    </div>
<?php endif; ?>









                
                <div class="form-group">
                    <label for="content">محتوای پست:</label>
                    <textarea id="content" name="content" required><?php echo htmlspecialchars($post['content']); ?></textarea>
                </div>
                
                <button type="submit">ذخیره تغییرات</button>
            </form>
        <?php else: ?>
            <div class="message">پست پیدا نشد!</div>
        <?php endif; ?>
        
        <div class="back-link">
            <a href="dashboard.php">بازگشت به پنل مدیریت</a>
        </div>
    </div>
</body>
</html>
