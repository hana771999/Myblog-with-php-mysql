


<?php
session_start(); // این خط را اضافه کن

// اطلاعات اتصال به دیتابیس
$host = 'localhost';
// بقیه کدها...

// اطلاعات اتصال به دیتابیس
$host = 'localhost';
$dbname = 'Myblog_db';
$username = 'bloguser';
$password = 'pass12345';



// تابع شمارش نظرات
function countComments($pdo, $post_id) {
    $sql = "SELECT COUNT(*) as count FROM comments WHERE post_id = ?";
    $stmt = $pdo->prepare($sql); // به جای $do باید $pdo باشد
    $stmt->execute([$post_id]);
    $result = $stmt->fetch();
    return $result['count'];
}

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // دریافت آخرین پست‌ها از دیتابیس
    $sql = "SELECT posts.*, users.username 
            FROM posts 
            INNER JOIN users ON posts.user_id = users.id 
            ORDER BY posts.created_at DESC";
    $stmt = $pdo->query($sql);
    $posts = $stmt->fetchAll();

} catch (PDOException $e) {
    die("خطا در ارتباط با دیتابیس: " . $e->getMessage());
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>وبلاگ من</title>
    <style>
        /* استایل‌های عمومی */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 20px;
            line-height: 1.6;
            min-height: 100vh;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
        }
        
        /* هدر */
        header {
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            text-align: center;
            backdrop-filter: blur(10px);
        }
        
        header h1 {
            color: #333;
            font-size: 2.5em;
            margin-bottom: 10px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        /* نویگیشن */
        .nav-links {
            text-align: center;
            margin: 25px 0;
        }
        
        .nav-links a {
            margin: 0 15px;
            text-decoration: none;
            color: white;
            background: rgba(255, 255, 255, 0.2);
            padding: 12px 25px;
            border-radius: 25px;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .nav-links a:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }
        
        /* پست‌ها */
        .post {
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            margin-bottom: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .post h2 {
            color: #333;
            margin-bottom: 15px;
            font-size: 1.8em;
            border-bottom: 3px solid #667eea;
            padding-bottom: 10px;
        }
        
        .post-meta {
            color: #666;
            font-size: 14px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .post-content {
            color: #444;
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 20px;
        }
        
        /* نظرات */
        .comments {
            margin-top: 30px;
            padding-top: 25px;
            border-top: 2px solid #eee;
        }
        
        .comments h3 {
            color: #333;
            margin-bottom: 20px;
            font-size: 1.3em;
        }
        
        .comment {
            background: #f8f9fa;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 10px;
            border-right: 4px solid #667eea;
        }
        
        .comment strong {
            color: #333;
            font-size: 16px;
        }
        
        .comment-date {
            color: #666;
            font-size: 12px;
            margin-right: 10px;
        }
        
        .comment p {
            color: #555;
            margin-top: 10px;
            line-height: 1.6;
        }
        
        /* فرم نظر */
        .add-comment {
            margin-top: 30px;
            padding: 25px;
            background: #f8f9fa;
            border-radius: 10px;
        }
        
        .add-comment h4 {
            color: #333;
            margin-bottom: 15px;
        }
        
        .add-comment textarea {
            width: 100%;
            padding: 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            resize: vertical;
            font-family: inherit;
            font-size: 14px;
            min-height: 100px;
            transition: border-color 0.3s ease;
        }
        
        .add-comment textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .add-comment button {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 10px;
            transition: transform 0.3s ease;
        }
        
        .add-comment button:hover {
            transform: translateY(-2px);
        }
        
        /* حالت موبایل */
        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }
            
            header {
                padding: 20px;
            }
            
            header h1 {
                font-size: 2em;
            }
            
            .nav-links a {
                display: block;
                margin: 10px 0;
            }
            
            .post {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>به وبلاگ من خوش آمدید</h1>
            <p>فضایی برای به اشتراک گذاری افکار و ایده‌ها</p>
        </header>

        <div class="nav-links">
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php">پنل مدیریت</a>
                <a href="logout.php">خروج</a>
            <?php else: ?>
                <a href="login.html">ورود</a>
                <a href="register.html">ثبت‌نام</a>
            <?php endif; ?>
            <a href="create_post.php">نوشتن پست جدید</a>
        </div>

        <?php if (count($posts) > 0): ?>
            <?php foreach ($posts as $post): ?>
                <div class="post">
                    <h2><?php echo htmlspecialchars($post['title']); ?></h2>
                    <div class="post-meta">
                        <span>نویسنده: <?php echo htmlspecialchars($post['username']); ?></span>
                        <span>|</span>
                        <span>تاریخ: <?php echo date('Y-m-d H:i', strtotime($post['created_at'])); ?></span>
                    </div>
                    <div class="post-content">
                        <?php echo nl2br(htmlspecialchars($post['content'])); ?>
                    </div>





<?php if (!empty($post['image'])): ?>
    <div class="post-image">
        <img src="<?php echo $post['image']; ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" 
             style="max-width: 100%; height: auto; border-radius: 8px; margin: 15px 0;">
    </div>
<?php endif; ?>






<!-- دکمه‌های مدیریت برای نویسنده پست -->
<?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $post['user_id']): ?>
    <div style="margin: 15px 0; padding: 10px; background: #f8f9fa; border-radius: 8px; text-align: left;">
        <strong>مدیریت پست:</strong>
        <a href="edit_post.php?id=<?php echo $post['id']; ?>" style="background: #ffc107; color: black; padding: 6px 12px; text-decoration: none; border-radius: 4px; margin-right: 10px;">ویرایش</a>
        <a href="#" onclick="confirmDelete(<?php echo $post['id']; ?>)" style="background: #dc3545; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px;">حذف</a>
    </div>
<?php endif; ?>





                    <!-- نمایش نظرات -->
                    <div class="comments">
                        <h3>نظرات (<?php echo countComments($pdo, $post['id']); ?>)</h3>
                        
                        <?php
                        // دریافت نظرات این پست
                        $comment_sql = "SELECT comments.*, users.username 
                                        FROM comments 
                                        INNER JOIN users ON comments.user_id = users.id 
                                        WHERE post_id = ? 
                                        ORDER BY created_at DESC";
                        $comment_stmt = $pdo->prepare($comment_sql);
                        $comment_stmt->execute([$post['id']]);
                        $comments = $comment_stmt->fetchAll();
                        
                        if (count($comments) > 0): ?>
                            <?php foreach ($comments as $comment): ?>
                                <div class="comment">
                                    <strong><?php echo htmlspecialchars($comment['username']); ?></strong>
                                    <span class="comment-date">(<?php echo date('Y-m-d H:i', strtotime($comment['created_at'])); ?>)</span>
                                    <p><?php echo htmlspecialchars($comment['comment']); ?></p>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p>هنوز نظری ثبت نشده است.</p>
                        <?php endif; ?>

                        <!-- فرم ثبت نظر -->
                        <div class="add-comment">
                            <h4>ثبت نظر جدید</h4>
                            <form action="add_comment.php" method="POST">
                                <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
                                <textarea name="comment" placeholder="نظر خود را اینجا بنویسید..." required></textarea>
                                <?php if(isset($_SESSION['user_id'])): ?>
                                    <button type="submit">ارسال نظر</button>
                                <?php else: ?>
                                    <p>برای ثبت نظر باید <a href="login.html" style="color: #667eea;">وارد سیستم شوید</a>.</p>
                                <?php endif; ?>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="post">
                <h2>هنوز هیچ پستی وجود ندارد</h2>
                <p>اولین نفری باشید که پست می‌نویسد!</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
