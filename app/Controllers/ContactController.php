<?php
class ContactController {
    public function index() {
        require __DIR__ . '/../views/layouts/head.php';
        require __DIR__ . '/../views/contact.php';       // თუ კონტაქტისთვის ცალკე ფაილი გაქვს, შეცვალე name
        require __DIR__ . '/../views/layouts/footer.php';
    }
}

