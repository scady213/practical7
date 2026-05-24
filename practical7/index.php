<?php
declare(strict_types=1);

require_once 'Publishable.php';
require_once 'AbstractPost.php';
require_once 'ArticlePost.php';
require_once 'VideoPost.php';
require_once 'Category.php';

$host = 'localhost';
$db   = 'blog_db';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $phpCategory = new Category("PHP новини");
    $phpCategory->loadPostsFromDB($pdo, 3);

    echo "<h1>Блог: PHP новини</h1>";
    echo "<a href='admin.php' style='font-size: 18px; color: green;'>Перейти в Адмінку (CRUD)</a><br><br>";

    if (empty($phpCategory->getPosts())) {
        echo "<p>Постів поки немає.</p>";
    } else {
        foreach ($phpCategory->getPosts() as $post) {
            echo $post->publish();
            echo "<hr>";
        }
    }

} catch (PDOException $e) {
    echo "<b style='color:red'>Помилка БД: " . $e->getMessage() . "</b>";
}