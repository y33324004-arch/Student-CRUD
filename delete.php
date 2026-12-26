<?php
require_once "db.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    setFlash("error", "Invalid student ID.");
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT id, name, email, major FROM students WHERE id = :id");
$stmt->execute([":id" => $id]);
$student = $stmt->fetch();

if (!$student) {
    setFlash("error", "Student not found.");
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $postId = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
    if (!$postId || $postId !== $id) {
        setFlash("error", "Invalid delete request.");
        header("Location: index.php");
        exit;
    }

    $del = $pdo->prepare("DELETE FROM students WHERE id = :id");
    $del->execute([":id" => $id]);

    setFlash("success", "Student deleted successfully.");
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Student - Student Management System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header">
    <h1>Delete <span>Student</span></h1>
    <p>Week 13 - Task 01: Confirm Record Removal</p>
</div>

<div class="container">
    <div class="card confirm-box" style="margin:0 auto;">
        <h2>Confirm Deletion</h2>
        <p>
            Are you sure you want to delete
            <strong><?= htmlspecialchars($student["name"]) ?></strong>
            (<?= htmlspecialchars($student["email"]) ?> - <?= htmlspecialchars($student["major"]) ?>)?
        </p>

        <form method="post" class="actions" style="justify-content:center;">
            <input type="hidden" name="id" value="<?= (int)$student["id"] ?>">
            <button type="submit" class="btn btn-danger">Yes, Delete</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<div class="footer">
    Al-Aqsa University - Web Development 1
</div>

</body>
</html>