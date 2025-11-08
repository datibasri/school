<?php
// ROUTER FILE

$page = $_GET['page'] ?? 'home';

switch ($page) {
    case 'home':
        require 'app/Controllers/HomeController.php';
        $controller = new HomeController();
        $controller->index();
        break;

    case 'galerea':
        require 'app/Controllers/GalereaController.php';
        $controller = new GalereaController();
        $controller->index();
        break;

    case 'contact':
        require 'app/Controllers/ContactController.php';
        $controller = new ContactController();
        $controller->index();
        break;

    case 'history':
        require 'app/Controllers/HistoryController.php';
        $controller = new HistoryController();
        $controller->index();
        break;

    case 'library':
        require 'app/Controllers/LibraryController.php';
        $controller = new LibraryController();
        $controller->index();
        break;

    default:
        echo "გვერდი ვერ მოიძებნა.";
        break;
}

