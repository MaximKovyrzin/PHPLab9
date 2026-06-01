<?php

namespace MyProject\Controllers;

use MyProject\Services\Db;
use MyProject\View\View;

class MainController
{
    private View $view;
    private Db $db;

    public function __construct()
    {
        $this->view = new View(__DIR__ . '/../../../templates');
        $this->db = new Db();
    }

    public function main(): void
    {
        $articles = $this->db->query('SELECT * FROM `articles`;');

        $this->view->renderHtml('main/main.php', [
            'articles' => $articles,
        ]);
    }

    public function aboutMe(): void
    {
        echo 'Страница обо мне';
    }

    public function sayHello(string $name): void
    {
        echo 'Привет, ' . htmlspecialchars($name);
    }

    public function sayBye(string $name): void
    {
        echo 'Пока, ' . htmlspecialchars($name);
    }
}