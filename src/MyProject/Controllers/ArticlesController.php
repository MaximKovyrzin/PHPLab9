<?php

namespace MyProject\Controllers;

use MyProject\Services\Db;
use MyProject\View\View;

class ArticlesController
{
    private View $view;
    private Db $db;

    public function __construct()
    {
        $this->view = new View(__DIR__ . '/../../../templates');
        $this->db = new Db();
    }

    public function show(int $articleId): void
    {
        $articleResult = $this->db->query(
            'SELECT * FROM `articles` WHERE id = :id;',
            [':id' => $articleId]
        );

        if ($articleResult === []) {
            $this->view->renderHtml('errors/404.php', [], 404);
            return;
        }

        $article = $articleResult[0];

        $authorResult = $this->db->query(
            'SELECT * FROM `users` WHERE id = :id;',
            [':id' => $article['author_id']]
        );

        if ($authorResult === []) {
            $this->view->renderHtml('errors/404.php', [], 404);
            return;
        }

        $author = $authorResult[0];

        $this->view->renderHtml('articles/show.php', [
            'article' => $article,
            'author' => $author,
        ]);
    }
}