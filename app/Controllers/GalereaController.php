<?php
class GalereaController {
    public function index() {
        require __DIR__ . '/../views/layouts/head.php';
        require __DIR__ . '/../views/galerea.php';       // თუ გალერეა განსხვავებულია, შეცვალე ფაილის სახელი
        require __DIR__ . '/../views/layouts/footer.php';
    }
}

