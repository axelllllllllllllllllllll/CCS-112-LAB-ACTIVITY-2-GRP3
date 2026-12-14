<?php
require "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $status      = $_POST['status'] ?? 'Pending';

    $allowed = ['Pending', 'In Progress', 'Done'];
    if ($title === '' || !in_array($status, $allowed, true)) {
        die("Invalid input.");
    }

    try {
        $sql = "INSERT INTO tasks_records (task_title, task_desc, task_status)
                VALUES (:title, :description, :status)";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':status', $status);
        $stmt->execute();

        header("Location: index.php");
        exit();
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    header("Location: index.php");
    exit();
}