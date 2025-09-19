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

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $post_id = $_POST['post_id'];
        $comment = $_POST['comment'];
        $user_id = $_SESSION['user_id'];

        $sql = "INSERT INTO comments (post_id, user_id, comment) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$post_id, $user_id, $comment]);

        // بازگشت به همان پست
        header("Location: index.php");
        exit();
    }
} catch (PDOException $e) {
    die("خطا در ثبت نظر: " . $e->getMessage());
}
?>
