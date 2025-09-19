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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نوشتن پست جدید</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            color: #333;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"], textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
            font-family: inherit;
        }
        textarea {
            height: 200px;
            resize: vertical;
        }
        button {
            background-color: #5cb85c;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #4cae4c;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>نوشتن پست جدید</h1>
        <form action="save_post.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="title">عنوان پست:</label>
                <input type="text" id="title" name="title" required>
            </div>
            <div class="form-group">
                <label for="content">محتوای پست:</label>
                <textarea id="content" name="content" required></textarea>
            </div>
            <button type="submit">انتشار پست</button>

<div class="form-group">
    <label for="image">عکس پست (اختیاری):</label>
    <input type="file" id="image" name="image" accept="image/*">
    <small>فرمت‌های مجاز: JPG, PNG, GIF - حداکثر سایز: 2MB</small>
</div>





        </form>
    </div>
</body>
</html>
