<?php
require "db.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit();
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    exit('Invalid task ID.');
}

$stmt = $conn->prepare('DELETE FROM tasks_records WHERE id = :id');
$stmt->execute([':id' => $id]);

header('Location: index.php');
exit();
