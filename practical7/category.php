<?php
declare(strict_types=1);

class Category {
    private string $name;
    private array $posts = [];

    public function __construct(string $name) {
        $this->name = $name;
    }

    public function loadPostsFromDB(PDO $pdo, int $categoryId): void {
        $stmt = $pdo->prepare("SELECT * FROM posts WHERE category_id = :category_id ORDER BY created_at DESC");
        $stmt->execute(['category_id' => $categoryId]);
        $rows = $stmt->fetchAll();

        foreach ($rows as $row) {
            if ($row['type'] === 'article') {
                $this->posts[] = new ArticlePost($row['title'], $row['content'], $row['author']);
            } elseif ($row['type'] === 'video') {
                $this->posts[] = new VideoPost($row['title'], $row['content'], $row['author']);
            }
        }
    }

    public function getPosts(): array {
        return $this->posts;
    }
}