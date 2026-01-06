<?php
// This will be your entry point for the order page
require_once 'core/DebugHelper.php';
require_once 'core/BaseController.php';

// We'll create OrderController next
require_once 'controller/OrderController.php';

try {
    $controller = new OrderController();
    $controller->handleRequest();
} catch (Exception $e) {
    header("Content-type: text/html; charset=UTF-8");
    echo "<h1>Error occurred</h1>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
}