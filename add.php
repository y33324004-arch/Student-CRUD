<?php
require_once "db.php";

$errors = [];
$name = "";
$email = "";
$major = "";
$gpa = "";
$majors = allowedMajors();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $major = trim($_POST["major"] ?? "");
    $gpaRaw = trim($_POST["gpa"] ?? "");

    if ($name === "" || mb_strlen($name) < 2) {
        $errors[] = "Name must be at least 2 characters.";
    }

    if ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    if (!in_array($major, $majors, true)) {
        $errors[] = "Please select a valid major.";
    }

    if ($gpaRaw === "" || !is_numeric($gpaRaw)) {
        $errors[] = "GPA must be a number between 0.00 and 4.00.";
    } else {
        $gpaFloat = (float)$gpaRaw;
        if ($gpaFloat < 0 || $gpaFloat > 4) {
            $errors[] = "GPA must be between 0.00 and 4.00.";
        } else {
            $gpa = number_format($gpaFloat, 2, ".", "");
        }
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO students (name, email, major, gpa) VALUES (:name, :email, :major, :gpa)"
            );
            $stmt->execute([
                ":name"  => $name,
                ":email" => $email,
                ":major" => $major,
                ":gpa"   => $gpa,
            ]);

            setFlash("success", "Student added successfully.");
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === "23000") {
                $errors[] = "This email address is already registered.";
            } else {
                $errors[] = "Failed to add student.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student - Student Management System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header">
    <h1>Add <span>Student</span></h1>
    <p>Week 13 - Task 01: Create New Student Record</p>
</div>

<div class="container">
    <div class="card">
        <div class="toolbar">
            <a href="index.php" class="btn btn-secondary">Back to Students</a>
        </div>

        <?php if (!empty($errors)): ?>
            <ul class="error-list">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="post" class="form-grid">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>" required>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
            </div>

            <div class="form-group">
                <label for="major">Major</label>
                <select id="major" name="major" required>
                    <option value="">-- Select Major --</option>
                    <?php foreach ($majors as $item): ?>
                        <option value="<?= htmlspecialchars($item) ?>" <?= $major === $item ? "selected" : "" ?>>
                            <?= htmlspecialchars($item) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="gpa">GPA (0.00 - 4.00)</label>
                <input type="number" step="0.01" min="0" max="4" id="gpa" name="gpa" value="<?= htmlspecialchars((string)$gpa) ?>" required>
            </div>

            <div class="actions">
                <button type="submit" class="btn">Save Student</button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<div class="footer">
    Al-Aqsa University - Web Development 1
</div>

</body>
</html>