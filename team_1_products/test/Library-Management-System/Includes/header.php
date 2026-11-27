<?php
// Shared header — starts session, includes DB connection.
// Included from one folder below project root (e.g. Books/, Dashboard/), so assets use "../".
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../Database/database.php';
$pageTitle = $pageTitle ?? 'Library Pro';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle) ?> — Library Pro</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../Assets/css/style.css">
<link rel="stylesheet" href="../Assets/css/dashboard.css">
</head>
<body>
<div class="app-wrapper">
