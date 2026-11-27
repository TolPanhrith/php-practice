<?php
// api/borrow/return.php
// Handle returning a book (update borrowings record, increment available_quantity)
header("Content-Type: application/json");
require_once '../../config/database.php';
require_once '../../middleware/auth.php';

// TODO: implement return logic
