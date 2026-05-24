<?php
declare(strict_types=1);

$pdo = new PDO("mysql:host=localhost;dbname=blog_db;charset=utf8mb4", "root", "", [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

$message = "";

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM posts WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $message = "Пост успішно видалено!";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ? (int)$_POST['id'] : null;
    $title = $_POST['title'] ?? '';
    $content = $_POST['content'] ?? '';
    $author = $_POST['author'] ?? '';
    $type = $_POST['type'] ?? 'article';
    $category_id = (int)$_POST['category_id'];

    if (mb_strlen($title) < 3) {
        $message = "Помилка: Заголовок має бути від 3 символів!";
    } else {
        if ($id) {
            $stmt = $pdo->prepare("UPDATE posts SET title = :title, content = :content, author = :author, type = :type, category_id = :category_id WHERE id = :id");
            $stmt->execute(['title' => $title, 'content' => $content, 'author' => $author, 'type' => $type, 'category_id' => $category_id, 'id' => $id]);
            $message = "Пост оновлено!";
        } else {
            $stmt = $pdo->prepare("INSERT INTO posts (title, content, author, type, category_id) VALUES (:title, :content, :author, :type, :category_id)");
            $stmt->execute(['title' => $title, 'content' => $content, 'author' => $author, 'type' => $type, 'category_id' => $category_id]);
            $message = "Пост успішно додано!";
        }
    }
}

$editPost = null;
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM posts WHERE id = :id");
    $stmt->execute(['id' => $editId]);
    $editPost = $stmt->fetch();
}

$posts = $pdo->query("SELECT p.*, c.name as cat_name FROM posts p JOIN categories c ON p.category_id = c.id")->fetchAll();
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Панель адміністратора</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .form-box { background: #f9f9f9; padding: 15px; border: 1px solid #ccc; margin-bottom: 20px; width: 400px; }
    </style>
</head>
<body>

    <h2>Панель адміністратора (CRUD)</h2>
    <a href="index.php">← Повернутися на сайт</a><br><br>

    <?php if ($message): ?>
        <p style="color: blue; font-weight: bold;"><?= $message ?></p>
    <?php endif; ?>

    <div class="form-box">
        <h3><?= $editPost ? "Редагувати post" : "Додати новий пост" ?></h3>
        <form method="POST" action="admin.php">
            <input type="hidden" name="id" value="<?= $editPost['id'] ?? '' ?>">
            
            <label>Заголовок:</label><br>
            <input type="text" name="title" value="<?= $editPost['title'] ?? '' ?>" required><br><br>

            <label>Контент:</label><br>
            <textarea name="content" required><?= $editPost['content'] ?? '' ?></textarea><br><br>

            <label>Автор:</label><br>
            <input type="text" name="author" value="<?= $editPost['author'] ?? '' ?>" required><br><br>

            <label>Тип допису:</label>
            <select name="type">
                <option value="article" <?= (isset($editPost['type']) && $editPost['type'] === 'article') ? 'selected' : '' ?>>Стаття (Article)</option>
                <option value="video" <?= (isset($editPost['type']) && $editPost['type'] === 'video') ? 'selected' : '' ?>>Відео (Video)</option>
            </select><br><br>

            <label>Категорія (ID):</label>
            <input type="number" name="category_id" value="<?= $editPost['category_id'] ?? 3 ?>" required><br><br>

            <button type="submit"><?= $editPost ? "Зберегти зміни" : "Опублікувати" ?></button>
            <?php if ($editPost): ?>
                <a href="admin.php">Скасувати</a>
            <?php endif; ?>
        </form>
    </div>

    <h3>Усі публікації в базі даних</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Заголовок</th>
            <th>Тип</th>
            <th>Категорія</th>
            <th>Автор</th>
            <th>Дії</th>
        </tr>
        <?php foreach ($posts as $p): ?>
        <tr>
            <td><?= $p['id'] ?></td>
            <td><?= htmlspecialchars($p['title']) ?></td>
            <td><?= $p['type'] ?></td>
            <td><?= $p['cat_name'] ?></td>
            <td><?= htmlspecialchars($p['author']) ?></td>
            <td>
                <a href="admin.php?edit=<?= $p['id'] ?>">Редагувати</a> | 
                <a href="admin.php?delete=<?= $p['id'] ?>" onclick="return confirm('Ви впевнені?')">Видалити</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

</body>
</html>