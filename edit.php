<?php
require_once "db.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    setFlash("error", "Invalid student ID.");
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM students WHERE id = :id");
$stmt->execute([":id" => $id]);
$student = $stmt->fetch();

if (!$student) {
    setFlash("error", "Student not found.");
    header("Location: index.php");
    exit;
}

$errors = [];
$majors = allowedMajors();
$name = $student["name"];
$email = $student["email"];
$major = $student["major"];
$gpa = number_format((float)$student["gpa"], 2, ".", "");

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
            $update = $pdo->prepare(
                "UPDATE students SET name = :name, email = :email, major = :major, gpa = :gpa WHERE id = :id"
            );
            $update->execute([
                ":name"  => $name,
                ":email" => $email,
                ":major" => $major,
                ":gpa"   => $gpa,
                ":id"    => $id,
            ]);

            setFlash("success", "Student updated successfully.");
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === "23000") {
                $errors[] = "This email address is already used by another student.";
            } else {
                $errors[] = "Failed to update student.";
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
    <title>Edit Student - Student Management System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header">
    <h1>Edit <span>Student</span></h1>
    <p>Week 13 - Task 01: Update Student Information</p>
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
                <input type="number" step="0.01" min="0" max="4" id="gpa" name="gpa" value="<?= htmlspecialchars($gpa) ?>" required>
            </div>

            <div class="actions">
                <button type="submit" class="btn">Update Student</button>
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