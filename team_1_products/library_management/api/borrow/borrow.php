<?php
// api/borrow/borrow.php
// Handle borrowing a book (create borrowings record, decrement available_quantity)
header("Content-Type: application/json");
require_once '../../config/database.php';
require_once '../../middleware/auth.php';

// TODO: implement borrow logic
