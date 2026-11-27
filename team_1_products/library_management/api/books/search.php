<?php
// api/books/search.php
// AJAX search + filter endpoint for books
header("Content-Type: application/json");
require_once '../../config/database.php';

$db = (new Database())->getConnection();
$keyword = $_GET['q'] ?? '';
$category_id = $_GET['category_id'] ?? '';

// TODO: build query with keyword search (title/isbn) and optional category filter
