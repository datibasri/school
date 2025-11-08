<?php
class HomeController {
    public function index() {
        require __DIR__ . '/../views/layouts/head.php';        // სწორია
        require __DIR__ . '/../views/home.php';               // შეჯექი '../views/home.php'
        require __DIR__ . '/../views/layouts/footer.php';     // '../views/layouts/footer.php'
    }
}

