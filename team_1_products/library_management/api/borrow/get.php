<?php
// api/borrow/get.php
// List borrow records (active, overdue, returned)
header("Content-Type: application/json");
require_once '../../config/database.php';
require_once '../../middleware/auth.php';

// TODO: fetch borrowings joined with books and members
