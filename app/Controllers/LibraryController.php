<?php
class LibraryController {
    public function index() {
        require __DIR__ . '/../views/layouts/head.php';
        require __DIR__ . '/../views/library.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }
}
